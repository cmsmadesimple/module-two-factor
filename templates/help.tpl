<div id="page_tabs">

  <div  id="general">
    General
  </div>
  <div id="using">
    How Do I Use It
  </div>
  <div id="customization">
    Customization
  </div>
  {if $have_2fpro}
  <div id="pro_settings">
    Pro Settings
  </div>
  {/if}
  <div id="hooks">
    Hooks
  </div>
  {if !$have_2fpro}
  <div id="get_pro">
    Get Pro
  </div>
  {/if}
</div>

<div class="clearb"></div>
<div id="page_content">

  <div id="general_c">
    {include file='module_file_tpl:TwoFactor;help_general_tab.tpl'}
  </div>
  <div id="using_c">
    {include file='module_file_tpl:TwoFactor;help_using_tab.tpl'}
  </div>
  <div id="customization_c">
    {include file='module_file_tpl:TwoFactor;help_customization_tab.tpl'}
  </div>

  {if $have_2fpro}
    <div id="pro_settings_c">
      {include file='module_file_tpl:TwoFactor;help_pro_settings_tab.tpl'}
    </div>
  {/if}
    <div id="hooks_c">
    {include file='module_file_tpl:TwoFactor;help_hooks_tab.tpl'}
  </div>
  {if !$have_2fpro}
  <div id="get_pro_c">
    {include file='module_file_tpl:TwoFactor;help_upgrade_tab.tpl'}
  </div>
  {/if}


  <div class="clearb"></div>
</div>