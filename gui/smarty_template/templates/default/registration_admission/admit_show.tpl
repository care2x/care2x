{{* Frame template for displaying admission data *}}
{{* Used by /modules/registration_admission/aufnahme_daten_zeigen.php *}}
{{* Elpidio Latorilla 2004-06-07 *}}

<table width="100%" cellspacing="0" cellpadding="0">
  <tbody>

    <tr>
      <td>{{include file="registration_admission/admit_tabs.tpl"}}</td>
    </tr>

    <tr>
      <td>
<div class="care2x-admit-layout"><div class="care2x-admit-patient">{{include file="registration_admission/admit_form.tpl"}}</div><div class="care2x-admit-options-cell"><div class="care2x-notes-card"><div class="care2x-notes-menu">{{$sAdmitOptions}}</div><div class="care2x-notes-result-card"></div></div></div></div>
	  </td>
    </tr>

	<tr>
      <td valign="top">
	  	{{$sAdmitBottomControls}} {{$pbBottomClose}}
	</td>
    </tr>

    <tr>
      <td>
	  	&nbsp;
		<br>
	  	{{$sAdmitLink}}
		<br>
		{{$sSearchLink}}
		<br>
		{{$sArchiveLink}}
	</td>
    </tr>

  </tbody>
</table>
