<?PHP

//Variablen allgemein
$LDja="    Da    ";
$LDnein="  Nu  ";

//Variablen fuer sub_modul_neu.php
$LDNeuesModulanlegen = 'Creează';
$LD_sub_NeuesModulAnlegenTxt= "creează un modul nou cu valorile dvs. implicite";
$LD_Hinweise="referințe";
$LD_HinweiseTxt="referințe pentru furnizarea unei autentificări în noul modul";


//Variablen fuer edv_modul_neu.php
$modul_titel="Titlul noului modul:";
$menue_eintrag_ja="Ar trebui creată o intrare în meniul standard (valoare standard).";
$menue_eintrag_nein="Nu, mulțumesc, nicio intrare. Un submeniu al altui modul va fi creat manual.";
$modulanlegen="creează modulul";
$LD_menufolge_txt1="Vă rugăm să alegeți poziția unde doriți să inserați intrarea pentru noul modul.";
$LD_menufolge_txt2="dacă nu se fac modificări, standard va fi sfârșitul meniului.";
$LD_automatic="automat";
$LD_stelle="poziție";
$LD_weiter="pagina următoare...";
$LD_mit_untermenu="Bifați acest câmp dacă intenționați să creați mai mult de un submeniu; un fișier cu un submeniu pentru extindere ușoară va fi generat automat.";


//Variablen fuer edv_modul_neu_2.php
$blank_eingabe="Ați introdus mai mult de un cuvânt sau caractere spațiu. Acest lucru nu este permis. Se recomandă păstrarea versiunii simplificate. Faceți clic pe \"Nu\" pentru a modifica introducerea.";
$fehleingabe="Numele goale de modul nu sunt permise.";
$kontrollmeldung_1="Noul nume al modulului ar fi:";
$kontrollmeldung_2="numit";
$kontrollmeldung_3="Creați un modul cu titlul afișat mai sus?";

//Variablen fuer edv_modul_neu_3.php
$weiter_info="Vă rugăm să faceți clic pe \"continuă\" pentru a crea fișierul principal. Sunt necesare mai multe informații.";
$wichtige_info="Faceți clic aici pentru sfaturi importante privind ajustarea fișierelor \"Modulname\"-main-pass.php și test_person_search.php";

//Variablen fuer check_patientwahl.php
$LD_headline_frage="Vă rugăm să alegeți. Dacă nu se modifică nimic, va fi generat un modul bazat pe pacient.";
$haken_info="Modulul este bazat pe pacient. La pornirea lui, aveți posibilitatea să alegeți un număr de pacient.";

//Variablen fuer radio_tabwahl.php
$LD_wahl1="editează un tabel existent folosind dbForm (tastați numele în câmpul de mai jos)";
$LD_wahl2="Trimite CREATE TABLE STATEMENT (o interogare implicită este dată într-un câmp de editare)";
//$LD_wahl3=" Încarcă un fișier DB-designer în MySQL (funcție de import)";
$LD_wahl3="Nicio altă modificare ACUM, creează un fișier gol.";
$setback_fields="Resetează câmpurile";

//Variablen fuer radio_tabwahl.php  U N D  radio1_memofeld.php
$nenne_tabelle="specificați numele tabelului";
$nenne_tabelle2="<strong>(același ca în câmpul memo!)</strong>";
$nenne_suchfeld="specificați câmpul de căutare (în mod normal \"id\")";
$nenne_tab_bezeichner="specificați un nume text pentru titlul tabelului";
$nenne_anzeigefeld="specificați câmpul afișat în lista de căutare (de ex. nume/prenume)";
$nenne_server="specificați serverul bazei de date";
$fertig="creează tabelul și finalizează modulul $ModulNeuBez.";

//Variablen fuer radio1_memofeld.php
$infoline="Modificați tabelul exemplu cum doriți.</br>";

//Variablen fuer editsql.php
$sql_meldung="Următorul șir SQL a fost executat în baza dvs. de date.";

//Variablen aus inc_datei_array.de
$err_ida_var_fehlt="Variabilele root_path sau MoulNeuBez sunt goale. Calea țintei nu a putut fi obținută.";
$err_keinpfad="Întrerupere. Calea nu există. Aceasta este o eroare din fișierul inc_datei_array.php.";
$err_mainpass_copy="Copierea fișierului main-pass a eșuat!";
$err_kopieren="Eroare la copierea ";
$err_fehlgeschlagen=" .<br/>";

//Variablen aus Schlusssatz.php
$ld_gratulation="Felicitări, modulul <strong> $ModulNeuBez</strong>este finalizat.";


?>
