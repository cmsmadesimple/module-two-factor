<h4>Debug Info</h4>
<p><strong>$is_pro_installed:</strong> {if $is_pro_installed}true{else}false{/if}</p>
<p><strong>$is_pro_active:</strong> {if $is_pro_active}true{else}false{/if}</p>
{if $is_pro_installed && $mod_pro}
<p><strong>$mod_pro->IsProEnabled():</strong> {if $mod_pro->IsProEnabled()}true{else}false{/if}</p>
{/if}

<h4>Basic Preferences (TwoFactor)</h4>
<table class="pagetable">
  <thead>
    <tr>
      <th>Preference</th>
      <th>Value</th>
    </tr>
  </thead>
  <tbody>
    {foreach $basic_prefs as $pref}
    <tr>
      <td>{$pref.name|escape}</td>
      <td>{$pref.value|escape}</td>
    </tr>
    {/foreach}
  </tbody>
</table>

{if $mod_pro}
<h4>Pro Preferences (TwoFactorPro)</h4>
<table class="pagetable">
  <thead>
    <tr>
      <th>Preference</th>
      <th>Value</th>
    </tr>
  </thead>
  <tbody>
    {foreach $pro_prefs as $pref}
    <tr>
      <td>{$pref.name|escape}</td>
      <td>{$pref.value|escape}</td>
    </tr>
    {/foreach}
  </tbody>
</table>
{/if}

{if $reset_token}
  {form_start action='defaultadmin'}
    <input type="hidden" name="twofactor_csrf" value="{$reset_token}" />
    <button type="submit" name="{$actionid}clear_sms_prefs" value="1"
            onclick="return confirm('Clear the saved SMS credentials and settings?');">Clear SMS settings</button>
  {form_end}
{/if}
