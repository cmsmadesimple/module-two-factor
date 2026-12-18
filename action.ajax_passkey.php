<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
if (!$this->CheckPermission(TwoFactor::USE_PERM)) return;

$uid = get_userid();
$provider = TwoFactorProviderPasskey::get_instance();

$op = $params['op'] ?? '';

$send_json = static function ($data): never {
    while (ob_get_level() && ob_end_clean()) {}
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    $json = json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    if ($json === false) {
        http_response_code(500);
        $json = '{"success":false,"error":"JSON encoding failed"}';
    }
    echo $json;
    exit;
};

if (!TwoFactorCore::can_manage_methods($uid)) {
    $send_json(['success' => false, 'error' => $this->Lang('settings_sign_in')]);
}

if (in_array($op, ['register', 'remove'], true) && !TwoFactorCore::valid_csrf('passkey_' . $op)) {
    $send_json(['success' => false, 'error' => $this->Lang('error_invalid_csrf')]);
}

switch ($op) {
    case 'get_reg_options':
        $username = get_username($uid);
        $options = $provider->get_registration_options($uid, $username);
        $send_json($options);

    case 'register':
        try {
            $response = $params['webauthn_response'] ?? '';
            $provider->process_registration($uid, $response);
            TwoFactorCore::enable_provider_for_user($uid, 'TwoFactorProviderPasskey');
            $send_json(['success' => true]);
        } catch (\Exception $e) {
            $send_json(['success' => false, 'error' => $e->getMessage()]);
        }

    case 'remove':
        try {
            if (TwoFactorUserMeta::get_primary_provider($uid) === 'TwoFactorProviderPasskey') {
                $send_json(['success' => false, 'error' => $this->Lang('change_primary_first')]);
            }
            $provider->delete_credential($uid);
            // If no Pro keys remain either, disable the provider
            $has_keys = false;
            if (\TwoFactor::IsProActive() && class_exists('TwoFactorWebAuthnPro')) {
                $has_keys = TwoFactorWebAuthnPro::get_credential_count($uid) > 0;
            }
            if (!$has_keys) {
                TwoFactorCore::disable_provider_for_user($uid, 'TwoFactorProviderPasskey');
            }
            $send_json(['success' => true]);
        } catch (\Exception $e) {
            $send_json(['success' => false, 'error' => $e->getMessage()]);
        }

    default:
        $send_json(['success' => false, 'error' => 'Invalid operation']);
}
