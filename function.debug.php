<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;


$mod_pro = cms_utils::get_module('TwoFactorPro');
// TwoFactorPro is an optional premium add-on, never a hard dependency.
$is_pro_installed = is_object($mod_pro);
$is_pro_active = $is_pro_installed && (bool)$mod_pro->GetPreference('twofactorpro_enabled', 0);

if (!$this->CheckPermission(TwoFactor::MANAGE_PERM)) return;
$can_reset_sms = $this->CheckPermission(TwoFactor::MANAGE_SMS_PERM);

$basic_prefs = [
    'twofactor_sms_product_key',
    'twofactor_smscredit_enabled',
    'twofactor_sms_available',
    'twofactor_twilio_api_key',
    'twofactor_twilio_api_secret',
    'twofactor_twilio_service_sid',
    'twofactor_twilio_enabled'
];

$pro_prefs = [
    'twofactorpro_license_key',
    'twofactorpro_enabled',
    'twofactorpro_license_verified',
    'twofactorpro_enforce_all',
    'twofactorpro_rate_limiting_enabled',
    'twofactorpro_max_attempts_lockout',
    'twofactorpro_max_attempts_reset',
    'twofactorpro_notify_admin',
    'twofactorpro_ip_blacklist',
    'twofactorpro_reset_email_subject',
    'twofactorpro_reset_email_body',
    'twofactorpro_alert_email_subject',
    'twofactorpro_alert_email_body'
];

if (isset($params['clear_sms_prefs'])) {
    if (!$can_reset_sms || !TwoFactorCore::valid_csrf('debug_sms_reset')) {
        $this->SetError($this->Lang('error_invalid_csrf'));
    } else {
        foreach ($basic_prefs as $pref) {
            $this->RemovePreference($pref);
        }
        $this->SetMessage($this->Lang('preferences_cleared'));
    }
    $this->RedirectToAdminTab('debug');
    return;
}

$basic_prefs_data = [];
foreach ($basic_prefs as $pref) {
    $val = $this->GetPreference($pref, '');
    if (strpos($pref, 'secret') !== false || strpos($pref, 'key') !== false) {
        $val = $val ? '***' : '';
    }
    $basic_prefs_data[] = ['name' => $pref, 'value' => $val];
}

$pro_prefs_data = [];
if ($mod_pro) {
    foreach ($pro_prefs as $pref) {
        $val = $mod_pro->GetPreference($pref, '');
        if (strpos($pref, 'secret') !== false || strpos($pref, 'key') !== false) {
            $val = $val ? '***' : '';
        }
        $pro_prefs_data[] = ['name' => $pref, 'value' => $val];
    }
}

$smarty = cmsms()->GetSmarty();
$tpl = $smarty->CreateTemplate($this->GetTemplateResource('admin_debug.tpl'), null, null, $smarty);
$tpl->assign('is_pro_installed', $is_pro_installed);
$tpl->assign('is_pro_active', $is_pro_active);
$tpl->assign('mod_pro', $mod_pro);
$tpl->assign('basic_prefs', $basic_prefs_data);
$tpl->assign('pro_prefs', $pro_prefs_data);
$tpl->assign('actionid', $id);
$tpl->assign('reset_token', $can_reset_sms ? TwoFactorCore::csrf_token('debug_sms_reset') : '');
$tpl->display();
