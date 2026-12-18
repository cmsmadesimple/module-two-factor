# TwoFactor

Two-factor authentication module for CMS Made Simple. Adds 2FA to the admin login flow with multiple provider support.

## Providers

- **TOTP** (Authenticator App) - Google Authenticator, Authy, 1Password, etc.
- **Email** - One-time codes sent via email
- **SMS** - One-time codes sent via SMS (requires Twilio or Managed Credits)
- **Passkey** - WebAuthn/FIDO2 biometric and device authentication
- **Backup Codes** - One-time recovery codes

## Requirements

- CMS Made Simple 2.2.23+
- PHP 8.1+
- HTTPS (required for Passkey/WebAuthn support)

## Authenticator enrollment

The admin browser generates the QR image locally with the bundled MIT-licensed
[qrcode-generator 2.0.4](https://www.npmjs.com/package/qrcode-generator/v/2.0.4).
The manual setup key remains available if JavaScript is unavailable. Existing
enrollments are never rendered as QR codes.

## Third-Party Services

This module connects to external services for specific features. No data is sent unless the feature is explicitly configured and enabled by the site administrator.

### Managed SMS credits

- **Purpose:** Validates SMS credit license keys and checks remaining credits.
- **Data sent:** License key, site domain.
- **When:** Only when SMS Credits feature is enabled and configured.
- **Endpoint:** `https://api.pixelsolutions.biz`
- **Terms of Service:** https://pixelsolutions.biz/terms
- **Privacy Policy:** https://pixelsolutions.biz/privacy

### Twilio Verify API

- **Purpose:** Sends SMS verification codes to users during 2FA setup and login.
- **Data sent:** User phone number, verification code request.
- **When:** Only when Twilio SMS provider is enabled and configured with API credentials.
- **Endpoint:** `https://verify.twilio.com`
- **Terms of Service:** https://www.twilio.com/legal/tos
- **Privacy Policy:** https://www.twilio.com/legal/privacy

## Credits

Developed by Magal Hezi, Pixel Solutions. Contributed to the CMS Made Simple Foundation project.

[info@pixelsolutions.biz](mailto:info@pixelsolutions.biz) | [pixelsolutions.biz](https://pixelsolutions.biz)

## License

[MIT License](doc/LICENSE)
