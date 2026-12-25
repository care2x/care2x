{{* ward_occupancy.tpl 2004-06-15 Elpidio Latorilla *}}
{{* main frame containing ward list and submenu block *}}

{{$sWarningPrompt}}
<div class="care2x-ward-layout">
  <div class="care2x-ward-bed-card">{{include file="nursing/ward_occupancy_list.tpl"}}</div>
  <div class="care2x-ward-submenu">{{$sSubMenuBlock}}</div>
</div>
<p>
{{$pbClose}}
<br>
{{$sOpenWardMngmt}}
</p>
