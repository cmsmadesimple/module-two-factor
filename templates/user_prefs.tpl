<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0px;">
  <h3 style="margin:0;">{$mod->Lang('two_factor_settings')}</h3>
  <a href="https://pixelsolutions.biz" target="_blank" rel="noopener noreferrer">
    <img src="https://pixelsolution.s3.eu-south-1.amazonaws.com/logos/LOGO_3_COLOR_300.png" alt="Pixel Solutions" style="height:40px;" />
  </a>
</div>

{if $enforce_2fa && !$user_has_2fa} 
    <div class="warning" style="margin: 20px 0; padding: 15px; background: #fff3cd; border: 1px solid #ffc107;">
        <h3 style="margin-top: 0;">{$mod->Lang('2fa_required')}</h3>
        <p>{$mod->Lang('2fa_required_message')}</p>
    </div>
{/if}
