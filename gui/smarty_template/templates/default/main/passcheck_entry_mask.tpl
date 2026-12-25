{{if $bCleanLogin}}
<div class="care2x-login-wrap">
	<div class="care2x-login-card">
		{{if $bShowErrorPrompt}}
			<div class="care2x-login-error">{{$sErrorMsg}}</div>
		{{/if}}
		<FORM {{$sPassFormParams}}>
			<label class="care2x-login-label" for="care2x-login-userid">{{$LDUserPrompt}}</label>
			<INPUT class="care2x-login-input" id="care2x-login-userid" type="text" name="userid" maxlength="25" autocomplete="username">
			<label class="care2x-login-label" for="care2x-login-keyword">{{$LDPwPrompt}}</label>
			<INPUT class="care2x-login-input" id="care2x-login-keyword" type="password" name="keyword" maxlength="25" autocomplete="current-password">
			{{* Do not move the sPassHiddenInputs outside of the <form></form> block *}}
			{{$sPassHiddenInputs}}
			<div class="care2x-login-buttons">{{$sPassSubmitButton}}{{$sCancelButton}}</div>
		</form>
	</div>
</div>
{{else}}
{{* pass_entry_mask.tpl  Password check entry template *}}

<!--<table width=100% border=0 cellpadding="0" cellspacing="0">-->


	<tr>
		<td class="passborder" colspan=3>&nbsp;</td>
	</tr>

	<tr>
		<td class="passborder" width=1%></td>
		<td class="passbody">
			<p><br>
			<center>

			{{if $bShowErrorPrompt}}
				<table border=0>
					<tr>
						<td>{{$sMascotImg}}</td>
						<td align="center">{{$sErrorMsg}}</td>
					</tr>
				</table>
			{{/if}}

			<table border=0 cellpadding=0  cellspacing=0>
				<tr>
					{{$sMascotColumn}}
					<td valign=top>
						<table cellspacing=0 class="passmaskframe">
							<tr>
								<td>
									<table cellpadding=20 cellspacing=0 class="passmask">
										<tr>
											<td>

												<p>
												<FORM {{$sPassFormParams}}>
													<div class="prompt">
														{{$LDPwNeeded}}!<p>
													</div>
													<nobr>{{$LDUserPrompt}}:</nobr>
													<br>
													<INPUT type="text" name="userid" size="14" maxlength="25"> <p>
													<nobr>{{$LDPwPrompt}}:<br>
													<INPUT type="password" name="keyword" size="14" maxlength="25">

													{{* Do not move the sPassHiddenInputs outside of the <form></form> block *}}
													{{$sPassHiddenInputs}}

													</nobr><p>
													{{$sPassSubmitButton}}&nbsp;&nbsp;&nbsp;&nbsp;{{$sCancelButton}}
												</form>

											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</td>
				</tr>
			</table>

			<p><br>
			</center>

		</td>
		<td class="passborder">
			&nbsp;
			</td>
	</tr>

	<tr >
		<td class="passborder" colspan=3>&nbsp;</td>
	</tr>

</table>
{{/if}}
