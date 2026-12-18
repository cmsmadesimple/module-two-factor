<?php
# See LICENSE for full license information.
if( !defined('CMS_VERSION') ) exit;

$this->CreatePermission(TwoFactor::MANAGE_PERM, 'Manage TwoFactor');
$this->CreatePermission(TwoFactor::USE_PERM, 'Use TwoFactor');
$this->CreatePermission(TwoFactor::MANAGE_SMS_PERM, 'Manage TwoFactor SMS');

$uid = null;
if( cmsms()->test_state(CmsApp::STATE_INSTALL) ) {
  $uid = 1; // hardcode to first user
} else {
  $uid = get_userid();
}

$db = $this->GetDb();
$dict = NewDataDictionary($db);
$taboptarray = ['mysql' => 'ENGINE=InnoDB'];

$flds = "
    id I KEY AUTO,
    user_id I NOTNULL,
    meta_key C(255) NOTNULL,
    meta_value X
";

$sqlarray = $dict->CreateTableSQL(cms_db_prefix() .'module_twofactor_usermeta', $flds, $taboptarray);
$dict->ExecuteSQLArray($sqlarray);

$this->RegisterEvents();

// Idempotent: reuse an existing template type left over from a prior
// (possibly failed/partial) install instead of blindly inserting a
// duplicate, which throws CmsInvalidDataException ("Template Type with the
// same name already exists.") and 500s the whole install/upgrade.
try {
    $email_type = CmsLayoutTemplateType::load($this->GetName() . '::email_verification');
} catch( Exception $e ) {
    $email_type = null;
}
if( !$email_type ) {
    $email_type = new CmsLayoutTemplateType();
    $email_type->set_originator($this->GetName());
    $email_type->set_name('email_verification');
    $email_type->set_dflt_flag(TRUE);
    $email_type->set_lang_callback('TwoFactor::page_type_lang_callback');
    $email_type->set_content_callback('TwoFactor::reset_page_type_defaults');
    $email_type->reset_content_to_factory();
    $email_type->save();
}

// Only create the default template if one for this type does not already exist.
try {
    $existing = CmsLayoutTemplate::template_query(['t:' . $email_type->get_id()]);
} catch( Exception $e ) {
    $existing = [];
}
if( empty($existing) ) {
    $tpl = new CmsLayoutTemplate();
    $tpl->set_name('Email Verification');
    $tpl->set_owner($uid);
    $tpl->set_type($email_type);
    $tpl->set_content($email_type->get_dflt_contents());
    $tpl->set_type_dflt(TRUE);
    $tpl->save();
}
