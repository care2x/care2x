{{* Notes & Reports contents-card fragment: rendered inside the card on
     full page load, and alone for AJAX menu loads (care2x_ajax=1). *}}
{{if $sCardTitle}}<div class="care2x-card-title">{{$sCardTitle}}</div>{{/if}}
{{if $bShowEntryForm}}{{$sFormJavaScript}}{{/if}}
{{if $bShowNoRecord}}{{include file="registration_admission/common_norecord.tpl"}}
{{elseif $bShowEntryForm}}{{include file="registration_admission/report_input_form.tpl"}}
{{else}}{{include file="registration_admission/report_frame.tpl"}}{{/if}}
{{if $sNewRecLink}}<p class="care2x-notes-newrec">{{$sNewRecLink}}</p>{{/if}}
