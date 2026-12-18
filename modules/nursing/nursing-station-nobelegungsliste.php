<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
$c = $c ?? '';
error_reporting($ErrorLevel);
/**
* CARE2X Integrated Hospital Information System Deployment 2.1 - 2004-10-02
* GNU General Public License
* Copyright 2002,2003,2004,2005 Elpidio Latorilla
* elpidio@care2x.org,
*
* See the file "copy_notice.txt" for the licence notice
*/
define('LANG_FILE','nursing.php');
$local_user='ck_pflege_user';
require_once($root_path.'include/core/inc_front_chain_lang.php');
?>
<?php html_rtl($lang); ?>

<?php echo setCharSet(); ?>
<title></title>

</head><center>
<body>
<p>
&nbsp;
<p>
&nbsp;
<p>
<!-- <img src="<?php echo "../imgcreator/nobellist.php?sid=".care2x_h(rawurlencode((string)($sid)))."&lang=".care2x_h(rawurlencode((string)($lang)))."&station=".care2x_h(rawurlencode((string)($station)))."&c=$c"; ?>" border=0  alt="<?php echo $LDClkHere ?>">
 -->
 <table border=0>
   <tr>
     <td><img <?php echo createMascot($root_path,'mascot1_r.gif') ?>></td>
     <td><font size=3 face="verdana,arial" color="#990000"><b>
	 <?php
	 echo $LDNoOccList.' '.$LDFromWard.'<font color="#0000ff">'.care2x_h(strtoupper($station)).'</font> '.$LDWithinLast.' '.((int)($c ?? 0)-1).$LDDays.' '.$LDAvailable;
     ?></b>
	 </font>
	  </td>
   </tr>
 </table>

 <p>
<a href="nursing-station.php?<?php echo "sid=".care2x_h($sid)."&lang=".care2x_h(rawurlencode((string)($lang)))."&edit=".care2x_h(rawurlencode((string)($edit)))."&list=1&mode=fresh&station=".care2x_h(rawurlencode((string)($station))); ?>">
<?php echo $LDClkHere.' '.$LDToCreateNewList ?>...</a>
</center>
</body>
</html>
