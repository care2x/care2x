<tr bgcolor="#eeeeee">
	{{if $itemID}}
	<td align="center" height="7">
		<input name="{{$itemName|h}}" id="{{$itemID|h}}" value="ON" type="checkbox">
	</td>
	{{/if}}
	<td align="center" height="7">{{$itemName|h}}</td>
	<td align="center" height="7">{{$itemCode|h}}</td>
	<td align="center" height="7">{{$itemPrice|h}}</td>
	<td align="center" height="7">{{$quantity}}</td>
</tr>
