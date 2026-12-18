<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
if (!$this->CheckPermission(TwoFactor::USE_PERM)) return;
if (!TwoFactorCore::can_manage_methods(get_userid(false))) {
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}

// A stale settings link must not submit through a different SMS provider.
if (!$this->GetPreference('twofactor_smscredit_enabled', false)) {
    $this->RedirectToAdminTab('', '', 'setup_sms');
    return;
}

$uid = get_userid();
if (isset($params['cancel'])) {
    unset($_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled']);
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$setup_error = TwoFactorProviderSMS::check_setup_request($uid, 'setup_sms_credit_enabled', $params);
if ($setup_error !== null) {
    $this->SetError($setup_error);
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}

// Handle resend code
if (isset($params['resend_code'])) {
    $pending = $_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled'] ?? null;
    if ($pending) {
        $license_key = $this->GetPreference('twofactor_sms_product_key', '');
        $domain = TwoFactorCore::site_domain();
        
        if ($license_key) {
            $result = TwoFactorAPI::send_verification($license_key, $domain, $pending);
            
            if (isset($result['success']) && $result['success']) {
                $message = ['class' => 'pagemcontainer', 'text' => $this->Lang('verification_sent')];
            } else {
                $error_message = $result['error'] ?? 'Unknown error';
                $message = ['class' => 'pageerrorcontainer', 'text' => $error_message];
                audit($uid, $this->GetName(), 'SMS resend verification failed');
            }
        }
    }
}

// Handle change phone
if (isset($params['change_phone'])) {
    unset($_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled']);
}

// Handle verify code
if (isset($params['verify_code'])) {
    $code = trim($params['code'] ?? '');
    $pending = $_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled'] ?? null;
    
    if ($code && $pending) {
        $license_key = $this->GetPreference('twofactor_sms_product_key', '');
        $domain = TwoFactorCore::site_domain();
        
        $result = TwoFactorAPI::verify_code($license_key, $domain, $pending, $code);
        
        if (isset($result["approved"]) && $result["approved"] === true) {
            TwoFactorUserMeta::update($uid, 'sms_phone', $pending);
            unset($_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled']);
            TwoFactorCore::enable_provider_for_user($uid, 'TwoFactorProviderSMS');
            $this->SetMessage($this->Lang('sms_enabled'));
            $this->RedirectToAdminTab('','','user_prefs');
            return;
        } else {
            $error_message = $result['error'] ?? 'Invalid code';
            $message = ['class' => 'pageerrorcontainer', 'text' => $error_message];
            audit($uid, $this->GetName(), 'SMS verification failed');
        }
    }
}

// Handle send verification
if (isset($params['send_verification'])) {
    $phone = trim($params['phone'] ?? '');
    if ($phone) {
        $license_key = $this->GetPreference('twofactor_sms_product_key', '');
        $domain = TwoFactorCore::site_domain();
        
        if ($license_key) {
            $result = TwoFactorAPI::send_verification($license_key, $domain, $phone);
            
            if (isset($result['success']) && $result['success']) {
                $_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled'] = $phone;
                $message = ['class' => 'pagemcontainer', 'text' => $this->Lang('verification_sent')];
            } else {
                $error_message = $result['error'] ?? 'Unknown error';
                $message = ['class' => 'pageerrorcontainer', 'text' => $error_message];
                audit($uid, $this->GetName(), 'SMS send verification failed');
            }
        } else {
            $message = ['class' => 'pageerrorcontainer', 'text' => 'SMS credits not configured'];
        }
    }
}

// Handle disable
if (isset($params['disable'])) {
    if (TwoFactorUserMeta::get_primary_provider($uid) === 'TwoFactorProviderSMS') {
        $this->SetError($this->Lang('change_primary_first'));
        $this->RedirectToAdminTab('', '', 'user_prefs');
        return;
    }
    TwoFactorCore::disable_provider_for_user($uid, 'TwoFactorProviderSMS');
    TwoFactorUserMeta::delete($uid, 'sms_phone');
    unset($_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled']);
    $this->SetMessage($this->Lang('sms_disabled'));
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$phone = TwoFactorUserMeta::get($uid, 'sms_phone');
$is_enabled = !empty($phone);
$pending_phone = $_SESSION['twofactor_sms_pending'][$uid]['setup_sms_credit_enabled'] ?? null;

$product_key = $this->GetPreference('twofactor_sms_product_key', '');
$credits_configured = !empty($product_key);

$tpl = $smarty->CreateTemplate($this->GetTemplateResource('setup_sms_credit_enabled.tpl'), null, null, $smarty);
$tpl->assign('phone', $phone);
$tpl->assign('is_enabled', $is_enabled);
$tpl->assign('pending_phone', $pending_phone);
$tpl->assign('credits_configured', $credits_configured);
$tpl->assign('message', $message ?? '');
$tpl->assign('twofactor_csrf', TwoFactorCore::csrf_token('setup_sms_credit_enabled'));
$tpl->display();
