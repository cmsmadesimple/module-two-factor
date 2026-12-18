<h3>{$mod->Lang('two_factor_settings')}</h3>

{if $enforce_2fa && !$user_has_2fa} 
    <div class="warning" style="margin: 20px 0; padding: 15px; background: #fff3cd; border: 1px solid #ffc107;">
        <h3 style="margin-top: 0;">{$mod->Lang('2fa_required')}</h3>
        <p>{$mod->Lang('2fa_required_message')}</p>
    </div>
{/if}
