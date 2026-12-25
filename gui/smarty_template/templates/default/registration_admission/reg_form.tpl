		{{*  Javascript block local to this form template *}}
		{{$sRegFormJavaScript}}

		{{* The duplicate data error block *}}
		{{if $error || $errorDupPerson}}
			{{include file="registration_admission/reg_error_duplicate.tpl"}}
		{{/if}}

		{{* extra block for additional front text *}}
		{{$pretext}}
		
		{{if $bSetAsForm}}
		<form method="post" action="{{$thisfile|h}}" name="aufnahmeform" ENCTYPE="multipart/form-data" onSubmit="return chkform(this)">
		{{/if}}

		<table border=0 cellspacing=0 cellpadding=0 {{$sFormWidth}}>
{{if $bPhotoAbove}}<colgroup><col style="width:44%"><col style="width:56%"><col style="width:0"></colgroup>{{/if}}
{{if $bPhotoAbove}}<tr><td colspan="3" align="center" class="photo_id care2x-photo-above"><a href="#" onClick="showpic(document.aufnahmeform.photo_filename)"><img {{$img_source}} name="headpic"></a><br>{{$LDPhoto}}<br>{{$sFileBrowserInput}}</td></tr>{{/if}}
				<tr>
					<td class="reg_item">
						{{$LDRegistryNr}}
					</td>
					<td class="reg_input">
						{{$pid|h}}
					</td>
{{if !$bPhotoAbove}}					<td {{$sPicTdRowSpan}} class="photo_id" align="center">
						<a href="#"  onClick="showpic(document.aufnahmeform.photo_filename)"><img {{$img_source}} name="headpic"></a>
						<br>
						{{$LDPhoto}}
						<br>
						{{$sFileBrowserInput}}
					</td>{{/if}}
				</tr>

				<tr>
					<td  class="reg_item">
						{{$LDRegDate}}
					</td>
					<td class="reg_input">
						<FONT color="#800000">
						{{$sRegDate}}
					</td>
				</tr>

				<tr>
					<td  class="reg_item">
						{{$LDRegTime}}
					</td>
					<td class="reg_input">
						<FONT color="#800000">
						{{$sRegTime}}
					</td>
				</tr>

				{{* The following tags contain rows patterned after the  "registration_admission/reg_row.tpl" template *}}

				{{$sPersonTitle}}
				{{$sNameLast}}
				{{$sNameFirst}}
				{{$sName2}}
				{{$sName3}}
				{{$sNameMiddle}}
				{{$sNameMaiden}}
				{{$sNameOthers}}

				<tr>
					<td class="reg_input_must">
						{{$LDBday}}
					</td>
					<td colspan=2 class="reg_input_must">
						{{$sBdayInput}}&nbsp;{{$sCrossImg}} {{$sDeathDate}}
					</td>
				</tr>

				<tr>
					<td class="reg_input_must">
						{{$LDSex}}
					</td>
					<td colspan=2 class="reg_input_must">
						{{$sSexM}} {{$LDMale}}&nbsp;&nbsp; {{$sSexF}} {{$LDFemale}}
					</td>
				</tr>

			{{if $LDBloodGroup}}
				<tr>
				<td class="reg_item">
					{{$LDBloodGroup}}
				</td>
				<td colspan=2 class="reg_input">
					{{$sBGAInput}}{{$LDA}}  &nbsp;&nbsp; {{$sBGBInput}}{{$LDB}} &nbsp;&nbsp; {{$sBGABInput}}{{$LDAB}}  &nbsp;&nbsp; {{$sBGOInput}}{{$LDO}}
				</td>
				</tr>
			{{/if}}

			{{if $LDCivilStatus}}
				<tr>
				<td class="reg_item">
					{{$LDCivilStatus}}
				</td>
				<td colspan=2 class="reg_input">
					{{$sCSSingleInput}}{{$LDSingle}}  &nbsp;&nbsp;
					{{$sCSMarriedInput}}{{$LDMarried}} &nbsp;&nbsp;
					{{$sCSDivorcedInput}}{{$LDDivorced}}  &nbsp;&nbsp;
					{{$sCSWidowedInput}}{{$LDWidowed}} &nbsp;&nbsp;
					{{$sCSSeparatedInput}}{{$LDSeparated}}
				</td>
				</tr>
			{{/if}}

				<tr>
				<td colspan=3>
					{{$LDAddress}}
				</td>
				</tr>

				<tr>
					<td class="reg_input_must">
						{{$LDStreet}}
					</td>
					<td colspan=2 class="reg_input_must">
						{{$sStreetInput}}
					</td>
				</tr>

				<tr>
					<td class="reg_input_must">
						{{$LDStreetNr}}
					</td>
					<td colspan=2 class="reg_input_must">
						{{$sStreetNrInput}}
					</td>
				</tr>

				<tr>
					<td class="reg_input_must">
						{{$LDTownCity}}
					</td>
					<td colspan=2 class="reg_input_must">
						{{$sTownCityInput}}
					</td>
				</tr>

				<tr>
					<td class="reg_input_must">
						{{$LDZipCode}}
					</td>
					<td colspan=2 class="reg_input_must">
						{{$sZipCodeInput}}
					</td>
				</tr>

			{{if $bShowInsurance}}

				<tr class="reg_input_must">
				<td>
					&nbsp;
				</td>
				<td colspan=2 >
					{{$sErrorInsClass}} 
					{{foreach from=$sInsClasses item=InsClass}}
						{{$InsClass}}
					{{/foreach}}
				</td>
			
				</tr>
				
				<tr>
					<td>
						{{$sInsuranceNr}}
					</td>
				</tr>
				
				<tr>
				<td class="reg_item">
					{{$LDInsuranceCo}}
				</td>
				<td colspan=2 class="reg_input">
					{{$sInsCoNameInput}} {{$sInsCoMiniCalendar}}
				</td>	
				</tr>
			{{/if}}

			{{if $bNoInsurance}}
				<tr>
				<td>
					&nbsp;
				</td>
				<td colspan=2 class="reg_input">
					{{$LDSeveralInsurances}}
				</td>
				</tr>
			{{/if}}

				{{* The following tags contain rows patterned after the  "registration_admission/reg_row.tpl" template *}}

				{{$sPhone1}}
				{{$sPhone2}}
				{{$sCellPhone1}}
				{{$sCellPhone2}}
				{{$sFax}}
				{{$sEmail}}
				{{$sCitizenship}}
				{{$sSSSNr}}
				{{$sNatIdNr}}
				{{$sReligion}}

				<tr>
				<td class="reg_item">
					{{$LDEthnicOrig}}
				</td>
				<td colspan=2 class="reg_input">
					{{$sEthnicOrigInput}} {{$sEthnicOrigMiniCalendar}}
				</td>
			</tr>
			
			{{if $bShowOtherHospNr}}
				<tr>
				<td class="reg_item" valign=top class="reg_input">
					{{$LDOtherHospitalNr}}
				</td>
				<td colspan=2 class="reg_input">
					{{$sOtherNr}}
					{{$sOtherNrSelect}}
				</td>
				</tr>
				{{/if}}

				<tr>
				<td class="reg_item">
					{{$LDRegBy}}
				</td>
				<td colspan=2 class="reg_input">
					{{$sRegByInput}}
				</td>
			</tr>
		</table>

		{{$sHiddenInputs}}
		{{$sUpdateHiddenInputs}}
		<p>
		{{$pbSubmit}} &nbsp;&nbsp; {{$pbReset}} {{$pbForceSave}}

		{{if $bSetAsForm}}
		</form>
		{{/if}}

		{{$sNewDataForm}}
