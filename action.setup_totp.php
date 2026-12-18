<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
if (!$this->CheckPermission(TwoFactor::USE_PERM)) return;
if (!TwoFactorCore::can_manage_methods(get_userid(false))) {
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}

header('Cache-Control: no-store');
$uid = get_userid();
if (isset($params['cancel'])) {
    unset($_SESSION['twofactor_enrollment'][$uid]);
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$provider = TwoFactorProviderTOTP::get_instance();

$is_configured = (bool)$provider->get_user_totp_key($uid);
if ((isset($params['verify']) || isset($params['reset'])) && !TwoFactorCore::valid_csrf('setup_totp')) {
    $this->SetError($this->Lang('error_invalid_csrf'));
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}

// Handle verification
if (!$is_configured && isset($params['verify'])) {
    $key = $_SESSION['twofactor_enrollment'][$uid] ?? '';
    $code = preg_replace('/\s+/', '', $params['authcode'] ?? '');
    
    $tfa = new \RobThree\Auth\TwoFactorAuth();
    $step = 0;
    if ($key !== '' && $tfa->verifyCode($key, $code, 1, null, $step)) {
        TwoFactorUserMeta::update($uid, 'totp_last_step', $step);
        unset($_SESSION['twofactor_enrollment'][$uid]);
        $provider->set_user_totp_key($uid, $key);
        TwoFactorCore::enable_provider_for_user($uid, 'TwoFactorProviderTOTP');
        
        $this->SetMessage($this->Lang('totp_enabled'));
        $this->RedirectToAdminTab('','','user_prefs');
        return;
    } else {
        $error = $this->Lang('invalid_code');
    }
}

// Handle reset
if ($is_configured && isset($params['reset'])) {
    if (TwoFactorUserMeta::get_primary_provider($uid) === 'TwoFactorProviderTOTP') {
        $this->SetError($this->Lang('change_primary_first'));
        $this->RedirectToAdminTab('', '', 'user_prefs');
        return;
    }
    unset($_SESSION['twofactor_enrollment'][$uid]);
    $provider->delete_user_totp_key($uid);
    TwoFactorCore::disable_provider_for_user($uid, 'TwoFactorProviderTOTP');
    $this->SetMessage($this->Lang('totp_reset'));
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$tpl = $smarty->CreateTemplate($this->GetTemplateResource('setup_totp.tpl'), null, null, $smarty);
$tpl->assign('twofactor_csrf', TwoFactorCore::csrf_token('setup_totp'));
if (!$is_configured) {
    $key = $_SESSION['twofactor_enrollment'][$uid] ??= $provider->generate_key();
    $tpl->assign('secret', $key);
    $tpl->assign('enrollment_uri', $provider->get_enrollment_uri(get_username($uid), $key));
    $tpl->assign('module_url', $this->GetModuleURLPath());
}
$tpl->assign('is_configured', $is_configured);
$tpl->assign('error', $error ?? '');
$tpl->display();
