<?php
/*
*	IMPORTANT!	All words or characters enclosed with ~ ~ must not be changed.
*/

/*
 * Nombre: lang_es_nursing.php
 * Revisado por: Daniel Hinostroza <care2x@cerebroperiferico.com> y Dr. Manuel Montemayor
 * Versión: CARE2X 2nd Generation Deployment 2.6.27
 * Fecha: 07.09.2006
 */


$LDNursing='Enfermería';
$LDStation='Planta';

$LDQuickView='Vista rápida';
$LDSearchPatient='Buscar un paciente';
$LDArchive='Archivo';
$LDStationMan='Dirección de enf.';
$LDNews='Noticias';
$LDMemo='Memo';
$LDNursingForum='Foro de enfermería';
$LDNursingStations='Estaciones de enfermería';

$LDQuickViewTxt='Vista rápida de la ocupación de hoy, de las estaciones de enfermeria.';
$LDSearchPatientTxt='Busque en las estaciones para admitir el paciente.';
$LDArchiveTxt='Buscar en los archivos de las estaciones. ';
$LDStationManTxt='Cree un pabellón, inicialice los parámetros como el número de camas, del personal etc.';
$LDNewsTxt='Lea, escriba o corrija un artículo de la sección de noticias.';
$LDMemoTxt='Lea, escriba o edite un memo';
$LDNursingForumTxt='Foro de discusión de enfermería.';
$LDNursingStationsTxt='Ocupación, fichas de los pacientes, fotografías, etc.';

$LDCloseBack2Main='Cerrar e ir nuevamente a la página de inicio';
$LDOld='Histórico';
$LDTodays='Hoy';
$LDOccupancy='Ocupación';
$LDBedNr='N� de camas';
$LDOptions='Opciones';
$LDFreeBed='Desocupado';

$LDNoOcc='La lista de ocupación de hoy todavía no está disponible!';
$LDClk2Archive='Dé clic aquí para ir al archivo.';
$LDNrUnocc='Número de camas ocupadas';
$LDEditStation='Editar datos en la estación/planta ~station~';
$LDSearchKeyword='Búsqueda de palabras clave';
$LDWasFound='hallado en ~rows~ lista de ocupación!';
$LDPlsClk='Por favor, dé clic en el apropiado.';
$LDMoreFunctions='Más funciones';
$LDSrcKeyword='Buscar palabras clave';
$LDSearchArchive='Incluir archivo en la búsqueda.';
$LDSearchPrompt='Por favor, incorpore una palabra clave de búsqueda.<br>	Por ejemplo: un nombre, apellido, ambos, etc.';
$LDSearch='Buscar';
$LDCancel='Cancelar';
$LDHow2Search='¡Ayuda!  ¿Cómo puedo hallar un paciente? ';
$LDClk2Show='Dé clic para mostrar datos';
$LDDate='Fecha';
$LDClockTime='Hora';

$LDClkDate='Dé clic en la fecha deseada.';

$monat=array('Enero',
					'Febrero',
					'Marzo',
					'Abril',
					'Mayo',
					'Junio',
					'Julio',
					'Agosto',
					'Septiembre',
					'Octubre',
					'Noviembre',
					'Diciembre'
					);
$tage=array(
					'Do',
					'Lu',
					'Ma',
					'Mie',
					'Ju',
					'Vi',
					'Sa'
					);
					
$LDDay='Día';					
$LDMonth='Mes';
$LDYear='Año';

$LDDirectSelect='Selección directa';
$LDPlusYear='Añadir un año';
$LDMinusYear='Restar un año';
$LDGo='Ir a';
$LDLastMonth='Mes anterior';
$LDNextMonth='Siguiente mes';
$LDNursingManage='Supervisor';
$LDShowStationDataTxt='&nbsp;Mostrar, editar, crear, <br> &nbsp;descripción, número de camas<br>	&nbsp;etc.';
$LDLockBedTxt='&nbsp;o desocupe una cama';
$LDAccessRightsTxt='&nbsp;Crear, ver, cambiar,<br>&nbsp;activar, borrar, etc.';
$LDShowStationData='Datos de perfil de las estaciones';
$LDLockBed='Bloquear una cama';
$LDAccessRights='Derechos de acceso';
$LDProfile='Perfil';
$LDCreate='Cree';
$LDNewStation='Nueva estación/planta';
$LDDescription='Descripción';
$LDDept='Servicio';
$LDRoom1Nr='Número de la primera habitación';
$LDRoom2Nr='Número de la última habitación';
$LDRoomPrefix='Prefijo de la habitación';
$LDNrBeds='Numero de camas en una habitación';
$LDMaxBeds='Número máximo de camas';
$LDMaxBeds='Número total de camas disponibles';
$LDBed1Prefix='Prefijo para la primera cama';
$LDBed2Prefix='Prefijo para la última cama';
$LDHeadNurse='Dirección de enfermería';
$LDHeadNurse2='Subdireccion de enfermería';
$LDNurses='Enfermeras';
$LDCreateStation='Cree la estación/planta';
$LDEnterAllFields ='Los campos marcados con <font color=#ff0000><b>*</b></font> deben ser completados.';
$LDPlsSelect='Seleccione el servicio';
$LDStationExists='La estación/planta ~station~ ¡ ya existe!  ';
$LDAlertIncomplete='Falta alguna información.  Por favor, complete la información de los campos marcados con *.';
$LDAlertRoomNr='El número de la última habitación  DEBE SER MAYOR que el número de la primera!';
$LDExistStations='Estaciones existentes. Dé clic en la que desee ver.';
$LDOtherStations='Otras estaciones';
$LDEditProfile='Editar el perfil de la sala';
$LDCreatedOn='Creado:';
$LDCreatedBy='Creado por:';

/**********do not change the ~station~ **************************/
$LDTemplateMissing='La plantilla para la estación/planta ~station~ ¡no pudo hallarse!';
$LDNoOrigData='¡Los datos originales no fueron hallados!';

$LDShowLastList='Mostrar la última lista de ocupación.';
$LDNoListYet='¡La lista de hoy todavía no se ha creado!';
$LDLastList='Lista más reciente de ocupación';
$LDNotToday='(¡¡Hoy no!!)';
$LDFromYesterday='(¡¡Lista de ayer!!)';
/**********do not change the ~nr~ **************************/
$LDListFrom='Esta lista tiene ~nr~ días de antigüedad.';
$LDCopyAnyway='De todos modos, copie esta lista para hoy.';
$LDTakeoverList='Copie esta lista para hoy.';
$LDDoNotCopy='¡No copie ésta! Cree una nueva lista.';
$LDOldList='¡Esta es una lista antigua!';
$LDQuickInformer='Informe rápido';
$LDAttention='Atención!';
$LDOccupied='Ocupado';
$LDFree='Libre';
$LDLocked='Bloqueado';
$LDDutyDoctor='<b>Médico</b><br>(trabajando)';
$LDShortMale='H';
$LDShortFemale='M';
$LDLegend='Leyenda';

$LDOpenFile='Abrir archivo';
$LDNotesEmpty='Sin aviso';
$LDNotes='Aviso';
$LDRelease='Alta';
$LDFreeOccupy='Libre/Ocupado';
$LDMale='Masculino';
$LDFemale='Femenino';
/**********do not change the ~station~ **************************/
$LDNoInit='La estación/planta ~station~ todavía no está inicializada!';
$LDIfInit='Para inicializar la estación/planta, dé clic aquí.';
$LDShowPatData='Abra el fichero de datos del paciente';
$LDReleasePatient='Dé el alta al paciente';
$LDNoticeRW='Leer o escribir un aviso';
$LDInfoUnlock='Leer o abrir información';
$LDPatListElements=array(
										'Habitación',
										'Cama',
										'Apellido, Nombre',
										'Fecha de nacimiento',
										'N.H.C.',
										'Seguro',
										'Opciones'
										);
/********** NOTE: !! do not change the \'+b+\' and \'+r+\'  !! **************************/
$LDConfirmUnlock='Realmente desean abrir la \'+b+\' cama en la habitación \'+r+\' ?';							
/********** NOTE: !! do not change the \'+t+\' \'+n+\' and \'+r+b+\'  **************************/
$LDConfirmDelete='Realmente desea suprimir \'+t+\' \'+n+\' de la habitación \'+r+b+\'?';
$LDConfirmLock='¿Realmente desea bloquear esta cama?';
$LDClk2Occupy='Dé clic para ocupar esta cama';
/*$LDInsurance=array(
								'x'=>'Pago',
								'privat'=>'Privado',
								'kasse'=>'General'
								);
*/
$LDSave='Guardar';
$LDNurse='Enfermera';
$LDYesSure='Sí, estoy seguro. Dé el alta al paciente.';
$LDFtpAttempted='Intentó conectar con el SERVIDOR FTP .<br>El SERVIDOR FTP puede que no funcione. Si este problema persiste mucho tiempo, contacte con el Departamento de informática.';
$LDFtpNoLink='No fue posible hacer la conexión por FTP';
$LDJustReleased='El paciente fue dado de alta. Dé clic en \'Cerrar\' para continuar.';
$LDReleaseType='Tipo de alta';
$LDRegularRelease='Alta normal';
$LDSelfRelease='El paciente salió del hospital por su propia voluntad';
$LDEmRelease='Fue sacado del hospital por razones de emergencia';
$LDAlertNoName='Por favor escriba su nombre.';
$LDAlertNoDate='Escriba la fecha en el formulario: formato: dd.mm.AAAA.';
$LDAlertNoTime='Escriba la hora en el formulario: formato: HH.mm.';
$LDPatDataFolder='Carpeta de datos del paciente';

$LDClose='Cerrar';
$LDHelp='Ayuda';
$LDReset='Borrar';

$LDNoLabReport='¡No hay informes disponibles del laboratorio!';
$LDFeverCurve='Curva de fiebre';
//$LDNursingReport='Informe de enfermería';
$LDNursingReport='Informe de enferm.';
$LDDocsPrescription='Instrucciones del médico';
//$LDNursingPlan='Plan de trabajo de enfermería';
$LDNursingPlan='Plan de trabajo de enferm.';
$LDRootData='Datos de origen';
$LDReports='Informes diagnosticos';
//$LDLabReports='Análisis del laboratorio';
$LDLabReports='Resultados de labor.';
$LDPhotos='Fotografías';
$LDChkUpRequests='Peticiones de chequeo';
$LDPleaseSelect='Seleccione la petición de prueba diagnóstica';
$LDSetColorRider='Dé clic para fijar o reiniciar el conductor de color';
$LDDiet='Dieta';
$LDBackDay='Ir 1 día hacia atrás. (Use el botón derecho para incorporar cualquier fecha)';
$LDFwdDay='Ir 1 día hacia adelante. (Use el botón derecho para incorporar cualquier fecha)';
$LDClk2PlanDiet='Dé clic para planear la dieta para este día';

$LDAllergy='Alergias';
$LDDiagnosisTherapy='Diagnóstico/Terapia';
$LDBpTemp='Temperatura/Tensión arterial';
$LDPtAtgEtc='PT, Atg, etc';
$LDAntiCoag='Anticoagulantes';
$LDExtraNotes='Notas';
$LDMedication='Medicación';
$LDIvPort='Intravenosos';
$LDPtAtgEtcTxt='Terapia física, anticoagulación, etc.';
$LDExtraNotesTxt='Notas, LOT, cambio de número, etc.';

$LDBp='Tensión arterial';
$LDTemp='Temperatura';

$LDClk2Enter='Dé clic para ingresar ~tagword~';
$LDClk2EnterDaily='Dé clic para ingresar ~tagword~ en este día';
$LDSpecialsExtra='Notas, diagnósticos adicionales';
$LDClk2PlanDaily='Dé clic al plan ~tagword~ para este día';
$LDInputWin='Ventana de ingreso de información';
$LDFullDayName=array(
									'Domingo',
									'Lunes',
									'Martes',
									'Miércoles',
									'Jueves',
									'Viernes',
									'Sábado',
									'Domingo',
									'Lunes',
									'Martes',
									'Miércoles',
									'Jueves',
									'Viernes',
									'Sábado',
									'Domingo'
									);
$LDCurrentEntry='Ingresos actuales';
$LDEntryPrompt='Incorpore la nueva información aquí';
$LDConfirmSetDate='Usted desea fijar \'+dayID+\' ?';
$LDStartDate='Fecha de comienzo';
$LDEndDate='Fecha de finalización';
$LDShowCurveDate='Mostrar la curva con el siguiente';
$LDDailyDiagTher='Tratamiento, informes, plan de enfermería, etc.';
$LDAntiCoagTxt='Anticoagulantes - informe diario';
$LDSFormatPrompt='Incorpore la nueva información aquí o corrija las entradas actuales:<br><font size=1 > Máximo 16 caracteres.</font>';
$LDDosage='Dosificación';
$LDColorMark='Marcar con el color';
$LDNormal='Normal';
$LDAntibiotic='Antibiótico';
$LDDialytic='Diurético';
$LDHemolytic='Hemolítico';
$LDIntravenous='Intravenoso';
$LDTodaysReport='Informes de hoy';
$LDNoMedicineYet='¡No hay medicación todavía!';
$LDEffectReport='Informe de efectividad';
$LDFrom='Para';
$LDTo='A';
$LDPage='Página';
$LDSignature='Firma';
$LDInsertSymbol='Ponga este símbolo en el comienzo.';
$LDInsertDate='Inserte la fecha de hoy';
$LDInsertTimeNow='Inserte la hora actual';
$LDSpecialNotice='Aviso especial';
$LDAddendum='Información adicional';
$LDDiagnosticReport='Informe diagnóstico';
$LDDoctor='Médico';
$LDPassword='Contraseña';
$LDCallBackPhone='Para acceder a preguntas';

$LDPicShots='Toma de fotografías';
$LDClk2Preview='Dé clic para previsualizar';
$LDPreview='Previo';
$LDShotDate='Fecha de la toma';
$LDShotNr='Número de fotografía';

$LDLastName='Apellidos';
$LDName='Nombre';
$LDBirthDate='Fecha de nacimiento';
$LDLockThisBed='Ver esta cama';
$LDClk2LockBed='Click para ver esta cama';
$LDAssignOcc='Asigne un ocupante';
$LDSearchFound='Resultados de la búsqueda <font color=red><b>~nr~</b></font> pacientes.';
$LDAssign2Bed='Asigne a este paciente como ocupante';
$LDSend='Enviar';
$LDSendLater='Enviar después';
$LDReqTest='Prueba de diagnóstico solicitada';
$LDSpeedTest='Prueba urgente.';
$LDDiagnosticTest='Pedir prueba diagnóstica';
$LDRelayResult='Comunicar el diagnóstico por TLF/BUSCA';
$LDSpeedCut='Exprese el corte.';
$LDClk4Phone='Dé clic para mostrar la info del TLF/BUSCA';
$LDHour='Horario';

$LDClkHere='Por favor dé clic aquí';

$LDNoOccList='No hay antecedentes disponibles';
$LDFromWard='lista de la planta ';
$LDWithinLast='dentro del último ';
$LDDays='días.';
$LDAvailable='disponible';

$LDQueries='Preguntas al médico';
$LDChangeWard='Cambio de estación/planta';
$LDChangeBed='Cambio de cama';
$LDPatientDied='el paciente falleció';

$LDFollowing='following';
$LDErrorDuplicateBed='Error: existe un registro duplicado en la ocupación de camas en la tabla \'nursing_station_patients\'';
$LDNoFound='La búsqueda no halló al paciente.';

$LDNoWardsYet='Todavía no existen estaciones de enfermería.';
$LDClk2CreateWard='Para crear una estación/planta, por favor dé clic aquí.';
$LDClk2CreateAnotherWard='Para crear another estación/plant, clic aquí.';
/* 2002-10-12 EL */
$LDToCreateNewList='Para crear una lista nueva';
$LD_ddpMMpyyyy='dd.mm.aaaa';
$LD_yyyyhMMhdd='aaaa-mm-dd';
$LD_MMsddsyyyy='mm/dd/aaaa';

/* 2002-10-23 EL*/
$LDQueryDoctor='Consulta al médico';
$LDDoctorInfo='Información del médico, instrucciones';
$LDDiagnosticsReport='Ha llegado un reporte de diagnósticos';
$LDInfusionTherapy='Programa/terapéutica de infusión';
$LDMonitorFluidDischarge='Supresión de la monitorización de líquidos';
$LDBloodProgram='Muestra/transfusión de sangre';
$LDVitalStatistics='Estadísticas vitales';
$LDAntibioticsProgram='Programa/terapéutica de antibióticos';
$LDAnticoagProgram='Anticoagulantes';
$LDSpecialCare='Cuidados especiales, estadísticas vitales';
$LDTestConsultRequested='Ha llegado una solicitud de prueba/consulta';
$LDNurseReport='Reporte (nuevo) de enfermería ';
$LDDaily='Diariamente';
$LDSaveChanges='Guardar los cambios';
/* 2002-12-07*/
$LDNoDiagReport='No hay reportes diagnósticos disponibles.';
/* 2003-03-23 EL */
$LDNursesList='Lista de enfermería';
$LDNursesListTxt='Lista, ver, crear y editar la lista de enfermería';
/* 2003-04-18 */
$LDInsurance='General';
$LDPrivate='Privado';
$LDSelfPay='Pago';
/* 2003-04-21 EL */
$LDRoom='Habitación';
$LDAdm_Nr='No. de admisión';
$LDStatus='Estado actual';
$LDInWard='En la estación/planta';
/* 2003-04-23 EL */
$LDWard_ID='Identif. de la estación/planta';
$LDNoSpecChars='No special characters allowed';
/* 2003-04-24 EL*/
$LDTemporaryCloseWard='Cerrar temporalmente esta estación/planta';
$LDIrreversiblyCloseWard='Cerrar irreversiblemente esta estación/planta';
$LDSureTemporaryClose='Está seguro que desea ¿cerrar temporalmente esta estación/planta?';
$LDSureIrreversibleClose='Está seguro que desea ¿cerrar irreversiblemente esta estación/planta?';
/* Do not translate the ~str~ , it will be replaced with the ward's name by the program */
$LDWardNoClose='La estación/planta ~str~ no pudo cerrarse debido a que aún hay pacientes ingresados.<br>Debe dar el alta a todos los pacientes antes de poder cerrarla.';
$LDBackToWardProfile='Para retornar a los parámetros de la planta';
$LDShowWardOccupancy='Para mostrar la lista de ocupación de la estación/planta';
$LDTemporaryClosed='Temporalmente cerrado';
$LDReopenWard='Reabrir esta estación/planta';
$LDSureReopenWard='¿Está seguro que desea reabrir esta estación/planta?';
$LDShortDescription='Descripción corta';
$LDRoomShortDescription='Descripción corta de la habitación';
$LDRoomNotCreated='Las habitaciones no han sido creadas aún';
/* 2003-05-10 EL */
$LDChangeRoom='Cambio de habitación';
/*2003-06-14 EL*/
$LDNrOfBedsRoom='El número de camas en la habitación';
$LDIsNotANumber='no es un número válido';
$LDWaitingList='Lista de espera';
$LDShowAll='Mostrar todos';
$LDShowWardOnly='Mostrar solamente la estación/planta';
$LDTransferToBed='Transferir a otra cama en esta estación/planta';
$LDTransferToWard='Transferir a otra estación/planta';
$LDShowBeds='Mostrar las camas';
$LDTransferPatient='Transferir al paciente';
$LDDRG='Grupos relacionados con el diagnóstico';
$LDFinanceType='Seguro';
#2003-08-02 EL
$LDOutToInpatient='Cambiar los datos de admisión del paciente que ya está ingresado';
$LDTransferClinic='Transferir a la clínica o departamento';
$LDClinic='Clínica';
$LDOwnPatient='Paciente propio';
$LDNonOwnPatient='No es paciente propio';
# 2003-08-04 EL
$LDShowClinicOnly='Solamente a esta clínica';
# 2003-09-16 EL
$LDAdmissionData='Datos de Admisión';
$LDShowPhoto='Mostrar Foto';
$LDOpenWardManagement='Abrir pabellón para administración';

/* Added 2026-12-13: translated from English to fill missing variables */
$LDPatListElements[0]='Habitación';
$LDPatListElements[1]='Cama';
$LDPatListElements[2]='Apellido Nombre';
$LDPatListElements[4]='Fecha de nacimiento';
$LDPatListElements[5]='N.º de paciente';
$LDPatListElements[6]='Seguro';
$LDPatListElements[7]='Opciones';
$LDFullDayName[0]='Domingo';
$LDFullDayName[1]='Lunes';
$LDFullDayName[2]='Martes';
$LDFullDayName[3]='Miércoles';
$LDFullDayName[4]='Jueves';
$LDFullDayName[5]='Viernes';
$LDFullDayName[6]='Sábado';
$LDFullDayName[7]='Domingo';
$LDFullDayName[8]='Lunes';
$LDFullDayName[9]='Martes';
$LDFullDayName[10]='Miércoles';
$LDFullDayName[11]='Jueves';
$LDFullDayName[12]='Viernes';
$LDFullDayName[13]='Sábado';
$LDFullDayName[14]='Domingo';
$LDYellowPaper='Hoja amarilla';
$LDTarget='Objetivo';
$LDConstitution='Constitución';
$LDSmall='Pequeño';
$LDBig='Grande';
$LDGood='Bueno';
$LDBad='Malo';
$LDNutritionalStatus='Estado nutricional';
$LDdecubitus='Decúbito';
$LDPsicologicalStatus='Estado psicológico';
$LDSkin='Piel';
$LDMucous='Mucosas';
$LDAnnexesSkin='Anejos de la piel';
$LDEdemas='Edemas';
$LDEdemasDescription='Descripción de edemas';
$LDTemperature='Temperatura';
$LDApiressia='Apirexia';
$LDFever='Fiebre';
$LDHypothermia='Hipotermia';
$LDGeneralConditions='Condiciones generales';

/* Yellow paper (medical history) / Target (physical examination) labels, 2026-12-23 */
$LDClinicalAbdomen='Abdomen';
$LDClinicalAbundant='Abundant';
$LDClinicalAfebrile='Afebrile';
$LDClinicalAlcohol='Alcohol';
$LDClinicalArrhythmic='Arrhythmic';
$LDClinicalArteries='Arteries';
$LDClinicalAtrophic='Atrophic';
$LDClinicalAuscultation='Auscultation';
$LDClinicalBlood='Blood';
$LDClinicalBornPremature='Born premature?';
$LDClinicalBowelHabit='Bowel habit';
$LDClinicalBrachytype='Brachytype (short build)';
$LDClinicalBreasts='Breasts';
$LDClinicalCentralPulse='Central pulse';
$LDClinicalChest='Chest';
$LDClinicalChildren='Children';
$LDClinicalCoated='Coated';
$LDClinicalCoffeeTea='Coffee / Tea';
$LDClinicalConstipated='Constipated';
$LDClinicalConstitution='Constitution';
$LDClinicalCornealReflex='Corneal reflex';
$LDClinicalCranialNerves='Cranial nerves';
$LDClinicalCurrentState='Current state';
$LDClinicalCurrentWork='Current work activity';
$LDClinicalDecubitus='Decubitus';
$LDClinicalDelayedDevelopment='Delayed development';
$LDClinicalDentition='Dentition';
$LDClinicalDescription='Description';
$LDClinicalDiagnosis='Diagnosis';
$LDClinicalDiarrhoeal='Diarrhoeal';
$LDClinicalDiastolicPressure='Diastolic pressure';
$LDClinicalDistendedJugulars='Distended jugular veins';
$LDClinicalDiuresis='Diuresis';
$LDClinicalDrugs='Drugs';
$LDClinicalDry='Dry';
$LDClinicalEars='Ears';
$LDClinicalEdemaDescription='Edema description';
$LDClinicalEdemas='Edemas';
$LDClinicalEnophthalmos='Enophthalmos';
$LDClinicalExSmoker='Ex-smoker';
$LDClinicalExamination='Examination';
$LDClinicalExophthalmos='Exophthalmos';
$LDClinicalEyeballs='Eyeballs';
$LDClinicalFair='Fair';
$LDClinicalFamilyHistory='Family history';
$LDClinicalFather='Father';
$LDClinicalFemale='Female';
$LDClinicalFever='Fever';
$LDClinicalFindings='Findings';
$LDClinicalGasContact='Contact with gas';
$LDClinicalGeneralCondition='General condition';
$LDClinicalGood='Good';
$LDClinicalHead='Head';
$LDClinicalHeart='Heart';
$LDClinicalHeavyDrinker='Heavy drinker';
$LDClinicalHeavySmoker='Heavy smoker';
$LDClinicalHepatomegaly='Hepatomegaly';
$LDClinicalHereditaryDiseases='Hereditary diseases';
$LDClinicalHistorySummary='History summary';
$LDClinicalHousing='Dwelling';
$LDClinicalHypothermia='Hypothermia';
$LDClinicalIncreased='Increased';
$LDClinicalInspection='Inspection';
$LDClinicalLabData='Laboratory data';
$LDClinicalLiver='Liver';
$LDClinicalLongitype='Longitype (tall build)';
$LDClinicalLymphNodes='Lymph nodes';
$LDClinicalMale='Male';
$LDClinicalMenstruation='Menstruation';
$LDClinicalMilitaryService='Military service';
$LDClinicalMobility='Mobility';
$LDClinicalModerateDrinker='Moderate drinker';
$LDClinicalModerateSmoker='Moderate smoker';
$LDClinicalMother='Mother';
$LDClinicalMucousMembranes='Mucous membranes';
$LDClinicalMurphyPositive='Murphy sign positive';
$LDClinicalMusculature='Musculature';
$LDClinicalMusculoskeletalSystem='Musculoskeletal system';
$LDClinicalNeck='Neck';
$LDClinicalNervousSystem='Nervous system';
$LDClinicalNo='No';
$LDClinicalNonDrinker='Non-drinker';
$LDClinicalNonSmoker='Non-smoker';
$LDClinicalNormal='Normal';
$LDClinicalNormalDelivery='Normal (eutocic) delivery';
$LDClinicalNormalNeonatalDevelopment='Normal neonatal development';
$LDClinicalNormalProtrusion='Normal protrusion';
$LDClinicalNormalThyroid='Normal thyroid';
$LDClinicalNormotype='Normotype (average build)';
$LDClinicalNose='Nose';
$LDClinicalNutritionalStatus='Nutritional status';
$LDClinicalOralCavity='Oral cavity';
$LDClinicalOther='Other';
$LDClinicalOtherToxicAgents='Other toxic agents';
$LDClinicalPalpableGallbladder='Palpable gallbladder';
$LDClinicalPalpation='Palpation';
$LDClinicalPastHistory='Past medical history';
$LDClinicalPastWork='Past work activity';
$LDClinicalPercussion='Percussion';
$LDClinicalPeripheralPulse='Peripheral pulse';
$LDClinicalPeripheralVessels='Peripheral vessels';
$LDClinicalPhysiologicalHistory='Physiological history';
$LDClinicalPoor='Poor';
$LDClinicalPosture='Posture';
$LDClinicalPregnancies='Pregnancies';
$LDClinicalPsyche='Psyche';
$LDClinicalPupils='Pupils';
$LDClinicalRecentHistory='Recent medical history';
$LDClinicalRecentWork='Recent work activity';
$LDClinicalRectalExamination='Rectal examination';
$LDClinicalReduced='Reduced';
$LDClinicalRegular='Regular';
$LDClinicalRespiratorySystem='Respiratory system';
$LDClinicalScanty='Scanty';
$LDClinicalSclerae='Sclerae';
$LDClinicalShape='Shape';
$LDClinicalSiblings='Brothers / Sisters';
$LDClinicalSkin='Skin';
$LDClinicalSkinAppendages='Skin appendages';
$LDClinicalSmall='Small';
$LDClinicalSmoking='Smoking';
$LDClinicalSocialHistory='Social and environmental history';
$LDClinicalSoft='Soft';
$LDClinicalSpleen='Spleen';
$LDClinicalSpousePartner='Spouse / Partner';
$LDClinicalSuperficialReflexes='Superficial reflexes';
$LDClinicalSymptoms='Symptoms';
$LDClinicalSystolicPressure='Systolic pressure';
$LDClinicalTeetotal='Teetotal';
$LDClinicalTemperature='Temperature';
$LDClinicalTenesmus='Tenesmus';
$LDClinicalTense='Tense';
$LDClinicalTherapy='Therapy';
$LDClinicalThirst='Thirst';
$LDClinicalTongue='Tongue';
$LDClinicalTonsils='Tonsils';
$LDClinicalToxicContact='Contact with toxic substances';
$LDClinicalTravelOutsideEurope='Travel to non-European countries?';
$LDClinicalUrine='Urine';
$LDClinicalUrogenitalSystem='Urogenital system';
$LDClinicalVeins='Veins';
$LDClinicalWellEpithelialised='Well epithelialised';
$LDClinicalWorkEnvironment='Work environment';
$LDClinicalYes='Yes';
?>
