<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
class TwoFactorCore
{
    private static $providers = [];

    /**
     * Resolve the site's base URL robustly. CMS_ROOT_URL is always populated
     * in a web request; $config['root_url'] can be empty when the site relies
     * on auto-detection, which previously produced a blank domain/rpId.
     */
    public static function site_url()
    {
        if (defined('CMS_ROOT_URL') && CMS_ROOT_URL) {
            return CMS_ROOT_URL;
        }
        $config = \cms_utils::get_config();
        return $config['root_url'] ?? '';
    }

    /**
     * The site's host/domain (e.g. "example.com"), resolved robustly.
     */
    public static function site_domain()
    {
        $host = parse_url(self::site_url(), PHP_URL_HOST);
        return $host ?: '';
    }

    public static function register_providers()
    {
        self::$providers = [
            'TwoFactorProviderTOTP' => dirname(__FILE__) . '/class.TwoFactorProviderTOTP.php',
            'TwoFactorProviderEmail' => dirname(__FILE__) . '/class.TwoFactorProviderEmail.php',
            'TwoFactorProviderSMS' => dirname(__FILE__) . '/class.TwoFactorProviderSMS.php',
            'TwoFactorProviderPasskey' => dirname(__FILE__) . '/class.TwoFactorProviderPasskey.php',
            'TwoFactorProviderBackupCodes' => dirname(__FILE__) . '/class.TwoFactorProviderBackupCodes.php',
        ];

        // Pro: register Security Key provider
        if (\TwoFactor::IsProActive()) {
            $pro_path = dirname(dirname(__FILE__)) . '/../TwoFactorPro/lib/class.TwoFactorProviderSecurityKey.php';
            if (file_exists($pro_path)) {
                self::$providers['TwoFactorProviderSecurityKey'] = $pro_path;
            }
        }
        
        foreach (self::$providers as $class => $path) {
            if (file_exists($path)) {
                require_once $path;
            }
        }
    }

    public static function get_providers()
    {
        if (empty(self::$providers)) {
            self::register_providers();
        }

        $instances = [];
        foreach (self::$providers as $class => $path) {
            if (class_exists($class)) {
                $instances[$class] = call_user_func([$class, 'get_instance']);
            }
        }
        return $instances;
    }

    public static function get_available_providers_for_user($user_id)
    {
        $all_providers = self::get_providers();
        $enabled = TwoFactorUserMeta::get_enabled_providers($user_id);
        $available = [];

        foreach ($all_providers as $key => $provider) {
            if (in_array($key, $enabled) && $provider->is_available_for_user($user_id)) {
                $available[$key] = $provider;
            }
        }

        return $available;
    }

    public static function get_primary_provider_for_user($user_id)
    {
        $primary_key = TwoFactorUserMeta::get_primary_provider($user_id);
        $available = self::get_available_providers_for_user($user_id);

        if ($primary_key && isset($available[$primary_key])) {
            return $available[$primary_key];
        }

        return !empty($available) ? reset($available) : null;
    }

    public static function is_user_using_two_factor($user_id)
    {
        $config = \cms_utils::get_config();
        if (isset($config['twofactor_bypass'] ) && $config['twofactor_bypass']  === true) {
            return false;
        }
        
        $primary = TwoFactorUserMeta::get_primary_provider($user_id);
        
        // User must explicitly set a primary provider (not 'disabled' and not null)
        if (!$primary || $primary === 'disabled') {
            return false;
        }
        
        // An unavailable provider must never turn a protected login into password-only access.
        return true;
    }

    public static function enable_provider_for_user($user_id, $provider_key)
    {
        $enabled = TwoFactorUserMeta::get_enabled_providers($user_id);
        if (!in_array($provider_key, $enabled)) {
            $enabled[] = $provider_key;
            return TwoFactorUserMeta::set_enabled_providers($user_id, $enabled);
        }
        return true;
    }

    public static function disable_provider_for_user($user_id, $provider_key)
    {
        $enabled = TwoFactorUserMeta::get_enabled_providers($user_id);
        $enabled = array_diff($enabled, [$provider_key]);
        return TwoFactorUserMeta::set_enabled_providers($user_id, array_values($enabled));
    }

    public static function set_primary_provider($user_id, $provider_key)
    {
        return TwoFactorUserMeta::set_primary_provider($user_id, $provider_key);
    }

    // Only the CMS password check or completed login verification starts this window.
    public static function confirm_settings_access($user_id): void
    {
        $_SESSION['twofactor_settings_auth'] = [
            'uid' => (int)$user_id,
            'expires' => time() + 300,
        ];
    }

    public static function can_manage_methods($user_id): bool
    {
        $auth = $_SESSION['twofactor_settings_auth'] ?? null;
        return $user_id > 0 && ($auth['uid'] ?? null) === (int)$user_id
            && ($auth['expires'] ?? 0) > time();
    }

    // Reserve a slot before checking a code so concurrent sessions share the limit.
    public static function retry_after($user_id, bool $reserve = false, bool $delivery = false): int
    {
        $wait = TwoFactorUserMeta::with_user_lock($user_id, static function () use ($user_id, $reserve, $delivery) {
            $key = $delivery ? 'tf_delivery' : 'tf_attempts';
            $now = time();
            $history = TwoFactorUserMeta::get($user_id, $key) ?? [];
            $recent = array_values(array_filter($history, static fn($at) => $at > $now - 300));
            if (count($recent) >= ($delivery ? 3 : 5)) {
                return $recent[0] + 300 - $now;
            }
            if ($reserve) {
                $recent[] = $now;
                if (!TwoFactorUserMeta::update($user_id, $key, $recent)) return 300;
            }
            return 0;
        });
        return $wait === false ? 3 : $wait;
    }

    // Keep a bounded set of single-use tokens so parallel tabs remain usable.
    public static function csrf_token(string $scope): string
    {
        $token = bin2hex(random_bytes(32));
        $tokens = $_SESSION['twofactor_csrf'][$scope] ?? [];
        $tokens[] = $token;
        $_SESSION['twofactor_csrf'][$scope] = array_slice($tokens, -16);
        return $token;
    }

    public static function valid_csrf(string $scope): bool
    {
        $token = $_POST['twofactor_csrf'] ?? null;
        if (!is_string($token) || strlen($token) !== 64) return false;

        foreach ($_SESSION['twofactor_csrf'][$scope] ?? [] as $index => $expected) {
            if (hash_equals($expected, $token)) {
                unset($_SESSION['twofactor_csrf'][$scope][$index]);
                return true;
            }
        }
        return false;
    }

    public static function get_template($params, $key, $typename)
    {
        if ($key && is_string($params[$key] ?? null)) {
            $tpl = trim(strip_tags($params[$key]));
            if ($tpl !== '') return $tpl;
        }
        
        $tpl = \CmsLayoutTemplate::load_dflt_by_type($typename);
        
        if($tpl) { return $tpl->get_name(); }
        
        \audit('', 'TwoFactor', 'No default template of type ' . $typename . ' found');
        
        return '';
    }
}
