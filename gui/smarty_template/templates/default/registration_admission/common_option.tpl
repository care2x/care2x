{{* Options pages: patient tight left (photo above) | card (options menu | contents card) *}}
<table width="100%" cellspacing="0" cellpadding="0" class="care2x-option-frame"><tbody>
<tr><td>{{include file=$sTabsFile}}</td></tr>
<tr><td>
<div class="care2x-notes-layout">
<div class="care2x-notes-patient">{{include file="registration_admission/basic_data.tpl"}}</div>
<div class="care2x-notes-card">
<div class="care2x-notes-menu">{{$sOptionsMenu}}</div>
<div class="care2x-notes-result-card">{{include file="registration_admission/option_result_fragment.tpl"}}</div>
</div>
</div>
</td></tr>
<tr><td valign="top">{{$sBottomControls}} {{$pbPersonData}} {{$pbAdmitData}} {{$pbMakeBarcode}} {{$pbMakeWristBands}} {{$pbBottomClose}}</td></tr>
<tr><td>&nbsp;<br>{{$sAdmitLink}}<br>{{$sSearchLink}}<br>{{$sArchiveLink}}</td></tr>
</tbody></table>
