<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;

$can_manage = $this->CheckPermission(TwoFactor::MANAGE_PERM);
$can_sms = $this->CheckPermission(TwoFactor::MANAGE_SMS_PERM);
if (!$can_manage && !$can_sms) return;

$pro = cms_utils::get_module('TwoFactorPro');
$is_pro_installed = $can_manage && is_object($pro);
$is_pro_active = $is_pro_installed && TwoFactor::IsProActive();
$config = cms_config::get_instance();
$show_debug = $can_manage && !empty($config['twofactor_debug_mode']) && $config['twofactor_debug_mode'] == '1';
$show_logs = $can_sms && $this->GetPreference('twofactor_smscredit_enabled', 0);
$show_tabs = $is_pro_installed && ($can_sms || $show_debug);

// Existing Pro forms and log pagination redirect to their original section names.
$section = $params['__activetab'] ?? $params['active_tab'] ?? 'sms';
if ($section === 'settings') $section = 'pro_settings';
$pro_sections = [];
if ($is_pro_active) {
    $pro_sections['pro_settings'] = 'tab_pro_settings';
    if ($can_manage) $pro_sections['user_management'] = 'tab_user_management';
    $pro_sections['templates'] = 'tab_templates';
}
if ($is_pro_installed) $pro_sections['license'] = 'tab_license';
$active_tab = $section === 'pro' || in_array($section, array_keys($pro_sections), true) ? 'pro' : 'sms';

$tpl = $smarty->CreateTemplate($this->GetTemplateResource('defaultadmin.tpl'), null, null, $smarty);
$tpl->assign('is_pro_installed', $is_pro_installed);
$tpl->assign('is_pro_active', $is_pro_active);
$tpl->display();

if ($show_tabs) {
    $this->SetCurrentTab($active_tab);
    echo $this->StartTabHeaders();
    echo $this->SetTabHeader('sms', $this->Lang('tab_sms'));
    echo $this->SetTabHeader('pro', 'Pro');
    echo $this->EndTabHeaders();
    echo $this->StartTabContent();
    echo $this->StartTab('sms', $params);
}

if ($can_sms) {
    include __DIR__ . '/function.admin_smssettings.php';
}

$open_section = static function ($label, $open) {
    echo '<details class="tf-settings-section"' . ($open ? ' open' : '') . '>';
    echo '<summary>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</summary>';
};
if ($show_logs) {
    $open_section($this->Lang('tab_verify_logs'), $section === 'verify_logs');
    include __DIR__ . '/function.admin_verify_logs.php';
    echo '</details>';
}
if ($show_debug) {
    $open_section($this->Lang('tab_debug'), $section === 'debug');
    include __DIR__ . '/function.debug.php';
    echo '</details>';
}

if ($show_tabs) {
    echo $this->EndTab();
    $this->SetCurrentTab($active_tab);
    echo $this->StartTab('pro', $params);
}
if ($is_pro_installed) {
    $selected = in_array($section, array_keys($pro_sections), true) ? $section : array_key_first($pro_sections);
    foreach ($pro_sections as $name => $label) {
        $open_section($this->Lang($label), $name === $selected);
        include $pro->GetModulePath() . '/function.admin_' . $name . '.php';
        echo '</details>';
    }
}
if ($show_tabs) {
    echo $this->EndTab();
    echo $this->EndTabContent();
}
