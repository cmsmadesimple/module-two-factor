<?php
# See LICENSE for full license information.
if (!defined('CMS_VERSION')) exit;
class TwoFactorProviderTOTP extends TwoFactorProvider
{
    const SECRET_META_KEY = '_two_factor_totp_key';

    public function get_key()
    {
        return 'TwoFactorProviderTOTP';
    }

    public function get_label()
    {
        return 'Authenticator App';
    }

    public function get_alternative_label()
    {
        return 'Use your authenticator app (TOTP)';
    }

    public function is_available_for_user($user_id)
    {
        $key = $this->get_user_totp_key($user_id);
        return !empty($key);
    }

    public function authentication_page($user)
    {
        $mod = \cms_utils::get_module('TwoFactor');
        $smarty = \cmsms()->GetSmarty();
        $tpl = $smarty->CreateTemplate($mod->GetTemplateResource('verify_totp_field.tpl'), null, null, $smarty);
        $tpl->assign('mod', $mod);
        $tpl->display();
    }

    public function validate_authentication($user_id, $params = [])
    {
        $code = $this->sanitize_code($params['authcode'] ?? '', 6);

        if (!$code) return false;

        return TwoFactorUserMeta::with_user_lock($user_id, function () use ($user_id, $code) {
            $key = $this->get_user_totp_key($user_id);
            if (!$key) return false;

            $tfa = new \RobThree\Auth\TwoFactorAuth();
            $step = 0;
            if (!$tfa->verifyCode($key, $code, 1, null, $step)) return false;
            if ($step <= (int)TwoFactorUserMeta::get($user_id, 'totp_last_step')) return false;
            return (bool)TwoFactorUserMeta::update($user_id, 'totp_last_step', $step);
        });
    }

    public function get_user_totp_key($user_id)
    {
        return TwoFactorUserMeta::get($user_id, self::SECRET_META_KEY);
    }

    public function set_user_totp_key($user_id, $key)
    {
        return TwoFactorUserMeta::update($user_id, self::SECRET_META_KEY, $key);
    }

    public function delete_user_totp_key($user_id)
    {
        return TwoFactorUserMeta::delete($user_id, self::SECRET_META_KEY);
    }

    public function generate_key()
    {
        $tfa = new \RobThree\Auth\TwoFactorAuth();
        return $tfa->createSecret();
    }

    public function get_enrollment_uri($username, $secret)
    {
        $sitename = get_site_preference('sitename', 'My Website');
        $tfa = new \RobThree\Auth\TwoFactorAuth($sitename);
        return $tfa->getQRText($username, $secret);
    }
}
