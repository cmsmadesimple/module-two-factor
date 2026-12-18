<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
class TwoFactorProviderEmail extends TwoFactorProvider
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
        return 'TwoFactorProviderEmail';
    }

    public function get_label()
    {
        $mod = cms_utils::get_module('TwoFactor');
        return $mod->Lang('provider_email');
    }

    public function is_available_for_user($user_id)
    {
        $user = UserOperations::get_instance()->LoadUserByID($user_id);
        return $user && !empty($user->email);
    }

    public function generate_and_send_code($user_id)
    {
        unset($_SESSION['twofactor_email_code']);
        $code = sprintf('%06d', random_int(0, 999999));
        $user = UserOperations::get_instance()->LoadUserByID($user_id);
        $mod = cms_utils::get_module('TwoFactor');
        
        $thetemplate = TwoFactorCore::get_template([], '', 'TwoFactor::email_verification');
        if (!$thetemplate) {
            error_log('TwoFactorProviderEmail: Email verification template not found.');
            return false;
        }
        
        $smarty = cmsms()->GetSmarty();
        $tpl = $smarty->CreateTemplate($mod->GetTemplateResource($thetemplate), null, null, $smarty);
        $tpl->assign('code', $code);
        $tpl->assign('user', $user);
        $body = $tpl->fetch();
        
        $mailer = new cms_mailer();
        $mailer->AddAddress($user->email);
        $mailer->SetSubject($mod->Lang('email_subject'));
        $mailer->IsHTML(true);
        $mailer->SetBody($body);
        
        try {
            $sent = $mailer->Send();
        } catch (\Throwable $e) {
            error_log('TwoFactorProviderEmail: mail send failed: ' . $e->getMessage());
            return false;
        }
        if (!$sent) return false;
        $_SESSION['twofactor_email_code'] = [
            'uid' => (int)$user_id,
            'expires' => time() + 300,
            'hash' => password_hash($code, PASSWORD_DEFAULT),
        ];
        return true;
    }

    public function validate_authentication($user_id, $params = [])
    {
        $code = $this->sanitize_code($params['authcode'] ?? '', 6);
        $pending = $_SESSION['twofactor_email_code'] ?? null;
        if (!$code || !$pending || $pending['uid'] !== (int)$user_id
            || $pending['expires'] <= time() || !password_verify($code, $pending['hash'])) {
            return false;
        }
        unset($_SESSION['twofactor_email_code']);
        return true;
    }

    public function user_setup_form($user_id)
    {
        $user = UserOperations::get_instance()->LoadUserByID($user_id);
        $mod = cms_utils::get_module('TwoFactor');
        
        if (!$user || !$user->email) {
            return '<p>' . $mod->Lang('email_no_address') . '</p>';
        }
        
        return '<p>' . $mod->Lang('email_setup_info', $user->email) . '</p>';
    }

    public function authentication_page($user_id)
    {
        return '';
    }
}
