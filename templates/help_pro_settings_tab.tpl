<h3>TwoFactor Pro Settings</h3>

<p>These settings apply when the optional TwoFactor Pro module is installed.</p>

<h3>License Activation</h3>
<ol>
  <li>Go to <strong>TwoFactor Settings &gt; Pro &gt; Pro License</strong></li>
  <li>Enter your license key</li>
  <li>Click "Verify License"</li>
</ol>

<h3>Pro Features Configuration</h3>

<h4>Enforce 2FA</h4>
<p>Force all admin users to enable two-factor authentication before accessing the admin panel.</p>
<ul>
  <li>Users without 2FA enabled will be redirected to setup page</li>
  <li>Cannot be bypassed once enabled</li>
</ul>

<h4>Rate Limiting</h4>
<p>Protect against brute-force attacks with exponential backoff.</p>
<ul>
  <li><strong>Max Attempts Before Lockout:</strong> Number of failed attempts before account is locked</li>
  <li><strong>Max Attempts Before Password Reset:</strong> Number of failed attempts before password reset is required</li>
  <li>Automatic exponential backoff delays between attempts</li>
</ul>

<h4>Trusted Devices</h4>
<p>Allow users to remember trusted devices for 30 days.</p>
<ul>
  <li>Users can check "Remember this device for 30 days" during verification</li>
  <li>Device fingerprinting for enhanced security</li>
  <li>Users can manage trusted devices in My Preferences</li>
  <li>Automatic cleanup of expired devices</li>
</ul>

<h4>Admin Notifications</h4>
<p>Receive email alerts for security events:</p>
<ul>
  <li>Multiple failed verification attempts</li>
  <li>Account lockouts</li>
  <li>Suspicious activity detection</li>
</ul>

<h4>IP Blacklist</h4>
<p>Block malicious IP addresses from accessing 2FA verification.</p>
<ul>
  <li>Enter one IP address per line</li>
  <li>Supports CIDR notation (e.g., 192.168.1.0/24)</li>
  <li>Blocked IPs cannot attempt verification</li>
</ul>

<h3>User Management</h3>

<p>View and manage all users' 2FA status from <strong>TwoFactor Settings &gt; Pro &gt; User Management</strong>:</p>
<ul>
  <li>See which users have 2FA enabled</li>
  <li>View primary authentication method for each user</li>
  <li>Reset user 2FA settings if needed</li>
  <li>Force enable/disable 2FA for specific users</li>
</ul>

<h3>Passkeys &amp; Security Keys (Pro)</h3>

<p>TwoFactor Pro adds full WebAuthn support with two separate authentication methods:</p>

<h4>Passkey vs Security Key</h4>
<table class="pagetable">
  <thead>
    <tr><th>Feature</th><th>Passkey (Free + Pro)</th><th>Security Key (Pro only)</th></tr>
  </thead>
  <tbody>
    <tr><td>Authenticator type</td><td>Platform (built into device)</td><td>Cross-platform (external hardware)</td></tr>
    <tr class="row2"><td>Examples</td><td>Windows Hello, Touch ID, Face ID</td><td>YubiKey, Google Titan Key, Feitian, SoloKeys</td></tr>
    <tr><td>Keys per user (Free)</td><td>1</td><td>—</td></tr>
    <tr class="row2"><td>Keys per user (Pro)</td><td>Unlimited</td><td>Unlimited</td></tr>
    <tr><td>Selectable as primary method</td><td>Yes</td><td>Yes (Pro only)</td></tr>
    <tr class="row2"><td>Login prompt</td><td>Biometric / device PIN</td><td>Insert key and tap</td></tr>
  </tbody>
</table>

<p><strong>Security Key</strong> appears as a separate selectable primary method in the user's method list when Pro is active and the user has registered at least one physical key. This means users can choose to always log in with their YubiKey without being prompted for biometrics.</p>

<h4>Multiple Keys Per User</h4>
<p>Pro users can register multiple passkeys and security keys from <strong>My Preferences &gt; TwoFactor &gt; Security Keys</strong> tab. This is recommended for:</p>
<ul>
  <li>Having a backup key in case the primary is lost</li>
  <li>Using different keys on different devices (e.g., laptop fingerprint + USB key)</li>
  <li>Keeping a physical backup key in a secure location</li>
</ul>

<h4>Key Management Dashboard</h4>
<p>Admins can view and manage all users' registered keys from <strong>TwoFactor Settings &gt; Pro &gt; User Management</strong>:</p>
<ul>
  <li>See all registered keys across all users</li>
  <li>View key type, authenticator name (auto-detected via AAGUID), registration date, and last used date</li>
  <li>Delete individual keys for any user</li>
  <li>Remove all keys for a specific user</li>
</ul>

<h4>Supported Physical Security Keys</h4>
<ul>
  <li><strong>USB:</strong> YubiKey 5 series, Google Titan USB-A/USB-C, Feitian, SoloKeys</li>
  <li><strong>NFC:</strong> YubiKey 5 NFC, Google Titan Key</li>
  <li><strong>Bluetooth:</strong> Titan Security Key (BLE)</li>
</ul>

<h3>Email Templates</h3>

<p>Customize security notification emails from <strong>TwoFactor Settings &gt; Pro &gt; Templates</strong>:</p>
<ul>
  <li><strong>Account Locked:</strong> Sent when user is locked out</li>
  <li><strong>Password Reset Required:</strong> Sent when password reset is triggered</li>
  <li><strong>Suspicious Activity:</strong> Sent when unusual activity is detected</li>
</ul>

<p>Available template variables:</p>
<ul>
  <li><code>{literal}{$username}{/literal}</code> - The username</li>
  <li><code>{literal}{$ip_address}{/literal}</code> - IP address of the attempt</li>
  <li><code>{literal}{$timestamp}{/literal}</code> - Time of the event</li>
  <li><code>{literal}{$failed_attempts}{/literal}</code> - Number of failed attempts</li>
</ul>
