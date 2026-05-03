<div class="pageoverflow">
  <h3>{$mod->Lang('donations_tab')}</h3>
  <div style="border:1px solid #cfd7df;padding:12px;border-radius:3px;background:#fff;max-width:850px;">
    <strong>{$sponsorstext|escape}</strong>
    <div style="display:flex;align-items:center;gap:12px;margin-top:10px;flex-wrap:wrap;">
      <img
        src="{$donations_sponsor_logo_url|escape}"
        alt="{$donations_sponsor_logo_alt|escape}"
        width="48"
        height="48"
        style="max-height:48px;width:auto;object-fit:contain;flex-shrink:0;"
        loading="lazy"
        decoding="async"
      />
      <a href="{$donations_sponsor_href|escape}" target="_blank" rel="noopener noreferrer">{$donations_sponsor_link|escape}</a>
    </div>
  </div>
  <br/>
  <div>{$donationstext}</div>
  <br/><br/>
  <a href="https://www.paypal.com/paypalme/KimBS?locale.x=en_US&amp;country.x=NO" target="_blank" rel="noopener noreferrer">
    <img src="https://www.paypal.com/en_US/i/btn/btn_donate_LG.gif" alt="Donate with PayPal" width="122" height="47" style="border:0;max-width:100%;height:auto;" loading="lazy" decoding="async" />
  </a>
</div>

{$settings_form_start}
<input type="hidden" name="{$actionid}active_tab" value="donations">
<input type="hidden" name="{$actionid}show_donations_tab" value="0">
<div class="pageoverflow" style="margin-top:8px;">
  <p class="pageinput">{$hidedonationssubmit}</p>
</div>
{$settings_form_end}
