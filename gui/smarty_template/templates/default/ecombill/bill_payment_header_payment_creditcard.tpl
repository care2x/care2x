<table border="0" width="80%" bordercolor="#000000">
	<tr bgColor="#eeeeee">
		<td align="left" colspan="4">{{$LDModeofPayment}}</td>
	</tr>
	<tr bgColor="#eeeeee">
		<td align="left">
			{{$LDCreditCard}} 		
			<input type="hidden" name="card_last4" value="{{$card_last4|h}}">
			<input type="hidden" name="R1" value="{{$card_brand|h}}">
			<input type="hidden" name="amtcc" value="{{$amtcc|h}}">
		<td align="right">
			{{$LDCardNumber}}
		</td>
		<td align="right">
			{{$LDAmount}}
		</td>
	</tr>
	<tr>
		<td colspan="2" align="right">
			{{$LDCardNumberData|h}}
		</td>
		<td align="right">
			{{$LDAmountData|h}}
		</td>
	</tr>
</table>