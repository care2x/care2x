	<div class="head">
		<div class="headline">
			{{$sToolbarTitle}}
		</div>
		<div class="help">
			<a href="{{$breakfile}}">{{$gifBack2}}</a>
			<a href="{{$pbHelp}}">{{$gifHilfeR}}</a>
			<a href="javascript:window.close();">{{$gifClose2}}</a>
	     </div>
	</div>
	<div class="patient_quickinfo">
		<div class="patient_qickinfo_cell">
			{{$LDCaseNr}} : {{$sPatientNumber}}
		</div>
		<div class="patient_qickinfo_cell">
			{{$LDLastName}} : {{$sNameLast}}
		</div>
		<div class="patient_qickinfo_cell">
			{{$LDFirstName}} : {{$sNameFirst}}
		</div>
		<div class="patient_qickinfo_cell">
			{{$LDBday}} : {{$sBirthDay}} <font color="black">{{$sDeathDate}}</font>
		</div>
	</div>