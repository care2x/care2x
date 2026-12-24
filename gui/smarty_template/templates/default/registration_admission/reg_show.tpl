{{* Person registration: patient data card left (photo above) | options card right, fill width *}}
<table width="100%" cellspacing="0" cellpadding="0"><tbody>
<tr><td>{{include file="registration_admission/reg_tabs.tpl"}}</td></tr>
<tr><td>
<div class="care2x-reg-layout">
<div class="care2x-reg-patient">{{$sRegForm}}</div>
<div class="care2x-reg-options"><div class="care2x-notes-card"><div class="care2x-notes-menu">{{$sRegOptions}}</div><div class="care2x-notes-result-card"></div></div></div>
</div>
</td></tr>
<tr><td valign="top">{{$pbNewSearch}} {{$pbUpdateData}} {{$pbShowAdmData}} {{$pbAdmitInpatient}} {{$pbAdmitOutpatient}} {{$pbAdmitPrintout}} {{$pbRegNewPerson}}</td></tr>
<tr><td>{{$sSearchLink}}<br>{{$sArchiveLink}}<p>{{$pbCancel}}</td></tr>
</tbody></table>
