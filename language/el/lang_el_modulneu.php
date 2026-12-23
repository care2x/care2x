<?PHP

//Variablen allgemein
$LDja="    Ναι    ";
$LDnein="  Όχι  ";

//Variablen fuer sub_modul_neu.php
$LDNeuesModulanlegen = 'Δημιουργία';
$LD_sub_NeuesModulAnlegenTxt= "δημιουργεί μια νέα ενότητα με τις δικές σας προεπιλογές";
$LD_Hinweise="αναφορές";
$LD_HinweiseTxt="αναφορές για την παροχή σύνδεσης εντός της νέας ενότητας";


//Variablen fuer edv_modul_neu.php
$modul_titel="Τίτλος της νέας ενότητας:";
$menue_eintrag_ja="Να γίνει καταχώριση στο τυπικό μενού (τυπική τιμή).";
$menue_eintrag_nein="Όχι ευχαριστώ, καμία καταχώριση. Ένα υπομενού άλλης ενότητας θα δημιουργηθεί χειροκίνητα.";
$modulanlegen="δημιουργία ενότητας";
$LD_menufolge_txt1="Επιλέξτε τη θέση όπου θέλετε να εισαγάγετε την καταχώριση για τη νέα ενότητα.";
$LD_menufolge_txt2="εάν δεν δοθούν αλλαγές, η τυπική θέση θα είναι το τέλος του μενού.";
$LD_automatic="αυτόματο";
$LD_stelle="θέση";
$LD_weiter="επόμενη σελίδα...";
$LD_mit_untermenu="Επιλέξτε αυτό το πεδίο εάν σκοπεύετε να δημιουργήσετε περισσότερα από ένα υπομενού, ένα αρχείο με υπομενού για εύκολη επέκταση θα δημιουργηθεί αυτόματα.";


//Variablen fuer edv_modul_neu_2.php
$blank_eingabe="Έχετε εισαγάγει περισσότερες από μία λέξεις ή χαρακτήρες κενού. Αυτό δεν επιτρέπεται. Συνιστάται να διατηρήσετε την απλοποιημένη έκδοση. Κάντε κλικ στο \"Όχι\" για να αλλάξετε την καταχώρισή σας.";
$fehleingabe="Τα κενά ονόματα ενότητας δεν επιτρέπονται.";
$kontrollmeldung_1="Το νέο όνομα της ενότητας θα είναι:";
$kontrollmeldung_2="ονομάζεται";
$kontrollmeldung_3="Δημιουργία ενότητας με τον τίτλο που εμφανίζεται παραπάνω;";

//Variablen fuer edv_modul_neu_3.php
$weiter_info="Κάντε κλικ στο \"συνέχεια\" για τη δημιουργία του κύριου αρχείου. Απαιτούνται περισσότερες πληροφορίες.";
$wichtige_info="Κάντε κλικ εδώ για σημαντικές συμβουλές σχετικά με την προσαρμογή των αρχείων \"Modulname\"-main-pass.php και test_person_search.php";

//Variablen fuer check_patientwahl.php
$LD_headline_frage="Επιλέξτε. Εάν δεν αλλάξει τίποτα, θα δημιουργηθεί μια ενότητα βασισμένη σε ασθενή.";
$haken_info="Η ενότητα είναι βασισμένη σε ασθενή. Κατά την εκκίνησή της, έχετε τη δυνατότητα να επιλέξετε έναν αριθμό ασθενή.";

//Variablen fuer radio_tabwahl.php
$LD_wahl1="επεξεργασία υπάρχοντος πίνακα με χρήση dbForm (πληκτρολογήστε το όνομα στο πεδίο παρακάτω)";
$LD_wahl2="Αποστολή CREATE TABLE STATEMENT (ένα τυπικό ερώτημα δίνεται σε πεδίο επεξεργασίας)";
//$LD_wahl3=" Load a DB-designer-file into MySQL (import function)";
$LD_wahl3="Καμία άλλη αλλαγή ΤΩΡΑ, δημιουργία κενού αρχείου.";
$setback_fields="Επαναφορά πεδίων";

//Variablen fuer radio_tabwahl.php  U N D  radio1_memofeld.php
$nenne_tabelle="καθορίστε το όνομα του πίνακα";
$nenne_tabelle2="<strong>(το ίδιο όπως στο πεδίο υπομνήματος!)</strong>";
$nenne_suchfeld="καθορίστε το πεδίο αναζήτησης (κανονικά \"id\")";
$nenne_tab_bezeichner="καθορίστε ένα όνομα συμβολοσειράς για την επικεφαλίδα του πίνακα";
$nenne_anzeigefeld="καθορίστε το πεδίο που εμφανίζεται στη λίστα αναζήτησης (π.χ. επώνυμο/όνομα)";
$nenne_server="καθορίστε τον διακομιστή βάσης δεδομένων";
$fertig="δημιουργία πίνακα και ολοκλήρωση ενότητας $ModulNeuBez.";

//Variablen fuer radio1_memofeld.php
$infoline="Αλλάξτε τον παράδειγμα πίνακα όπως επιθυμείτε.</br>";

//Variablen fuer editsql.php
$sql_meldung="Η ακόλουθη συμβολοσειρά SQL εκτελέστηκε στη βάση δεδομένων σας.";

//Variablen aus inc_datei_array.de
$err_ida_var_fehlt="Οι μεταβλητές root_path ή MoulNeuBez είναι κενές. Η διαδρομή προορισμού δεν μπόρεσε να αποκτηθεί.";
$err_keinpfad="Διακοπή. Η διαδρομή δεν υπάρχει. Αυτό είναι σφάλμα από το αρχείο inc_datei_array.php.";
$err_mainpass_copy="Η αντιγραφή του αρχείου main-pass απέτυχε!";
$err_kopieren="Παρουσιάστηκε σφάλμα κατά την αντιγραφή ";
$err_fehlgeschlagen=" .<br/>";

//Variablen aus Schlusssatz.php
$ld_gratulation="Συγχαρητήρια, η ενότητα <strong> $ModulNeuBez</strong>ολοκληρώθηκε.";


?>
