<h3>{$mod->Lang('setup_sms')}</h3>

{if $credits_configured}
  <p class="information">
    {$mod->Lang('sms_provider_label')|escape}: <strong>{$mod->Lang('sms_provider_prepaid')|escape}</strong>
  </p>
{/if}

{if $message != ''}<div class="{$message.class}"><p class="pagemessage">{$message.text|escape}</p></div>{/if}

{if !$credits_configured}
  <div class="pageoverflow">
    <p class="warning">SMS credits not configured. Please contact your administrator.</p>
  </div>
  
  <div class="pageoverflow">
    <p class="pageinput">
      <a href="{cms_action_url action='defaultadmin' active_tab='sms'}">{$mod->Lang('sms_settings')}</a>
    </p>
  </div>
{else}

  {form_start action='setup_sms_credit_enabled'}
    <input type="hidden" name="twofactor_csrf" value="{$twofactor_csrf}" />
    {if $pending_phone && !$is_enabled}
      <div class="pageoverflow">
        <p class="pagetext">{$mod->Lang('verification_code_sent', $pending_phone)|escape}</p>
      </div>
      
      <div class="pageoverflow">
        <p class="pagetext">{$mod->Lang('verification_code')}:</p>
        <p class="pageinput">
          <input type="text" name="{$actionid}code" value="" size="10" placeholder="123456" autocomplete="off" />
        </p>
      </div>
      
      <div class="pageoverflow">
        <p class="pageinput">
          <input type="submit" name="{$actionid}verify_code" value="{$mod->Lang('verify_phone')}" />
          <input type="submit" name="{$actionid}resend_code" value="{$mod->Lang('resend_code')}" />
          <input type="submit" name="{$actionid}change_phone" value="{$mod->Lang('change_phone')}" />
          <input type="submit" name="{$actionid}cancel" value="{$mod->Lang('cancel')}" />
        </p>
      </div>
      
    {elseif $is_enabled}
      <div class="pageoverflow">
        <p class="information"><strong>{$mod->Lang('verified')}</strong></p>
      </div>
      
      <div class="pageoverflow">
        <p class="pagetext">{$mod->Lang('sms_enabled_info', $phone)|escape}</p>
      </div>
      
      <div class="pageoverflow">
        <p class="pageinput">
          <input type="submit" name="{$actionid}disable" value="{$mod->Lang('disable_sms')}" />
          <input type="submit" name="{$actionid}cancel" value="{$mod->Lang('cancel')}" />
        </p>
      </div>
      
    {else}
      <div class="pageoverflow">
        <p class="pagetext">{$mod->Lang('sms_setup_info')}</p>
      </div>
      
      <div class="pageoverflow">
        <p class="pagetext">{$mod->Lang('phone_number')}:</p>
        <p class="pageinput">
          <input type="tel" name="{$actionid}phone" value="" size="20" placeholder="+1234567890" />
          <br/><small>{$mod->Lang('phone_format_help')}</small>
        </p>
      </div>
      
      <div class="pageoverflow">
        <p class="pageinput">
          <input type="submit" name="{$actionid}send_verification" value="{$mod->Lang('send_verification_code')}" />
          <input type="submit" name="{$actionid}cancel" value="{$mod->Lang('cancel')}" />
        </p>
      </div>
    {/if}
  {form_end}
{/if}
