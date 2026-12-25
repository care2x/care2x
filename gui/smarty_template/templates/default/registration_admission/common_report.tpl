{{* Notes & Reports: patient tight left | notes card (menu | contents card) *}}
<table width="100%" cellspacing="0" cellpadding="0" class="care2x-option-frame"><tbody>
<tr><td>{{include file=$sTabsFile}}</td></tr>
<tr><td>
<div class="care2x-notes-layout">
<div class="care2x-notes-patient">{{include file="registration_admission/basic_data.tpl"}}<p class="care2x-notes-back">{{$sBackIcon}} {{$sBackLink}}</p></div>
<div class="care2x-notes-card">
<div class="care2x-notes-menu">{{$sOptionsMenu}}</div>
<div class="care2x-notes-result-card" aria-live="polite">
{{include file="registration_admission/notes_result_fragment.tpl"}}
</div>
</div>
</div>
</td></tr>
<tr><td valign="top">{{$sBottomControls}} {{$pbPersonData}} {{$pbAdmitData}} {{$pbMakeBarcode}} {{$pbMakeWristBands}} {{$pbBottomClose}}</td></tr>
<tr><td>&nbsp;<br>{{$sAdmitLink}}<br>{{$sSearchLink}}<br>{{$sArchiveLink}}</td></tr>
</tbody></table>
