<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
if (!$this->CheckPermission(TwoFactor::USE_PERM)) return;
if (!TwoFactorCore::can_manage_methods(get_userid(false))) {
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}

if (isset($params['cancel'])) {
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$uid = get_userid();
if (array_intersect(['enable', 'disable'], array_keys($params)) && !TwoFactorCore::valid_csrf('setup_email')) {
    $this->SetError($this->Lang('error_invalid_csrf'));
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}
$provider = TwoFactorProviderEmail::get_instance();

// Handle enable
if (isset($params['enable'])) {
    TwoFactorCore::enable_provider_for_user($uid, 'TwoFactorProviderEmail');
    $this->SetMessage($this->Lang('email_enabled'));
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

// Handle disable
if (isset($params['disable'])) {
    if (TwoFactorUserMeta::get_primary_provider($uid) === 'TwoFactorProviderEmail') {
        $this->SetError($this->Lang('change_primary_first'));
        $this->RedirectToAdminTab('', '', 'user_prefs');
        return;
    }
    TwoFactorCore::disable_provider_for_user($uid, 'TwoFactorProviderEmail');
    $this->SetMessage($this->Lang('email_disabled'));
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$user = UserOperations::get_instance()->LoadUserByID($uid);
$is_enabled = in_array('TwoFactorProviderEmail', TwoFactorUserMeta::get_enabled_providers($uid));

$tpl = $smarty->CreateTemplate($this->GetTemplateResource('setup_email.tpl'), null, null, $smarty);
$tpl->assign('user_email', $user->email ?? '');
$tpl->assign('is_enabled', $is_enabled);
$tpl->assign('twofactor_csrf', TwoFactorCore::csrf_token('setup_email'));
$tpl->display();
