<BODY>
<form name="frmeddga" method="POST" action="im_sch_calculator.php<?php echo URL_APPEND; ?>">
<div align="center">
<table border="2" cellspacing="5" style="border-collapse: collapse" bordercolor="#FFFFFF" width="500" bordercolorlight="#CCCCCC" bordercolordark="#C0C0C0" bgcolor="#FFFFFF" cellpadding="0">
  <tr>
    <td width="100%" bgcolor="#CCCCCC">
    <p align="center"><i><font face="Verdana" color="#FF0000"><?php echo $LDImmSchFormTitle; ?></font></i></td>
  </tr>
  <tr>
    <td width="100%">
    <table border="2" cellspacing="4" style="border-collapse: collapse" bordercolor="#FFFFFF" width="100%" bordercolorlight="#CCCCCC" bordercolordark="#808080" bgcolor="#C0C0C0" cellpadding="0">
      <tr>
        <td width="50%" bgcolor="#CCCCCC">
        <p align="right"><b><font face="Verdana" size="2" color="#0000FF"><?php echo $LDImmSchChildIs; ?></font></b></td>
        <td width="50%" bgcolor="#CCCCCC">
          <select size="1" name="TheSex">
          <option value="1"><?php echo $LDImmSchMale; ?></option>
          <option value="2"><?php echo $LDImmSchFemale; ?></option>
          </select></td>
      </tr>
      <tr>
        <td width="50%" bgcolor="#CCCCCC">
        <p align="right"><b><font face="Verdana" size="2" color="#0000FF"><?php echo $LDImmSchBirthdate; ?></font></b></td>
        <td width="50%" bgcolor="#CCCCCC">
          <font face="Verdana">&nbsp;<select size="1" name="TheDay">
          <option selected>01</option>
          <option>02</option>
          <option>03</option>
          <option>04</option>
          <option>05</option>
          <option>06</option>
          <option>07</option>
          <option>08</option>
          <option>09</option>
          <option>10</option>
          <option>11</option>
          <option>12</option>
          <option>13</option>
          <option>14</option>
          <option>15</option>
          <option>16</option>
          <option>17</option>
          <option>18</option>
          <option>19</option>
          <option>20</option>
          <option>21</option>
          <option>22</option>
          <option>23</option>
          <option>24</option>
          <option>25</option>
          <option>26</option>
          <option>27</option>
          <option>28</option>
          <option>29</option>
          <option>30</option>
          <option>31</option>
          </select><font size="2">/</font><select size="1" name="TheMonth">
          <option value="01" selected><?php echo $LDImmSchMonth[1]; ?></option>
          <option value="02"><?php echo $LDImmSchMonth[2]; ?></option>
          <option value="03"><?php echo $LDImmSchMonth[3]; ?></option>
          <option value="04"><?php echo $LDImmSchMonth[4]; ?></option>
          <option value="05"><?php echo $LDImmSchMonth[5]; ?></option>
          <option value="06"><?php echo $LDImmSchMonth[6]; ?></option>
          <option value="07"><?php echo $LDImmSchMonth[7]; ?></option>
          <option value="08"><?php echo $LDImmSchMonth[8]; ?></option>
          <option value="09"><?php echo $LDImmSchMonth[9]; ?></option>
          <option value="10"><?php echo $LDImmSchMonth[10]; ?></option>
          <option value="11"><?php echo $LDImmSchMonth[11]; ?></option>
          <option value="12"><?php echo $LDImmSchMonth[12]; ?></option>
          </select><font size="2">/</font><select size="1" name="TheYear"><?php for($y=1990;$y<=(int)date('Y');$y++) echo '<option'.($y==(int)date('Y')?' selected':'').'>'.$y.'</option>'; ?></select></font></p>
        </td>
      </tr>
      <tr>
        <td width="50%" bgcolor="#CCCCCC">
        <p align="right"><b><font face="Verdana" size="2" color="#0000FF"><?php echo $LDImmSchSchedule; ?></font></b></td>
        <td width="50%" bgcolor="#CCCCCC">
          <select size="1" name="TheSchedule">
          <option value="iap2025" selected><?php echo $LDImmSchScheduleLabel['iap2025']; ?></option>
          <option value="uip"><?php echo $LDImmSchScheduleLabel['uip']; ?></option>
          <option value="legacy2003"><?php echo $LDImmSchScheduleLabel['legacy2003']; ?></option>
          <option value="tanzania"><?php echo $LDImmSchScheduleLabel['tanzania']; ?></option>
          </select></td>
      </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td width="100%" bgcolor="#C0C0C0">
    <p align="center"><button name="calculate" type="submit"><font face="Verdana"><?php echo $LDImmSchCalculate; ?></font></button>
    </td>
  </tr>
  <tr>
    <td width="100%" bgcolor="#FFFFCC">
    <p align="center"><font size="1" face="Verdana"><?php echo $LDImmSchFormCopyright; ?></font></td>
  </tr>
</table>
<INPUT TYPE="hidden" NAME="do" VALUE="calculate">
</form>
</div>