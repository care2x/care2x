<?php
/**
* @package care_api
*/

/**
*  GUI person registration data show methods.
* Dependencies:
* assumes the following files are in the given path
*
*  Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance
* @author Elpidio Latorilla
* @version beta 2.0.1
* @copyright 2002,2003,2004,2005,2005 Elpidio Latorilla
* @package care_api
*/

$thisfile = basename($_SERVER['PHP_SELF']);

class GuiPersonShow {
	# Language files to be loaded
	var $langfiles=array('prompt.php','person.php','aufnahme.php');

	# Filename of script to run in fallback state (when something goes wrong)
	var $fallbackfile = '';

	# Default path for fotos. Make sure that this directory exists!
	var $default_photo_path='uploads/photos/registration';
	var $photo_filename='nopic';

	# Filename of file running this gui
	var $thisfile = '';

	# The PID
	var $pid=0;

	# The text holder in front of output block
	var $pretext='';

	# The text holder after the output block
	var $posttext='';

	# Current encounter number
	var $current_encounter=0;

	# Person data in array
	var $data = array();

	# Person data object
	var $data_obj;

	# Person object
	var $person_obj;

	# Flag if data is loaded
	var $is_loaded;

	# Flag if the data is to be returned only as string
	var $bReturnOnly = FALSE;
	var $bPhotoAbove = FALSE;

	# Internal smarty object
	var $smarty;

	/**
	* Constructor
	*/
	function __construct($pid=0, $filename='', $fallbackfile=''){
		global $thisfile, $root_path;
		if(empty($filename)) $this->thisfile = $thisfile;
			else $this->thisfile = $filename;
		if(!empty($fallbackfile)) $this->fallbackfile = $fallbackfile;
//		if(!empty($this->default_photo_path)) $this->default_photo_path = $root_path.$this->default_photo_path;

		include_once($root_path.'include/care_api_classes/class_person.php');
		$this->person_obj= new Person($pid);

		if($pid){
			$this->pid =$pid;
			return $this->_load();
		}
	}
	/**
	* Sets the file name of the script to run when something goes wrong
	*/
	function setFallbackFile($target){
		$this->fallbackfile = $target;
	}
	/**
	* Sets the PID value
	*/
	function setPID($nr){
		$this->pid = $nr;
		$this->person_obj->setPID($nr);
		return $this->_load();
	}
	/**
	* Returns the death data
	*/
	function DeathDate(){
		if (isset($this->data['death_date'])) {
			if($this->data['death_date']) {
				return $this->data['death_date'];
			} else {
				return $this->person_obj->DeathDate();
			}
		} else {
			return FALSE;
		}
	}
	/**
	*  Gets the encounter number if person is currently admitted
	*/
	function CurrentEncounter(){
		global $root_path;
		if($this->current_encounter){
			return $this->current_encounter;
		}else{
			return $this->current_encounter=$this->person_obj->CurrentEncounter($this->pid);
		}
	}
	/**
	* (pre)Loads the person registration data.
	*
	* Can be checked if data is loaded with the $this->is_loaded variable
	* @access private
	*/
	function _load(){
		if($this->data_obj= $this->person_obj->getAllInfoObject()){
				$this->data=$this->data_obj->FetchRow();
			return $this->is_loaded = TRUE;
		}else{
			return $this->is_loaded = FALSE;
		}
	}
	/**
	* Function to generate demographic data dynamically depending on the global config
	*/
	function createTR($ld_text, $input_val, $colspan = 1, $vidata = FALSE){

		ob_start();			if($vidata) $input_val="<div class=\"vi_data\">$input_val</div>";
			$sBuffer=$ld_text;
			$this->smarty->assign('must',$vidata);
			$this->smarty->assign('sItem',$sBuffer);
			$this->smarty->assign('sColSpan1',"colspan=1");
			$this->smarty->assign('sColSpan2',"colspan=$colspan");
			$this->smarty->assign('sInput',$input_val);
			$this->smarty->display('registration_admission/reg_row.tpl');
			$sBuffer = ob_get_contents();
		ob_end_clean();

		//$this->toggle=!$this->toggle;

		return $sBuffer;
/*
		echo '<tr>
				<td bgColor="#eeeeee" ><FONT SIZE=-1  FACE="Arial,verdana,sans serif">'.$ld_text.':
				</td>
				<td colspan='.$colspan.' bgcolor="#ffffee"><FONT SIZE=-1  FACE="Arial,verdana,sans serif">'.$input_val.'
				</td>
			</tr>';*/
	}

	/**
	* Displays the GUI showing the data
	*/
	function display($pid=0){
		global $_SESSION, $root_path, $dbf_nodate, $newdata, $kb_other_his_array, $lang;

		$validdata = TRUE;

		if(!empty($pid)) $this->pid=$pid;

		# Load the language tables
		$lang_tables =$this->langfiles;
		include($root_path.'include/core/inc_load_lang_tables.php');

		# Load the other hospitals array
		include_once($root_path.'global_conf/other_hospitals.php');

		include_once($root_path.'include/core/inc_date_format_functions.php');

		include_once($root_path.'include/care_api_classes/class_insurance.php');
		$pinsure_obj=new PersonInsurance($this->pid);

		# Get the global config for registration form of the person
		include_once($root_path.'include/care_api_classes/class_globalconfig.php');

		$GLOBAL_CONFIG = array();

		$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
		$glob_obj->getConfig('person_%');

		//extract($GLOBAL_CONFIG);

		if(empty($this->pid)) {

			$validdata = FALSE;

		}else{

			//if($data_obj=$this->person_obj->getAllInfoObject()){
			//	$this->data=$data_obj->FetchRow();
			if($this->is_loaded){
				extract($this->data);

				# Get related insurance data
				$p_insurance=$pinsure_obj->getPersonInsuranceObject($this->pid);

				if($p_insurance==FALSE) {
					$insurance_show=true;
				} else {
					if(!$p_insurance->RecordCount()) {
						$insurance_show=true;
					} elseif ($p_insurance->RecordCount()==1){
						$buffer= $p_insurance->FetchRow();
						extract($buffer);

						$insurance_show=true;
						# Get insurace firm name
						$insurance_firm_name=$pinsure_obj->getFirmName($insurance_firm_id);
					} else {
						$insurance_show=FALSE;
					}
				}
				if (isset($insurance_class_nr)) {
					//TODO $insurance_class_nr might not be set and brings to an undefined situation for insurances.
					$insurance_class_info=$pinsure_obj->getInsuranceClassInfo($insurance_class_nr);
				}

				# Check if person is currently admitted
				$this->current_encounter=$this->person_obj->CurrentEncounter($this->pid);

				# update history of the record
				if(empty($newdata)) @$this->person_obj->setHistorySeen(($_SESSION['sess_user_name'] ?? ''));

				# Check whether config foto path exists, else use default path
				$photo_path = (is_dir($root_path.$GLOBAL_CONFIG['person_photo_path'])) ? $GLOBAL_CONFIG['person_photo_path'] : $this->default_photo_path;

			}else{
				$validdata = FALSE;
			}

		}

		include_once($root_path.'gui/smarty_template/smarty_care.class.php');
		$this->smarty = new smarty_care('common',FALSE);

		if($validdata){

		include_once($root_path.'include/core/inc_photo_filename_resolve.php');

		############ Here starts the GUI output ##################

		# Start Smarty templating here
		# Create smarty object without initiliazing the GUI (2nd param = FALSE)



		# Set from width
		$this->smarty->assign('sFormWidth','width="100%"');

		$img_male=createComIcon($root_path,'spm.gif','0');
		$img_female=createComIcon($root_path,'spf.gif','0');

		if(!empty($this->pretext)) $this->smarty->assign('pretext',$this->pretext);

		$this->smarty->assign('LDRegistryNr',$LDRegistryNr);
		$this->smarty->assign('pid',$pid);
		$this->smarty->assign('error',FALSE);
		$this->smarty->assign('errorDupPerson',FALSE);
        $this->smarty->assign('pretext','');
        $this->smarty->assign('LDPhoto',$LDPhoto);

		if(file_exists($root_path.'cache/barcodes/pn_'.(int)$pid.'.png')){
			$this->smarty->assign('sBarcodeImg','<img src="'.$root_path.'cache/barcodes/pn_'.$pid.'.png" border=0 width=180 height=35>');
		}else{
			$this->smarty->assign('sBarcodeImg',"<img src='".$root_path."classes/barcode/image.php?code=".(int)$pid."&style=68&type=I25&width=180&height=50&xres=2&font=5&label=2&form_file=pn' border=0 width=0 height=0>");
			$this->smarty->assign('sBarcodeImg',"<img src='".$root_path."classes/barcode/image.php?code=".(int)$pid."&style=68&type=I25&width=180&height=50&xres=2&font=5' border=0 width=180  height=35>");
		}

		$this->smarty->assign('sRegFormJavaScript','');

		$this->smarty->assign('img_source',$img_source);
		$this->smarty->assign('bPhotoAbove',$this->bPhotoAbove);

		//gjergji
		if ($photo_filename=='' || $photo_filename=='nopic' || !file_exists($root_path.$photo_path.'/'.$photo_filename)){
			$pfile = (isset($pfile)) ? $pfile : '';
			$this->smarty->assign('sFileBrowserInput','<input name="photo_filename" type="file" size="15"   onChange="showpic(this)" value="'.care2x_h($pfile).'">');
		}
		//end : gjergji

		# iRowSpanCount counts the rows on the left of the photo image. Begin with 5 because there are 5 static rows.
		$iRowSpanCount = 5;
		$this->smarty->assign('bSetAsForm',TRUE);
		$this->smarty->assign('LDRegDate',$LDRegDate);
		$this->smarty->assign('sRegDate',care2x_h(@formatDate2Local($date_reg,$date_format)).'<input name="date_reg" type="hidden" value="'.care2x_h($date_reg).'"');

		//$iRowSpanCount++;
		$this->smarty->assign('LDRegTime',$LDRegTime);
		$this->smarty->assign('sRegTime',care2x_h(convertTimeToLocal(@formatDate2Local($date_reg,$date_format,0,1))));

		if (!$GLOBAL_CONFIG['person_title_hide']){
			$this->smarty->assign('sPersonTitle',$this->createTR( $LDTitle, care2x_h($title)));
			$iRowSpanCount++;
		}

		$this->smarty->assign('sNameLast',$this->createTR($LDLastName,care2x_h($name_last),1,TRUE));
		//$iRowSpanCount++;

		# If person is dead show a black cross
		if($death_date&&$death_date!=$dbf_nodate) $sCross = '&nbsp;<img '.createComIcon($root_path,'blackcross_sm.gif','0','',TRUE).'>';
			else $sCross ='';

		$this->smarty->assign('sNameFirst',$this->createTR($LDFirstName,care2x_h($name_first).$sCross,1,TRUE));

		if (!$GLOBAL_CONFIG['person_name_2_hide']){
			$this->smarty->assign('sName2',$this->createTR($LDName2,care2x_h($name_2)));
			$iRowSpanCount++;
		} else {
			$this->smarty->assign('sName2','');
		}
		if (!$GLOBAL_CONFIG['person_name_3_hide']&&$name_3){
			$this->smarty->assign('sName3',$this->createTR($LDName3,care2x_h($name_3)));
			$iRowSpanCount++;
		}else {
			$this->smarty->assign('sName3','');
		}
		if (!$GLOBAL_CONFIG['person_name_middle_hide']&&$name_middle){
			$this->smarty->assign('sNameMiddle',$this->createTR($LDNameMid,care2x_h($name_middle)));
			$iRowSpanCount++;
		} else {
			$this->smarty->assign('sNameMiddle','');
		}
		if (!$GLOBAL_CONFIG['person_name_maiden_hide']&&$name_maiden){
			$this->smarty->assign('sNameMaiden',$this->createTR($LDNameMaiden,care2x_h($name_maiden)));
			$iRowSpanCount++;
		} else {
			$this->smarty->assign('sNameMaiden','');
		}
		if (!$GLOBAL_CONFIG['person_name_others_hide']&&$name_others){
			$this->smarty->assign('sNameOthers',$this->createTR($LDNameOthers,care2x_h($name_others)));
			$iRowSpanCount++;
		} else {
			$this->smarty->assign('sNameOthers','');
		}
		# Set the rowspan value for the photo image <td>
		$this->smarty->assign('sPicTdRowSpan',"rowspan=$iRowSpanCount");

		$this->smarty->assign('LDBday',"$LDBday:");

		if($death_date&&$death_date!=$dbf_nodate){
			$this->smarty->assign('sCrossImg',$sCross);
			$this->smarty->assign('sDeathDate','<font color="#000000">'.care2x_h(@formatDate2Local($death_date,$date_format)).'</font>');
		} else {
			$this->smarty->assign('sCrossImg','');
			$this->smarty->assign('sDeathDate','');
		}
		$this->smarty->assign('sBdayInput','<div class="vi_data">'.care2x_h(@formatDate2Local($date_birth,$date_format)).'</div>');

		$this->smarty->assign('LDSex', "$LDSex:");
		$this->smarty->assign('sSexM', '');
		$this->smarty->assign('sSexF', '');

		if($sex=="m") {
			$this->smarty->assign('LDMale','<div class="vi_data">'.$LDMale.'</div>');
			$this->smarty->assign('LDFemale','');
		} elseif($sex=="f") {
			$this->smarty->assign('LDFemale','<div class="vi_data">'.$LDFemale.'</div>');
			$this->smarty->assign('LDMale','');
		}

		if (!$GLOBAL_CONFIG['person_bloodgroup_hide'] && trim((string)($blood_group ?? ''))) {
			$blood_group=strtoupper(trim((string)$blood_group));
			// KB: make blood group hideable
			$this->smarty->assign('LDBloodGroup',$LDBloodGroup);
			$this->smarty->assign('LDA','');
			$this->smarty->assign('LDB','');
			$this->smarty->assign('LDAB','');
			$this->smarty->assign('LDO','');
			switch($blood_group){
				case 'A':
					$this->smarty->assign('sBGAInput',$LDA);
					$this->smarty->assign('sBGBInput','');
					$this->smarty->assign('sBGABInput','');
					$this->smarty->assign('sBGOInput','');
					break;
				case 'B':
					$this->smarty->assign('sBGAInput','');
					$this->smarty->assign('sBGBInput',$LDB);
					$this->smarty->assign('sBGABInput','');
					$this->smarty->assign('sBGOInput','');
					break;
				case 'AB':
					$this->smarty->assign('sBGAInput','');
					$this->smarty->assign('sBGBInput','');
					$this->smarty->assign('sBGABInput',$LDAB);
					$this->smarty->assign('sBGOInput','');
					break;
				case 'O':
					$this->smarty->assign('sBGAInput','');
					$this->smarty->assign('sBGBInput','');
					$this->smarty->assign('sBGABInput','');
					$this->smarty->assign('sBGOInput',$LDO);
					break;
				default:
					$this->smarty->assign('sBGAInput',care2x_h($blood_group));
					$this->smarty->assign('sBGBInput','');
					$this->smarty->assign('sBGABInput','');
					$this->smarty->assign('sBGOInput','');
					break;
			}
		}

		if (!$GLOBAL_CONFIG['person_civilstatus_hide'] && trim($civil_status)) {
			$this->smarty->assign('LDCivilStatus',$LDCivilStatus);

			if($civil_status=="single") $sCSBuffer =  $LDSingle;
				elseif($civil_status=="married") $sCSBuffer =  $LDMarried;
					elseif($civil_status=="divorced") $sCSBuffer =  $LDDivorced;
						elseif($civil_status=="widowed") $sCSBuffer = $LDWidowed;
							elseif($civil_status=="separated") $sCSBuffer =  $LDSeparated;

			$this->smarty->assign('sCSSingleInput',$sCSBuffer);
			$this->smarty->assign('sCSMarriedInput','');
			$this->smarty->assign('sCSDivorcedInput','');
			$this->smarty->assign('sCSWidowedInput','');
			$this->smarty->assign('sCSSeparatedInput','');

			$this->smarty->assign('LDSingle','');
			$this->smarty->assign('LDMarried','');
			$this->smarty->assign('LDDivorced','');
			$this->smarty->assign('LDWidowed','');
			$this->smarty->assign('LDSeparated','');
		}

		$this->smarty->assign('LDAddress',"$LDAddress:");

		$this->smarty->assign('LDStreet',"$LDStreet:");

		$this->smarty->assign('sStreetInput',care2x_h($addr_str));

		$this->smarty->assign('LDStreetNr',"$LDStreetNr:");

		$this->smarty->assign('sStreetNrInput',care2x_h($addr_str_nr));

		$this->smarty->assign('LDTownCity',"$LDTownCity:");
		$this->smarty->assign('sTownCityInput',care2x_h($addr_citytown_name));

		$this->smarty->assign('LDZipCode',"$LDZipCode :");
		$this->smarty->assign('sZipCodeInput',care2x_h($addr_zip));
		$this->smarty->assign('LDSeveralInsurances','');

		if (!$GLOBAL_CONFIG['person_insurance_hide']) {
			if (!$GLOBAL_CONFIG['person_insurance_hide']&&isset($insurance_show)&&isset($insurance_nr)){

				$this->smarty->assign('bShowInsurance',TRUE);

				$this->smarty->assign('sInsuranceNr',$this->createTR($LDInsuranceNr,care2x_h($insurance_nr),2));

				if (isset($insurance_class_info)) {
					$buffer=$insurance_class_info['LD_var'];
					// check if buffer exists, then take the variable name as value and show it
					if(isset(${$buffer})&&!empty(${$buffer})) $this->smarty->append('sInsClasses',${$buffer});
    					else $this->smarty->append('sInsClasses',care2x_h($insurance_class_info['name']));
				}

				$this->smarty->assign('LDInsuranceCo',$LDInsuranceCo);
				$this->smarty->assign('sInsCoNameInput',care2x_h($insurance_firm_name));

				$this->createTR($LDInsuranceCo.' 1',care2x_h($insurance_firm_name),2);
			} else {
				$this->smarty->assign('bNoInsurance',TRUE);
				$this->smarty->assign('bShowInsurance',False);
			}
		}
		if (!$GLOBAL_CONFIG['person_phone_1_nr_hide']&&$phone_1_nr){
			$this->smarty->assign('sPhone1',$this->createTR($LDPhone.' 1',care2x_h($phone_1_nr),2));
		} else {
			$this->smarty->assign('sPhone1','');
		}
		if (!$GLOBAL_CONFIG['person_phone_2_nr_hide']&&$phone_2_nr){
			$this->smarty->assign('sPhone2',$this->createTR($LDPhone.' 2',care2x_h($phone_2_nr),2));
		} else {
			$this->smarty->assign('sPhone2','');
		}
		if (!$GLOBAL_CONFIG['person_cellphone_1_nr_hide']&&$cellphone_1_nr){
			$this->smarty->assign('sCellPhone1',$this->createTR($LDCellPhone.' 1',care2x_h($cellphone_1_nr),2));
		} else {
			$this->smarty->assign('sCellPhone1','');
		}
		if (!$GLOBAL_CONFIG['person_cellphone_2_nr_hide']&&$cellphone_2_nr){
			$this->smarty->assign('sCellPhone2',$this->createTR($LDCellPhone.' 2',care2x_h($cellphone_2_nr),2));
		} else {
			$this->smarty->assign('sCellPhone2','');
		}
		if (!$GLOBAL_CONFIG['person_fax_hide']&&$fax){
			$this->smarty->assign('sFax',$this->createTR($LDFax,care2x_h($fax),2));
		} else {
			$this->smarty->assign('sFax','');
		}
		if (!$GLOBAL_CONFIG['person_email_hide']&&$email){
			$this->smarty->assign('sEmail',$this->createTR($LDEmail,"<a href=\"mailto:".care2x_h($email)."\">".care2x_h($email)."</a>",2));
		} else {
			$this->smarty->assign('sEmail','');
		}

		if (!$GLOBAL_CONFIG['person_citizenship_hide']&&$citizenship){
			$this->smarty->assign('sCitizenship',$this->createTR($LDCitizenship,care2x_h($citizenship),2));
		} else {
			$this->smarty->assign('sCitizenship','');
		}
		if (!$GLOBAL_CONFIG['person_sss_nr_hide']&&$sss_nr){
			$this->smarty->assign('sSSSNr',$this->createTR($LDSSSNr,care2x_h($sss_nr),2));
		} else {
			$this->smarty->assign('sSSSNr','');
		}
		if (!$GLOBAL_CONFIG['person_nat_id_nr_hide']&&$nat_id_nr){
			$this->smarty->assign('sNatIdNr',$this->createTR($LDNatIdNr,care2x_h($nat_id_nr),2));
		} else {
			$this->smarty->assign('sNatIdNr','');
		}
		if (!$GLOBAL_CONFIG['person_religion_hide']&&$religion){
			$this->smarty->assign('sReligion',$this->createTR($LDReligion,care2x_h($religion),2));
		} else {
			$this->smarty->assign('sReligion','');
		}
		if (!$GLOBAL_CONFIG['person_ethnic_orig_hide']&&$ethnic_orig){
			$this->smarty->assign('LDEthnicOrig',$LDEthnicOrigin);
			$this->smarty->assign('sEthnicOrigInput',care2x_h($ethnic_orig_txt));
		} else {
			$this->smarty->assign('LDEthnicOrig','');
			$this->smarty->assign('sEthnicOrigInput','');
		}

		if (!$GLOBAL_CONFIG['person_other_his_nr_hide']){
			$other_hosp_list = $this->person_obj->OtherHospNrList();
			$iHospCount = is_array($other_hosp_list) ? sizeof($other_hosp_list) : 0;
			$this->smarty->assign('sOtherNrSelect','');

			if($iHospCount) {
				$this->smarty->assign('bShowOtherHospNr',TRUE);

				$this->smarty->assign('LDOtherHospitalNr',$LDOtherHospitalNr);

				$sOtherNrBuffer='';
				if(is_array($other_hosp_list) && $iHospCount){

					foreach( $other_hosp_list as $k=>$v ){
						$sOtherNrBuffer.="<b>".care2x_h($kb_other_his_array[$k] ?? '').":</b> ".care2x_h($v)."<br />\n";
					}
				}
				$this->smarty->assign('sOtherNr',$sOtherNrBuffer);
			}
		}

		$this->smarty->assign('LDRegBy',$LDRegBy);
		if(empty($modify_id)) $buffer=$create_id; else $buffer=$modify_id;

		$this->smarty->assign('sRegByInput',care2x_h($buffer));

		}else{
			$this->smarty->assign('pretext','Invalid PID number or the data is not available from the databank! Please report this to <a  href=\'mailto:info@care2x.org\'>info@care2x.org</a>. Thank you.');
		}
		$this->smarty->assign('sHiddenInputs','');
		$this->smarty->assign('sUpdateHiddenInputs','');
		$this->smarty->assign('sEthnicOrigMiniCalendar','');
		$this->smarty->assign('pbSubmit','');
		$this->smarty->assign('pbReset','');
		$this->smarty->assign('pbForceSave','');

		$this->smarty->assign('sNewDataForm','');
		# If data is to be returned only, buffer output, get the buffer contents, end and clean buffer and return contents.
		if($this->bReturnOnly){
			ob_start();
				$this->smarty->display('registration_admission/reg_form.tpl');
			$sTemp = ob_get_contents();
			ob_end_clean();
			return $sTemp;
		}else{
			$this->smarty->display('registration_admission/reg_form.tpl');
			return TRUE;
		}
	} // end of function

	/**
	* Creates the  data but returns it as a string instead of outputting it
	*/
	function create(){
		$this->bReturnOnly=TRUE;
		return $this->display();
	}
} // end of class
?>