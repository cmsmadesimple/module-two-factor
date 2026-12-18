<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
class TwoFactorProviderSMS extends TwoFactorProvider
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
        return 'TwoFactorProviderSMS';
    }

    public function get_label()
    {
        $mod = cms_utils::get_module('TwoFactor');
        return $mod->Lang('provider_sms');
    }

    public function is_available_for_user($user_id)
    {
        $phone = TwoFactorUserMeta::get($user_id, 'sms_phone');
        $mod = cms_utils::get_module('TwoFactor');
        $sms_available = $mod->GetPreference('twofactor_sms_available', false);
        
        return !empty($phone) && $sms_available == true;
    }

    public static function check_setup_request($uid, $scope, array &$params): ?string
    {
        $actions = array_intersect(['disable', 'send_verification', 'verify_code', 'resend_code', 'change_phone'], array_keys($params));
        if (!$actions) return null;
        $mod = cms_utils::get_module('TwoFactor');
        if (count($actions) !== 1 || !TwoFactorCore::valid_csrf($scope)) {
            return $mod->Lang('error_invalid_csrf');
        }

        $send = isset($params['send_verification']) || isset($params['resend_code']);
        if (!$send && !isset($params['verify_code'])) return null;
        if (isset($params['send_verification'])) {
            $input = $params['phone'] ?? '';
            if (!is_string($input) || !preg_match('/^\+?[0-9 ().-]+$/D', trim($input))) {
                return $mod->Lang('phone_format_help');
            }
            $params['phone'] = TwoFactorAPI::normalize_phone($input);
            if (!TwoFactorAPI::validate_phone_format($params['phone'])) {
                return $mod->Lang('phone_format_help');
            }
        } elseif (empty($_SESSION['twofactor_sms_pending'][$uid][$scope])) {
            return $mod->Lang('invalid_code');
        }
        if (!$send && (!is_string($params['code'] ?? null) || !preg_match('/^[0-9]{4,10}$/D', trim($params['code'])))) {
            return $mod->Lang('invalid_code');
        }
        $wait = TwoFactorCore::retry_after($uid, true, $send);
        return $wait ? sprintf($mod->Lang('sms_setup_wait'), ceil($wait / 60)) : null;
    }

    public function generate_and_send_code($user_id)
    {
        $phone = TwoFactorUserMeta::get($user_id, 'sms_phone');
        $mod = cms_utils::get_module('TwoFactor');
        $smscredit_enabled = $mod->GetPreference('twofactor_smscredit_enabled', false);
        
        // Prioritize SMS credits if enabled
        if ($smscredit_enabled) {
            $license_key = $mod->GetPreference('twofactor_sms_product_key', '');
            $domain = TwoFactorCore::site_domain();
            
            if ($license_key) {
                $result = TwoFactorAPI::send_verification($license_key, $domain, $phone);
                return isset($result['success']) && $result['success'];
            }
        }
        
        // Fall back to Twilio API
        $api_key_sid = $mod->GetPreference('twofactor_twilio_api_key');
        $api_secret = $mod->GetPreference('twofactor_twilio_api_secret');
        $service_sid = $mod->GetPreference('twofactor_twilio_service_sid');
        
        $url = "https://verify.twilio.com/v2/Services/{$service_sid}/Verifications";
        
        $data = [
            'To' => $phone,
            'Channel' => 'sms'
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, "{$api_key_sid}:{$api_secret}");
        
        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return $http_code >= 200 && $http_code < 300;
    }

    public function validate_authentication($user_id, $params = [])
    {
        $submitted_code = $this->sanitize_code($params['authcode'] ?? '', 6);
        if (!$submitted_code) return false;
        
        $phone = TwoFactorUserMeta::get($user_id, 'sms_phone');
        $mod = cms_utils::get_module('TwoFactor');
        $smscredit_enabled = $mod->GetPreference('twofactor_smscredit_enabled', false);
        
        // Prioritize SMS credits if enabled
        if ($smscredit_enabled) {
            $license_key = $mod->GetPreference('twofactor_sms_product_key', '');
            $domain = TwoFactorCore::site_domain();
            
            if ($license_key) {
                $result = TwoFactorAPI::verify_code($license_key, $domain, $phone, $submitted_code);
                return isset($result['approved']) && $result['approved'] === true;
            }
        }
        
        // Fall back to Twilio API
        $api_key_sid = $mod->GetPreference('twofactor_twilio_api_key');
        $api_secret = $mod->GetPreference('twofactor_twilio_api_secret');
        $service_sid = $mod->GetPreference('twofactor_twilio_service_sid');
        
        $url = "https://verify.twilio.com/v2/Services/{$service_sid}/VerificationCheck";
        
        $data = [
            'To' => $phone,
            'Code' => $submitted_code
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, "{$api_key_sid}:{$api_secret}");
        
        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code >= 200 && $http_code < 300) {
            $response = json_decode($result, true);
            return isset($response['status']) && $response['status'] === 'approved';
        }
        
        return false;
    }

    public function user_setup_form($user_id)
    {
        return '';
    }

    public function authentication_page($user_id)
    {
        return '';
    }
    
    public static function verify_twilio_credentials($api_key, $api_secret, $service_sid)
    {
        $url = "https://verify.twilio.com/v2/Services/{$service_sid}";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, "{$api_key}:{$api_secret}");
        
        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        return $http_code == 200;
    }
}
