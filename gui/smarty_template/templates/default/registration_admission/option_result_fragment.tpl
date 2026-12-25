{{* Person-registration option contents-card fragment: rendered inside
     the card on full page load, and alone for AJAX option loads
     (care2x_ajax=1, see js/care2x-options-ajax.js). *}}
{{if $sCardTitle}}<div class="care2x-card-title">{{$sCardTitle}}</div>{{/if}}
{{if $bShowNoRecord}}{{include file="registration_admission/common_norecord.tpl"}}{{/if}}
{{$sOptionBlock}}
