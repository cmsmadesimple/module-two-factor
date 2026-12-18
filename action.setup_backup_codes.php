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

header('Cache-Control: no-store');
$uid = get_userid();
if (array_intersect(['generate', 'disable'], array_keys($params)) && !TwoFactorCore::valid_csrf('setup_backup_codes')) {
    $this->SetError($this->Lang('error_invalid_csrf'));
    $this->RedirectToAdminTab('', '', 'user_prefs');
    return;
}
$provider = TwoFactorProviderBackupCodes::get_instance();

// Handle generate
if (isset($params['generate'])) {
    $codes = $provider->generate_codes(10);
    if (!$provider->set_codes($uid, $codes)) {
        $this->SetError($this->Lang('error_saving_codes'));
        $this->RedirectToAdminTab('', '', 'user_prefs');
        return;
    }
    TwoFactorCore::enable_provider_for_user($uid, 'TwoFactorProviderBackupCodes');
    
    $tpl = $smarty->CreateTemplate($this->GetTemplateResource('setup_backup_codes.tpl'), null, null, $smarty);
    $tpl->assign('codes', $codes);
    $tpl->assign('module_url', $this->GetModuleURLPath());
    $tpl->assign('new_codes', true);
    $tpl->display();
    return;
}

// Handle disable
if (isset($params['disable'])) {
    if (TwoFactorUserMeta::get_primary_provider($uid) === 'TwoFactorProviderBackupCodes') {
        $this->SetError($this->Lang('change_primary_first'));
        $this->RedirectToAdminTab('', '', 'user_prefs');
        return;
    }
    TwoFactorCore::disable_provider_for_user($uid, 'TwoFactorProviderBackupCodes');
    $provider->set_codes($uid, []);
    $this->SetMessage($this->Lang('backup_codes_disabled'));
    $this->RedirectToAdminTab('','','user_prefs');
    return;
}

$codes = $provider->get_codes($uid);
$is_enabled = !empty($codes);

$tpl = $smarty->CreateTemplate($this->GetTemplateResource('setup_backup_codes.tpl'), null, null, $smarty);
$tpl->assign('remaining', count($codes));
$tpl->assign('is_enabled', $is_enabled);
$tpl->assign('new_codes', false);
$tpl->assign('twofactor_csrf', TwoFactorCore::csrf_token('setup_backup_codes'));
$tpl->display();
