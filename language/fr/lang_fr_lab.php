<?php
$LDLab='Laboratoires';
$LDMedLab='Laboratoire médical';
$LDPathLab='Laboratoire de pathologie';
$LDBacLab='Laboratoire bactériologique';
$LDClose='Fermer';
$LDSeeLabData='Rechercher et afficher les informations Laboratoire du Patient.';
$LDSeeData='Afficher les données';
$LDEnterLabData='Entrez les informations laboratoires du patient';
$LDNewData='Entrez de nouvelles données';
$LDEnterPrioParams='Afficher les paramètres prioritaires';
$LDPrioParams='Paramètres prioritaires';
$LDEnterNorms='Définir un nivean normal';
$LDNorms='Niveau normal';
$LDOtherOptions='Autres options';
$LDOptions='Options';
$LDMemo='Lire et composer un memo';
$LDTitleMemo='Memo';

$LDfieldname=array('Patient nr.','Family name','Name','Birthdate');
$LDSearchWordPrompt='Enter a search keyword, e.g. a family name, a name, a birthdate, etc.';
$LDEnterData='Click to enter data';
$LDClk2See='Click to see data';
$LDFoundPatient='The search found <b>~nr~</b> patients';
$LDWildCards='What are wildcards and how to use them';
$LDNewSearch='New search';

$LDCaseNr='Patient nr.';
$LDLabReport='Lab report';
$LDLastName='Family name';
$LDName='Name';
$LDBday='Birthdate';
$LDNoLabReport='No lab report available for';
$LDParameter='Parameter';
$LDNormalValue='Normal range';
$LDOClock='Hour';
$LDClk2Graph='Click to show the graphical display';
$LDClk2SelectAll='Click to select or deselect all for graphical display';
$LDGraph='Graph';
$LDBack='Go back';
$LDReportFound='The following is a lab report for patient number  ';
$LDReportFoundMany='The following are lab reports for patient number  ';
$LDIfWantEdit='If you want to edit the report, click on the arrow button.';
$LDIfWantEditMany='If you want to edit one of them, click on its arrow button.';

$LDJobIdNr='Batch nr.';
$LDExamDate='Examination date';
$LDOn='On';
$LDAt='At';
$LDClk2Edit='Click to edit this report';

$LDNewJob='I want to create a new lab report!';
$LDNew='New';
$LDEdit='Edit';
$LDCreate='Create';
$LDParamGroup='Parameter group';
$LDSelectParamGroup='Select parameter group';
$LDValue='Value';

$LDParamNoSee='The parameter I need is not displayed!';
$LDOnlyPair='I need to enter only a few values!';
$LDHow2Save='How should I save the values?';
$LDWrongValueHow='I saved a wrong value. How can I correct that?';
$LDVal2Note='I need to enter a note instead of value. How to do that?';
$LDImDone='I\'m done. What now?';
$LDAlertJobId='Enter the batch number first!';
$LDAlertTestDate='Enter the examination date first!';

/* 2002-09-01 EL */
$LDTestRequest='Test Request';
$LDFillUpSend='Fill up and send request form for ';
$LDTestRequestPathoTxt=$LDFillUpSend.'pathology/histology test';
$LDTestRequestBacterioTxt=$LDFillUpSend.'bacteriological test';
$LDTestRequestChemLabTxt=$LDFillUpSend.'chemical laboratory test';
$LDBloodBank='Blood bank';
$LDBloodRequest='Blood Request';
$LDBloodRequestTxt=$LDFillUpSend.'blood products';

$LDRequestSent['insert']='The test request was sent. ';
$LDFormSaved['insert']='The form was saved (not yet sent).';
$LDRequestSent['update']='The update test request was sent. ';
$LDFormSaved['update']='The updated test was saved (not yet sent).';
$LDWhatToDo=' What do you want to do now?';

$LDNewFormSamePatient='Create a new test request for the <b>same</b> patient';
$LDEditForm='Edit the same test request';
$LDEndTestRequest='I\'m finished.';
$LDNewFormOtherPatient='Create a test request for <b>another</b> patient';

/* 2002-09-03 EL */							  
$LDSearchPatient='Search patient';
$LDSearchFound='~nr~ patients were found.';
/* 2002-09-04 EL */		
$LDTestRequestFor='Request for ';
$LDTestType=array('chemlabor'=>'chemical laboratory test',
                                     'patho'=>'pathological test',
								 'baclabor'=>'bacteriological test',
								 'blood'     =>'blood product');
/* 2002-09-10 EL */
$LDTestReception='Pending Request';
$LDTestReceptionTxt='Receive & process requests, write results/findings/diagnoses';
/* 2002-09-15 EL */
$LDPrintForm='Print the request form';

/* 2002-09-21 EL */
$LDInitFindings='Initial findings';
$LDCurrentFindings='Current findings';
$LDFinalFindings='Final findings';

$LDFillLabOnly='For lab use only';
$LDLEN='LEN';  /* Lab entry number */
/*2003-07-11 EL*/
$LDAdministration='Administration';
$LDTestParameters='Test parameters';
$LDTestParametersTxt='Enter or edit units or measure, values,  range, limits, etc.';
$LDMsrUnit='Msr. Unit';
$LDMedian='Median';
$LDUpperBound='Upper boundary';
$LDLowerBound='Lower boundary';
$LDUpperCritical='Plus critique';
$LDLowerCritical='Moins critique';
$LDUpperToxic='Plus toxique';
$LDLowerToxic='Moins toxique';

/* Added 2026-12-13: translated from English to fill missing variables */
$LDfieldname[0]='N° patient';
$LDfieldname[1]='Nom de famille';
$LDfieldname[2]='Nom';
$LDfieldname[3]='Date de naissance';
$LDTestType["'chemlabor'"]='test de laboratoire chimique';
$LDTestType["'patho'"]='test pathologique';
$LDTestType["'baclabor'"]='test bactériologique';
$LDTestType["'radio'"]='radiologie';
$LDTestType["'blood'"]='produit sanguin';
$LDShowParam='Afficher/Masquer le paramètre';
$LDHide='Masquer';
$LDDelete='Supprimer';
$LDShow='Afficher';
$LDMale='Hommes';
$LDFemales='Femmes';
$LD01Moth='0-1 mois';
$LD112Month='1-12 mois';
$LD114Years='1-14 ans';
$LDID='ID du paramètre';
$LDMethod='Méthode';
$LDGroup='Groupe';
$LDTestGroups='Groupe d\'analyses';
$LDTestGroupsTxt='Créer / Modifier un groupe d\'analyses';
$LDHiddenParams='Les paramètres en vert sont masqués';
$LDDeletedParams='Les paramètres en rouge sont supprimés';
$LDHiddenGroups='Les groupes en vert sont masqués';
$LDDeletedGroups='Les groupes en rouge sont supprimés';
$LDUrgent='Urgent';
$LDCheckParamFirst='Veuillez d\'abord cocher le paramètre que vous souhaitez afficher';
$LDOpenReport='Imprimer le rapport';
$LDWard='Service';
$LDDepartment='Département';
$LDRoom='Chambre';
$LDBed='Lit';
$LDNotes='Notes';
$LDDoctor='Médecin';
$LDTechnician='Technicien';
?>
