<?php
$LDOr='OP';
$LDLOGBOOK='LOGBUCH';
$LDOrDocument='OP Dokumentation';
$LDOrDocumentTxt='Dokumentation der OP Leistung';
$LDDOC='Dienst';
$LDORNOC='Dienst';
$LDScheduler='Planer';
$LDDutyPlan='Dienstplan';
$LDQuickView='Schnellsicht';
$LDQviewTxtDocs='Übersicht über die gegenwärtige diensthabenden Ärzte';
$LDOrLogBook='OP Pflege Logbuch';
$LDOrLogBookTxt='Dokumentation der Pflegeleistung in OP, Archiv';
$LDOrProgram='OP Programm';
$LDOrProgramTxt='OP Programm ansehen, erstellen, verarbeiten, u.s.w.';
$LDQviewTxtNurse='Übersicht über die gegenwärtig diensthabenden OP Pfleger';
$LDDutyPlanTxt='Dienstplan erstellen, ansehen, verarbeiten, usw.';
$LDOnCallDuty='Bereitschaftsdienst';
$LDOnCallDutyTxt='Zeiterfassung der Arbeitsleistung in Bereitschaft';
$LDAnaLogBook='Anästhesie Logbuch';
$LDAnaLogBookTxt='Dokumentation der Leistung in Anästhese, Archiv';
$LDQviewTxtAna='Übersicht über die diensthabenden Anästhesie-Pfleger';
$LDNewDocu='Neue Eingabe';
$LDSearch='Suchen';
$LDArchive='Archiv';
$LDSee='Sehen';
$LDUpdate='Aktualisieren';
$LDCreate='Erstellen';
$LDCreatePersonList='Personalliste erstellen bzw. Ändern';
$LDDoctor='Arzt';
$LDNursing='Pflege';
$LDAna='Narkose';

$LDClose='Schließen';
$LDSave='Speichern';
$LDCancel='Abbrechen';
$LDReset='Zurücksetzen';
$LDContinue='Weiter...';

$LDHideCat='Die Katze verstecken';
$LDPatientsFound='Es wurde mehrere Patienten gefunden!';
$LDPlsClk1='Bitte klicken Sie den richtigen an.';
$LDShowCat='Ich will die Katze noch mal sehen!';
$LDResearchArchive='In Archiv recherchieren';
$LDSearchDocu='Dokument suchen';

$LDMinor='kleine';
$LDMiddle='mittlere';
$LDMajor='große';
$LDOperation='Eingriff';

$LDLastName='Name';
$LDName='Vorname';
$LDBday='Geburtsdatum';
$LDPatientNr='Fallnummer';
$LDMatchCode='Matchcode Name';
$LDOpDate='OP Datum';
$LDOperator='Operateur';
$LDStationary='Stationär';
$LDAmbulant='Ambulant';
$LDInsurance='Kasse';
$LDPrivate='Privat';
$LDSelfPay='X';

$LDDiagnosis='Diagnose/ICD-10';
$LDLocalization='Lokalisation';
$LDTherapy='Therapie';
$LDSpecials='Besonderheiten';
$LDClassification='Klassifikation';

$LDOpStart='OP Beginn';
$LDOpEnd='OP Ende';
$LDScrubNurse='OP Schwester/Pfleger';
$LDOpRoom='OP Saal';
$LDResetAll='Alle Eingaben verwerfen/löschen.';
$LDUpdateData='Aktualisieren bzw. Ändern';
$LDStartNewDocu='Neues OP Dokument anlegen';
$LDSearchKeyword='Suchbegriff: z.B. Name oder Vorname';

$LDSrcListElements=array(
'',
'Name',
'Vorname',
'Geburstdatum',
'Nummer',
'OP Datum',
'OP Abteilung',
'OP Nummer'
);

$LDClk2Show='Klick zum zeigen';
$LDSrcCondition='Suchbegriff bzw. -bedingung';
$LDNewArchiveSearch='Neue Suche im Archiv';
$tage=array(
				'Sonntag',
				'Montag',
				'Dienstag',
				'Mittwoch',
				'Donnerstag',
				'Freitag',
				'Samstag');
$monat=array('',
				'Januar',
				'Februar',
				'März',
				'April',
				'Mai',
				'Juni',
				'Juli',
				'August',
				'September',
				'Oktober',
				'November',
				'Dezember');
$LDPrevDay='Vortag';
$LDNextDay='Folgender Tag';
$LDChange='Wechseln';
$LDOpMainElements=array(
										'nr_date'=>'OP/Datum',
										'patient'=>'Patient',
										'diagnosis'=>'Diagnose',
										'operator'=>'Operateur Assistent',
										'ana'=>'Narkose &nbsp;Anästhesie',
										'cutclose'=>'Schnitt Nahtzeit',
										'therapy'=>'Therapie',
										'result'=>'Ausgang',
										'inout'=>'Ein/Aus:'
										);
$LDOpCut='Schnitt';
$LDOpClose='Naht';
$LDOpIn='Ein';
$LDOpOut='Aus';
$LDOpInFull='Einschleusen';
$LDOpOutFull='Ausschleusen';
$LDEditPatientData='Logbuchdaten von ~tagword~ aktualisieren bzw. ändern';
$LDOpenPatientFolder='Patientenmappe von ~tagword~ öffnen';

$tbuf=array('O','A','I','S');
$cbuf=array('Operateur','Assistent','Instrumentierer','Springer');

$LDOpPersonElements=array(
											'operator'=>'Operateur',
											'assist'=>'Assistent',
											'scrub'=>'Instrumentierer',
											'rotating'=>'Springer',
											'ana'=>'Narkosearzt'
											);

$LDPatientNotFound='Der Patient wurde nicht gefunden!';
$LDPlsEnoughData='Bitte geben Sie ausreichende Informationen ein.';
$LDOpNr='OP Nummer';
$LDDate='Datum';
$LDClk2DropMenu='Klick um Menü zu sehen';
$LDSaveLatest='Aktuellen Eintrag speichern';
$LDHelp='Hilfe öffnen';

$LDSearchPatient='Patient suchen';
$LDUsedMaterial='Verbrauchte OP-Materialien';
$LDContainer='Benutzte Siebe/Container';
$LDDRG='DRG';
$LDShowLogbook='Logbuch einblenden';
/**
*  ITN = Intratrachele Narkose
*  LA = Lokale anesthesie
*  DS = Dämmerschlaf = Analgosedierung
*  AS = Analgosidierung
*/
$LDAnaTypes=array(
					'ITN'=>'ITN',
					'ITN-Jet'=>'ITN-Jet',
					'ITN-Mask'=>'ITN-Maske',
					'LA'=>'LA',
					'DS'=>'DS',
					'AS'=>'AS',
					'Plexus'=>'Plexus',
					'Standby'=>'Standy'
					);

$LDAnaDoc='Narkosearzt';
$LDAnaPrefix='N';  // N = Narkose
$LDEnterPerson='Einen neuen ~tagword~ eingeben';
$LDExtraInfo='Weitere Angaben';
$LDFrom='ab';
$LDTo='bis';
$LDFunction='Funktion';
$LDCurrentEntries='Aktuelle Angaben';
$LDDeleteEntry='Eintrag löschen';
$LDSearchNewPerson='Einen neuen ~tagword~ suchen';
$LDSorryNotFound='Ich habe leider keine Information gefunden. <br>Bitte versuchen sie ein anderes Stichwort.';
$LDSearchPerson='~tagword~ suchen';
$LDJobId='Berufsbezeichnung';
$LDSearchResult='Suchergebnisse';
$LDUseData='Diese Person als ~tagword~ eintragen';
$LDJobIdTag=array(
						'nurse'=>'Krankenschwester/Pfleger',
						'doctor'=>'Arzt'
						);
$LDQuickSelectList='Schnellauswahlliste';
$LDTimes='Zeiten';
$LDPlasterCast='Gipsen';
$LDReposition='Reposition';
$LDWaitTime='Wartezeit';
$LDStart='Anfang';
$LDEnd='Ende';
$LDPatNoExist='Patient ist noch nicht im Log Buch eingetragen. Bitte schließen Sie dieses Fenster
										und öffnen Sie das Logbuch nochmals. Falls dieses weiterhin besteht, benachrichtigen
										Sie bitte die EDV-Abteilung.';
$opts=array('-',
					'Patient nicht rechzeitig im OP',
       				'Anästhesie nicht rechtzeitig im OP',
       				'OP Pflege nicht rechtzeitig im OP', 
					'Reinigung nicht rechtzeitig fertig',
       				'Besonderer Grund');
$LDReason='Grund';
$LDMaterialElements=array(
									'Order nr.',
    								'Art.name',
    								'&nbsp;',
    								'Generic',
    								'Zul.Nr.',
    								'Anzahl',
    								'&nbsp;'
									);
		
$LDSearchElements=array(
									'&nbsp;',
									'Art.nr.',
    								'Art.name',
    								'Beschreibung;',
 									'&nbsp;',
   									'Generic',
    								'Zul.Nr.'
									);
$LDContainerElements=array(
									'Siebnummer',
    								'Name/Beschreibung',
									'&nbsp;',
    								'Handelsnummer',
    								'Bestellnummer',
    								'Anzahl',
    								'&nbsp;'
									);								
$LDArticleNr='Artikelnummer';		
$LDContainerNr='Sieb/Container Nr.';							
$LDArticleNotFound='Artikel nicht gefunden!';
$LDNoArticleTxt='Der Artikel ist entweder nicht in der Datenbank vorhanden <br>oder Sie haben eine  falsche Artikelnummer eingetippt.';
$LDClk2ManualEntry='<b>Klicken Sie hier </b>, um den Artikel manuell einzugeben.';
$LDPlsClkArticle='Bitte klicken Sie den richtigen Artikel an!';
$LDSelectArticle='Diesen Artikel eingeben';
$LDDbInfo='Info aus der Datenbank';
$LDRemoveArticle='Artikel aus der Liste entfernen';
$LDArticleNoList='Artikel nicht in der datenbank verzeichnet';
$LDPromptSearch='Bitte geben Sie das Stichwort zum Suchen ein. <br>
							z.B. die Aufnahmenummer, den Namen, den Vornamen oder das Geburtsdatum. 
							(Beachten Sie auch die <a href=\'ucons.php\'>Tips</a>.)';
$LDKeyword='Stichwort';
$LDOtherFunctions='Weitere Funktionen';
$LDInfoNotFound='Die gesuchte Information wurde nicht gefunden!';
$LDButFf='Aber, folgende';
$LDSimilar='Eintrag entspricht';
$LDSimilarMany='Einträge entsprechen';
$LDNeededInfo='dem gesuchten am nächsten';
$LDPatLogbook='Patient ist im OP Logbuch wie folgt eingetragen.';
$LDPatLogbookMany='Patient ist in OP Logbüchern wie folgt eingetragen';
$LDDepartment='Abteilung';
$LDRoom='Saal';
$LDLastEntry='Folgendes ist der letzte Eintrag im OP Logbuch';
$LDLastEntryMany='Folgende sind die letzte Eintrüge im OP Logbuch';
$LDFrom='von';
$LDFromMany='von vor';
$LDYesterday='Gestern';
$LDVorYesterday='Vorgestern';
$LDDays='Tagen';
$LDChangeDept='OP Abteilung bzw. Saal wechseln';

$LDTabElements=array('OP Abteilung',
								 'Anwesenheitsdienst',
								 'Funk/Telefon',
								 'Rufdienst',
								 'Funk/Telefon',
								 'Dienstplan'
								 );
$LDStandbyPerson='Anwesenheit';
$LDOnCallPerson='Rufdienst';
$LDMonth='Monat';
$LDYear='Jahr';
$LDDutyElements = array('Datum','&nbsp;','Name, Vorname','Von','Bis','OP Saal','Diagnose & Therapie');
$LDPrint='Drucken';
$LDAlertNoPrinter='In Ihrem Browser müssen Sie den Ausdruck leider manuell starten. Gehen Sie dazu bitte mit der Maus auf das Dokument, drücken Sie die rechte Maustaste und wählen wäheln Drucken!';
$LDAlertNotSavedYet='Die Daten sind noch nicht gespeichert! Wollen Sie sie speichern?';
$LDPhone='Telefon';
$LDBeeper='Funk';
$LDOn='am';
$LDNoPersonList='Die Personalliste ist noch nicht vorhanden. Bitte erstellen Sie zuerst die Liste.';
$LDNoEntryFound='Keinen Eintrag im Plan gefunden!';
$LDShowPrevLog='Den nächsten Logbuch Eintrag zeigen';
$LDShowNextLog='Den vorigen Logbuch Eintrag zeigen';
$LDShowGuideCal='Den Leitkalender zeigen';

$LDShow='Zeigen';
$LDPerformance='Leistungen';
/* 2002-10-13 EL */
$LDPlsSelectPatientFirst='Bitte suchen Sie zuerst den Patient.';
$LD_ddpMMpyyyy='TT.MM.YYYY';
$LD_yyyyhMMhdd='YYYY-MM-TT';
$LD_MMsddsyyyy='MM/TT/YYYY';
/* 2002-10-15 EL */
$LDStandbyInit='A';
$LDOncallInit='R';
$LDDutyPlan='Dienstplan';
/* 2003-03-18 EL */
$LDSearchInAllDepts='Suchen in allen Abteilungen';
$LDAddNurseToList='Pflegepersonal in die Liste eintragen';
$LDNursesList='Pflegepersonal-Liste';
/* 2003-03-19 EL */
$LDPlsSelectDept='Bitte wählen Sie die  Abteilung aus.';
$LDSelectORoomNr='...und den OP Saal.';
$LDAlertNoDeptSelected='Bitte wählen Sie eine Abteilung aus!';
$LDAlertNoORSelected='Bitte wählen Sie einen OP Saal aus!';
/* Added 2026-12-13: translated from English to fill missing variables */
$LDSrcListElements[0]='';
$LDSrcListElements[1]='Name';
$LDSrcListElements[2]='Vorname';
$LDSrcListElements[3]='Geburstdatum';
$LDSrcListElements[4]='Nummer';
$LDSrcListElements[5]='OP Datum';
$LDSrcListElements[6]='OP Abteilung';
$LDSrcListElements[7]='OP Nummer';
$LDOpMainElements['nr_date']='OP/Datum';
$LDOpMainElements['patient']='Patient';
$LDOpMainElements['diagnosis']='Diagnose';
$LDOpMainElements['operator']='Operateur Assistent';
$LDOpMainElements['ana']='Narkose &nbsp;Anästhesie';
$LDOpMainElements['cutclose']='Schnitt Nahtzeit';
$LDOpMainElements['therapy']='Therapie';
$LDOpMainElements['result']='Ausgang';
$LDOpMainElements['inout']='Ein/Aus:';
$LDOpPersonElements['operator']='Operateur';
$LDOpPersonElements['assist']='Assistent';
$LDOpPersonElements['scrub']='Instrumentierer';
$LDOpPersonElements['rotating']='Springer';
$LDOpPersonElements['ana']='Narkosearzt';
$LDAnaTypes['ITN']='ITN';
$LDAnaTypes['ITN-Jet']='ITN-Jet';
$LDAnaTypes['ITN-Mask']='ITN-Maske';
$LDAnaTypes['LA']='LA';
$LDAnaTypes['DS']='DS';
$LDAnaTypes['AS']='AS';
$LDAnaTypes['Plexus']='Plexus';
$LDAnaTypes['Standby']='Standy';
$LDJobIdTag['nurse']='Krankenschwester/Pfleger';
$LDJobIdTag['doctor']='Arzt';
$LDMaterialElements[0]='Order nr.';
$LDMaterialElements[1]='Art.name';
$LDMaterialElements[2]='&nbsp;';
$LDMaterialElements[3]='Generic';
$LDMaterialElements[4]='Zul.Nr.';
$LDMaterialElements[5]='Anzahl';
$LDMaterialElements[6]='&nbsp;';
$LDSearchElements[0]='&nbsp;';
$LDSearchElements[1]='Art.nr.';
$LDSearchElements[2]='Art.name';
$LDSearchElements[3]='Beschreibung;';
$LDSearchElements[4]='&nbsp;';
$LDSearchElements[5]='Generic';
$LDSearchElements[6]='Zul.Nr.';
$LDContainerElements[0]='Siebnummer';
$LDContainerElements[1]='Name/Beschreibung';
$LDContainerElements[2]='&nbsp;';
$LDContainerElements[3]='Handelsnummer';
$LDContainerElements[4]='Bestellnummer';
$LDContainerElements[5]='Anzahl';
$LDContainerElements[6]='&nbsp;';
$LDTabElements[0]='OP Abteilung';
$LDTabElements[1]='Anwesenheitsdienst';
$LDTabElements[2]='Funk/Telefon';
$LDTabElements[3]='Rufdienst';
$LDTabElements[4]='Funk/Telefon';
$LDTabElements[5]='Dienstplan';
$LDShowActualPlan='Aktuellen Dienstplan zeigen';
$LDORoom='OP';
?>