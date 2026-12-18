<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
class TwoFactorProviderBackupCodes extends TwoFactorProvider
{
    private static $instance;

    public static function get_instance()
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function get_key()
    {
        return 'TwoFactorProviderBackupCodes';
    }

    public function get_label()
    {
        $mod = cms_utils::get_module('TwoFactor');
        return $mod->Lang('provider_backup_codes');
    }

    public function is_available_for_user($user_id)
    {
        $codes = $this->get_codes($user_id);
        return !empty($codes);
    }

    public function generate_codes($count = 10)
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = implode('-', str_split(bin2hex(random_bytes(16)), 4));
        }
        return $codes;
    }

    public function get_codes($user_id)
    {
        $codes = TwoFactorUserMeta::get($user_id, 'backup_codes');
        return is_array($codes) ? $codes : [];
    }

    public function set_codes($user_id, $codes)
    {
        $hashes = array_map([self::class, 'hash_code'], $codes);
        return TwoFactorUserMeta::with_user_lock($user_id, static function () use ($user_id, $hashes) {
            return TwoFactorUserMeta::update($user_id, 'backup_codes', $hashes);
        });
    }

    private static function hash_code($code)
    {
        $code = strtolower(str_replace('-', '', $code));
        // Older codes have only 32 bits of entropy and need a slow salted hash.
        return strlen($code) === 8 ? password_hash($code, PASSWORD_DEFAULT) : hash('sha256', $code);
    }

    public function validate_authentication($user_id, $params = [])
    {
        $input = $params['authcode'] ?? '';
        if (!is_string($input)) return false;
        $code = strtolower(preg_replace('/[\s-]+/', '', $input));
        if (!preg_match('/^(?:[a-f0-9]{8}|[a-f0-9]{32})$/D', $code)) return false;

        return TwoFactorUserMeta::with_user_lock($user_id, function () use ($user_id, $code) {
            $remaining = [];
            $matched = false;
            foreach ($this->get_codes($user_id) as $stored) {
                if (!is_string($stored)) return false;
                $legacy = strlen($stored) === 8;
                if (strlen($code) === 32) {
                    $valid = hash_equals($stored, hash('sha256', $code));
                } else {
                    $valid = $legacy ? hash_equals($stored, $code) : password_verify($code, $stored);
                }
                if ($valid) {
                    $matched = true;
                } else {
                    $remaining[] = $stored;
                }
            }
            if (!$matched) return false;
            foreach ($remaining as $index => $stored) {
                if (strlen($stored) === 8) $remaining[$index] = self::hash_code($stored);
            }
            return (bool)TwoFactorUserMeta::update($user_id, 'backup_codes', $remaining);
        });
    }

    public function user_setup_form($user_id)
    {
        return '';
    }

    public function authentication_page($user_id)
    {
        return '';
    }
}
