{literal}
<style>
#get_pro_c .tf-pro {
  max-width: 1080px;
  margin: 16px 0;
  color: #33475b;
  font: 14px/1.55 Arial, sans-serif;
  overflow-wrap: anywhere;
}
#get_pro_c .tf-pro :is(h2,h3,p,ul,ol,li) {
  margin: 0;
  padding: 0;
  border: 0;
  background: none;
  color: inherit;
  font: inherit;
  list-style: none;
  text-transform: none;
}
#get_pro_c .tf-pro h2 { font-size: 19px; font-weight: bold; color: #203d56; }
#get_pro_c .tf-pro h3 { font-size: 16px; font-weight: bold; color: #205777; }
#get_pro_c .tf-pro a { color: #096597; text-decoration: underline; text-underline-offset: 3px; }
#get_pro_c .tf-pro a:hover { color: #003753; }
#get_pro_c .tf-pro a:focus-visible { outline: 2px solid #146391; outline-offset: 3px; }
#get_pro_c .tf-pro-intro {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 18px;
  padding: 22px;
  background: #edf6fc;
  border-left: 4px solid #2878a6;
  border-radius: 4px;
}
#get_pro_c .tf-pro-intro div { flex: 1 1 320px; }
#get_pro_c .tf-pro-intro h2 { font-size: 25px; line-height: 1.25; margin-bottom: 6px; }
#get_pro_c .tf-pro-intro svg { width: 44px; height: 48px; color: #22729f; }
#get_pro_c .tf-pro a.tf-pro-buy {
  display: inline-block;
  background: #387722;
  border-radius: 4px;
  padding: 11px 18px;
  font-weight: bold;
  color: white;
  text-decoration: none;
}
#get_pro_c .tf-pro a.tf-pro-buy:hover { background: #285d17; }
#get_pro_c .tf-pro-links { display: flex; flex-wrap: wrap; gap: 6px 22px; margin: 14px 0 24px; }
#get_pro_c .tf-pro-features {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 255px), 1fr));
  gap: 18px 30px;
  margin: 12px 0 24px;
  padding: 18px 0;
  border-block: 1px solid #d5e0e8;
}
#get_pro_c .tf-pro-features li { position: relative; padding-left: 20px; margin-top: 9px; }
#get_pro_c .tf-pro-features li::before {
  content: "✓";
  color: #387722;
  font-weight: bold;
  position: absolute;
  left: 0;
}
#get_pro_c .tf-pro ol { counter-reset: install; }
#get_pro_c .tf-pro ol li {
  counter-increment: install;
  position: relative;
  padding-left: 38px;
  min-height: 26px;
  margin-top: 14px;
}
#get_pro_c .tf-pro ol li::before {
  content: counter(install);
  position: absolute;
  left: 0;
  top: -2px;
  width: 26px;
  line-height: 26px;
  border-radius: 50%;
  text-align: center;
  font-weight: bold;
  background: #e2eff7;
  color: #205777;
}
</style>
{/literal}

<section class="tf-pro" aria-labelledby="tf-pro-title">
  <div class="tf-pro-intro">
    <svg viewBox="0 0 44 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
      <path d="M22 3 40 10v12c0 11-9 19-18 23C13 41 4 33 4 22V10Z"/>
      <path d="m13 23 6 6 12-13"/>
    </svg>
    <div>
      <h2 id="tf-pro-title">TwoFactor Pro</h2>
      <p>Require 2FA for administrators, manage security keys and get alerts for suspicious activity.</p>
    </div>
    <a class="tf-pro-buy" href="https://pixelsolutions.biz/plugins/twofactor/" target="_blank" rel="noopener noreferrer">Get TwoFactor Pro ↗</a>
  </div>
  <div class="tf-pro-links">
    <a href="https://pixelsolutions.biz/plugins/twofactor/" target="_blank" rel="noopener noreferrer">Full feature list</a>
    <a href="https://pixelsolutions.biz/documentation/twofactor/" target="_blank" rel="noopener noreferrer">Documentation</a>
    <a href="https://pixelsolutions.biz/contact" target="_blank" rel="noopener noreferrer">Professional support</a>
  </div>

  <h2>Pro features</h2>
  <div class="tf-pro-features">
    <div>
      <h3>Passkeys and security keys</h3>
      <ul>
        <li>Register unlimited passkeys per user.</li>
        <li>Use a YubiKey, Titan Key or other FIDO2 security key as the primary second factor.</li>
        <li>Identify the authenticator make and model using its AAGUID.</li>
      </ul>
    </div>
    <div>
      <h3>Sign-in protection</h3>
      <ul>
        <li>Require 2FA for every administrator.</li>
        <li>Increase the wait between failed sign-in attempts.</li>
        <li>Block malicious IP addresses.</li>
        <li>Remember trusted devices for 30 days.</li>
      </ul>
    </div>
    <div>
      <h3>Administration and alerts</h3>
      <ul>
        <li>Review registered keys across all accounts.</li>
        <li>Manage each user's 2FA status.</li>
        <li>Receive email alerts for suspicious activity.</li>
      </ul>
    </div>
  </div>

  <h2>How to install TwoFactor Pro</h2>
  <ol>
    <li>Keep the <a href="https://pixelsolutions.biz/documentation/twofactor/how-to-install-twofactor-free-version/" target="_blank" rel="noopener noreferrer">free TwoFactor module</a> installed. Pro extends it.</li>
    <li>Purchase a license from <a href="https://pixelsolutions.biz/plugins/twofactor/" target="_blank" rel="noopener noreferrer">Pixel Solutions</a>.</li>
    <li>Download the TwoFactor Pro ZIP file from <a href="https://pixelsolutions.biz/account/downloads/" target="_blank" rel="noopener noreferrer">your account downloads</a>.</li>
    <li>Extract the ZIP file into the <code>modules</code> directory. Open <strong>Site Admin &gt; Module Manager</strong> and click <strong>Install</strong> next to TwoFactorPro.</li>
    <li>Open <strong>Site Admin &gt; TwoFactor Settings &gt; Pro &gt; Pro License</strong>. Enter your key and click <strong>Verify License</strong>.</li>
  </ol>
</section>
