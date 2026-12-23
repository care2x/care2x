<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
require_once($root_path.'include/core/inc_img_fx.php');
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
<meta http-equiv="Content-Type" content="text/html; charset=utf8">
 <TITLE>Προειδοποίηση μη έγκυρης πρόσβασης</TITLE>
</HEAD>

<BODY bgcolor="#ffffff">

<table width=100% border=1>
<tr>
<td bgcolor="navy">
<FONT  COLOR="white"  SIZE=+3  FACE="Arial"><STRONG>&nbsp;Μη εξουσιοδοτημένη πρόσβαση σε σελίδα</STRONG></FONT>
</td>
</tr>
<tr>
<td ><p><br>


<center>
<FONT    SIZE=3 color=red  FACE="Arial">
<b>Δεν έχετε δικαιώματα πρόσβασης για να ανοίξετε αυτό το έγγραφο!</b></font><p>
<FORM >
<INPUT type="button"  value=" OK "  onClick="<?php if ($mode=="close") print 'window.close()'; else print 'history.back()'; ?>"></FORM>
<p>
</font>
</center>
<p>
<ul>
<font size=3 face="verdana,arial">
Πιθανές αιτίες αυτού του προβλήματος:
</FONT><p>
<font size=2 face="verdana,arial">
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Ίσως χρησιμοποιήσατε τη συνήθη λειτουργία «Πίσω» ή «Εμπρός» του προγράμματος περιήγησής σας. Αποφύγετε τη χρήση αυτών των κουμπιών.<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Ίσως απορρίψατε ένα cookie. Το πρόγραμμα εξαρτάται από τα cookies για να λειτουργεί σωστά. Παρακαλούμε αποδεχτείτε τα
cookies.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Το πρόγραμμα περιήγησής σας ίσως δεν δέχεται cookies. Παρακαλούμε ρυθμίστε το πρόγραμμα περιήγησής σας ώστε να δέχεται cookies αυτόματα.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Το πρόγραμμα περιήγησής σας ίσως δεν μπορεί να εκτελέσει javascript ή η javascript ίσως είναι απενεργοποιημένη. Παρακαλούμε ενεργοποιήστε τη javascript στο πρόγραμμα περιήγησής σας.
<br>
<img <?php echo createComIcon('../../','achtung.gif') ?>>
Σε σπάνιες περιπτώσεις ίσως υπήρξε σφάλμα στη μεταφορά δεδομένων. Για να διορθώσετε την κατάσταση, απλώς κάντε κλικ στο
κουμπί «επαναφόρτωση» του προγράμματος περιήγησής σας.
<p>
</FONT>
<p>
</ul>
</td>
</tr>
</table>
<p>



</FONT>


</BODY>
</HTML>
