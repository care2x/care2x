<?php
ini_set('date.timezone', 'UTC');

require_once($root_path.'include/care_api_classes/class_core.php');
require_once($root_path.'include/care_api_classes/class_person.php');
// for view-methods
require_once($root_path.'gui/smarty_template/smarty_care.class.php');

// will be done with interfaces for this class:
// require_once($root_path.'/include/care_api_classes/class_weberp_c2x.php');


/***************************
 * Add to the interface the methods what are been used in class PatientPrescription and class PatientPrescriptionWebERP
 */
interface StockMethod {
	public function GetItemDetailsByID($item_array);
}


/**************************
 * Core class of all prescription work - what is been different handled will be overwritten by interface methods
 */
class PatientPrescription extends person implements StockMethod  {
	
	/*
	 * Current encounter number what should be handled
	 */
	private $my_druglist_table='care_tz_drugsandservices';
	
	public $encounter_nr;
	
	public $pid;
	
	public $root_path='';
	
	public $top_dir;
	
	protected $debug;
	
	private $lang_tables=array('aufnahme.php','pharmacy.php');
	
	public $weberp_obj;
	
	// Set here the filter what kind of purchasing classes of the druglist *will not be shown* in the preseleciton of prescription
	// This can simply be overloaded - it is classified as public. 
	// Example: 
	// $patient_prescription_obj = new PatientPrescription($encounter_nr);
	// $patient_prescription_obj->$arr_purchasing_class_filter = array ('supplies');
	public $arr_purchasing_class_filter=array('supplies','supplies_laboratory');
	
	// Times Per Day: Set here the amount for prescriptions how many days a doctor can prescribe a drug
	public $tpd=10;
	
	// Days: How many days should this item been prescribed 
	public $d=120;


	
	/*
	 * @name: PatientPrescription
	 * @description: CONSTRUCTOR (to have compatibilty to php < 5 the name of the class is the function name of the constructor
	 * @parameter: encounter number (mandatory)
	 * @internal setting of private encounter number and patient ID
	 * @returns: TRUE/FALSE
	 * @Author: Robert Meggle, 2011
	 * @example: 
	 * [...]
	 * 	$pobj = new PatientPrescription($encounter_nr);
	 * [...]
	 */
	public function __construct($encounter_nr=NULL) {
		parent::__construct();
		if ($encounter_nr==NULL) {
			return false;
		} else {
			$this->debug=false;
			$this->encounter_nr = $encounter_nr;
			$this->pid = $this->GetPidFromEncounter($encounter_nr);
			
			//***********************************
			// Possible place for helper class webERP 
			//***********************************
				
			
			return true;
		}
	}

	/*
	 * @name: gui_init
	 * @description: initialisation of GUI output - place here required individual css and js files
	 * @parameter: -
	 * @returns: TRUE
	 * @Author: Robert Meggle, 2011
	 */
	public function GetPidFromEncounter($encounter_nr) {
		global $db;
		if (!is_numeric($encounter_nr)) return '';
		$this->sql="SELECT pid FROM care_encounter WHERE encounter_nr=".(int)$encounter_nr;
		if ($res=$db->Execute($this->sql)) {
			$row=$res->FetchRow();
			return $row['pid'] ?? '';
		}
		return '';
	}

	private function gui_init() {
		global $cfg;
		// TODO Open discussion point if that kind of methods could be outsorced in helper class...
		$root_path=$this->root_path;
		$top_dir=$this->top_dir;
		echo $root_path;
		// clean the header
		if (ob_get_level()) ob_clean();
		require($root_path.'include/core/inc_css_a_hilitebu.php');
		// embed the required advanced stylesheets
		echo '<link rel="stylesheet" type="text/css" href="'.$root_path.$top_dir.'includes/css/module_template.css"/>	';
		include($root_path.$top_dir.'./includes/css/tabs_css.php');
		// embed the jQuery scripts needed for that module
		echo '
		<script language="javascript" src="'.$root_path.'js/jQuery/jquery-1.5.js"></script>
		<script language="javascript" src="'.$root_path.'js/jQuery/jquery.tools.min.js"></script>
		<script language="javascript" src="'.$root_path.'js/jQuery/jquery.searchabledropdown-1.0.7.src.js"></script>
		';
		return true;
	}
	
	
	/*
	 *  PUBIC CLASSES 
	 */
	
	/*
	 * @name: GetArrayOfAllPurchasingClasses
	 * @description: Get all prurchasing classes (->Classification of items in table care2x_tz_drugsandservices
	 * @parameter: -
	 * @returns: array
	 * @Author: Robert Meggle
	 * @example:
	 * 	[...]
	 * $purchasing_class_array = $this->GetArrayOfAllPurchasingClasses();
	 * foreach((array)$purchasing_class_array as $article_category) {
	 *							echo $article_category;
	 *						}
	 *	[...]
	 */
	public function GetArrayOfAllPurchasingClasses() {
		global $db;
		$ArrayOfPurchasingClasses=array();
		$v='';
		$SQLfilter='';
		if ($this->debug) echo 'PatientPrescription::GetArrayOfAllPurchasingClasses()<br>';

		// TODO Discussion point if that section of GetArrayOfAllPurchasingClasses() can be outsorced in private class
		// There could be some elements in purchasing class what should be not been shown in that list
		if (is_array($this->arr_purchasing_class_filter) && !empty($this->arr_purchasing_class_filter)) {
			//$SQLfilter = " WHERE ";
			foreach ($this->arr_purchasing_class_filter as $filter) {
				$SQLfilter .= 'purchasing_class<>"'.$filter.'" AND ';
			}
		}
		// filling up last AND with any valid expression (more easy to read the code here later)
		$SQLfilter .= '1=1';
		
		$this->sql="SELECT purchasing_class FROM ".$this->my_druglist_table." where purchasing_class<>'' AND ".$SQLfilter." GROUP BY purchasing_class";
		if ($res=$db->execute($this->sql)) {
			$arr=$res->GetArray();
			// First tab should show the "my often used prescription" what can be set manually - or automatically
			array_push ($ArrayOfPurchasingClasses,'often used');
			foreach ($arr as $v) {
				array_push($ArrayOfPurchasingClasses,$v['purchasing_class']);
			}
			return $ArrayOfPurchasingClasses;
		} else {	
			return FALSE;
		}
	}
	

	/*
	 * @name: GetItemDetailsByID
	 * @description: Getting the details for this item of the druglist
	 * @parameter: the id (PK) of the main item row
	 * @returns array or false
	 * @author: Robert Meggle, 2011
	 *
	 */
	public function GetItemDetailsByID($item_array) {
		global $db;
		$arrayOfItemDetails = array();
		if ($this->debug) echo "GetItemDetailsByID()";
		if (!is_array($item_array)) return false;
		// Query each item for its details:
		foreach ($item_array as $v) {
			// Init the 2D assoc. array, key is the item number
			$arrayOfItemDetails[$v]['item_number']=$v;
			$this->sql="SELECT `item_id`, `item_number`,`partcode`, `item_description`, `purchasing_class`, `not_in_use`, `sub_class` FROM care_tz_drugsandservices where item_id=".(int)$v;
			if ($res=$db->execute($this->sql)) {
				$arr=$res->GetArray();
				foreach ($arr as $value) {
					//TODO: Put here the query about this item from webERP interface about availability & stuff - and add it to this array
					$arrayOfItemDetails[$v]['item_id']=$value['item_id'];
					$arrayOfItemDetails[$v]['item_number']=$value['item_number'];
					$arrayOfItemDetails[$v]['partcode']=$value['partcode'];
					$arrayOfItemDetails[$v]['item_description']=$value['item_description'];
					$arrayOfItemDetails[$v]['purchasing_class']=$value['purchasing_class'];
					$arrayOfItemDetails[$v]['not_in_use']=$value['not_in_use'];
					$arrayOfItemDetails[$v]['sub_class']=$value['sub_class'];	
				}
			}
		}
		if (is_array($arrayOfItemDetails)===TRUE) {
			// if there is an array at this point of the code, then we found something
			return $arrayOfItemDetails;
		} else {
			// there is no array, so we had an issue at all
			return false;
		}
	}

	/*
	 * @name: GetArticleArray
	 * @description: Get an array of all items of one category. If no dategory is given, it will return all items of care2x_tz_drugsandservices
	 * @parameter: Name of the category (optional)
	 * @returns: array
	 * @example:
	 * [...]
	 *	$ArticleAttributes=$this->GetArticleArray('drugs');
	*	}
	* [...]
	* returns:
	* [id]->[value]...
	*/
	public function GetArticleArray($cat='') {
		if ($this->debug) echo "PatientPrescription::GetElements($cat)<br>";
		global $db;
		$a=array();

		// if no category (so called "purchasing_class" given, make a query to all articles without filtering the category
		$category = (empty($cat)) ? "  " : " WHERE item_description<>'' AND purchasing_class='".$cat."'";
		$this->sql="SELECT item_id, item_description FROM ".$this->my_druglist_table." ".$category;

		$first_element=TRUE;
		if ($res=$db->execute($this->sql)) {
			$item_array = $res->GetArray();
			foreach ($item_array as $v) {
					$key=$v['item_id'];
					$value=$v['item_description'];
					$a[$key]=$value;
				}
			}
			return $a;
	}
	


	public function ShowPrescriptions() {
		global $db;
		if ($this->debug) echo 'PatientPrescription::ShowPrescriptions(); we look for encounter nuber: '.$this->encounter_nr.'<br>';
		return true;
	}
	
	public function CreatePrescription($task='preselection', $item_array=array()) {
		global $db, $lang, $cfg;
		if ($this->debug) echo 'PatientPrescription::CreatePrescription(); we look for encounter nuber: '.$this->encounter_nr.'<br>';
		
		// Load the languae tables 
		
		$lang_tables =$this->lang_tables;
		$root_path = $this->root_path;
		include($this->root_path.'include/core/inc_load_lang_tables.php');
		$this->gui_init();

		// Declare values for standard headline
		$smarty = new smarty_care('common');
		$smarty->assign('sToolbarTitle',$this->pid);
		$smarty->assign('LDCaseNr',$LDFileNr ?? 'File Nr.');
		$smarty->assign('LDLastName',$LDLastName ?? 'Family name');
		$smarty->assign('LDFirstName',$LDFirstName ?? 'First name');
		$smarty->assign('LDBday',$LDBday ?? 'Date of birth');
		$smarty->assign('sPatientNumber',$this->pid);
		$smarty->assign('sNameLast',$this->pid ? $this->getValue('name_last',$this->pid) : '');
		$smarty->assign('sNameFirst',$this->pid ? $this->getValue('name_first',$this->pid) : '');
		$smarty->assign('sBirthDay',$this->pid ? $this->getValue('date_birth',$this->pid) : '');
		
		switch ($task) {
			case 'preselection':
							if ($this->debug) echo 'PatientPrescription::CreatePrescription() -> task: preselection <br>';
							
							// using getValue method from class_persin to get patient details for this PID

							// using smarty array to show the tabs:
							$purchasing_class_array = $this->GetArrayOfAllPurchasingClasses();
							$smarty->assign('tabs', $purchasing_class_array);
							//For every tab there are several selectable elemenets:
							foreach((array)$purchasing_class_array as $article_category) {
								$ArticleAttributes=$this->GetArticleArray($article_category);
								$CatArray[$article_category]=$ArticleAttributes;
								$smarty->assign('items',$CatArray);
							}
							
							$smarty->display('pharmacy/prescription_preselection.tpl');
							break;
			case 'parameterisation':
				
							if ($this->debug) echo 'PatientPrescription::CreatePrescription() -> task: parameterisation <br>';
							if ($this->debug) print_r($item_array);
							// For each selected items getting the details and serve the template with it
							$item_details_arr = $this->GetItemDetailsByID($item_array);
							
							$smarty->assign('ItemDetails', $item_details_arr);
							$smarty->assign('Notes',$LDNotes ?? 'Notes');
							$smarty->assign('PresAmount',$LDPresAmount ?? 'Amount');
							$smarty->assign('PresFrequency',$LDPresFrequency ?? 'Frequency');
							$smarty->assign('PresFrequency1',$LDPresFrequency1 ?? 'Days');
							$smarty->assign('PresFrequency2',$LDPresFrequency2 ?? 'Total');

							$smarty->assign('EncounterNr',$this->encounter_nr);
							$smarty->assign('tpd',$this->tpd);
							$smarty->assign('d',$this->d);
							
							// Load common icons
							$smarty->assign('pres_send_button',createCssSubmitButton(care2xLangLabel($root_path,$lang,'actions','LDSave','Save')));
							
							// Define the form
							
							$smarty->assign('SingleDoseValue','');
							
							//TODO css definition for this template not be done so far
							$smarty->display('pharmacy/module_prescription_parameterisation.tpl');
							
							break;
			case 'default':
							return false;
							break;
		}

		
		return true;
	}
	

	/*
	 * @name: SavePrescription
	 * @description: Write parameterised items as pending rows in
	 * care_encounter_prescription so they appear in the Pharmacy TZ
	 * pending-prescriptions list (status='pending', joined to
	 * care_tz_drugsandservices on article_item_number=item_id).
	 * Added 2026-12-12: the 2011 prototype never had a save handler.
	 * @parameter: array item_id => array(times_per_day, days, total_dosage, notes)
	 * @returns: array('saved'=>array of item descriptions, 'errors'=>array of messages)
	 */
	public function SavePrescription($items=array()) {
		global $db;
		$result = array('saved'=>array(), 'errors'=>array());

		if (!is_numeric($this->encounter_nr) || (int)$this->encounter_nr <= 0) {
			$result['errors'][] = 'No valid encounter number given - prescription not saved.';
			return $result;
		}
		$encounter_nr = (int)$this->encounter_nr;

		// Encounter must exist (pending list inner-joins care_encounter/care_person)
		$res = $db->Execute("SELECT encounter_nr, pid, current_dept_nr, encounter_class_nr FROM care_encounter WHERE encounter_nr=?", array($encounter_nr));
		$encounter = $res ? $res->FetchRow() : false;
		if (!$encounter) {
			$result['errors'][] = 'Encounter '.$encounter_nr.' not found - prescription not saved.';
			return $result;
		}
		if (!is_array($items) || empty($items)) {
			$result['errors'][] = 'No prescription items submitted.';
			return $result;
		}

		$user = $_SESSION['sess_user_name'] ?? ($_SESSION['sess_login_userid'] ?? '');
		$today = date('Y-m-d');
		$is_outpatient = ((int)($encounter['encounter_class_nr'] ?? 0) === 2) ? 1 : 0;

		foreach ($items as $item_id => $vals) {
			$item_id = (int)$item_id;
			if ($item_id <= 0 || !is_array($vals)) {
				$result['errors'][] = 'Invalid prescription item skipped.';
				continue;
			}
			// Item must exist in the drug list
			$res = $db->Execute("SELECT item_id, item_description, purchasing_class, sub_class FROM care_tz_drugsandservices WHERE item_id=?", array($item_id));
			$item = $res ? $res->FetchRow() : false;
			if (!$item) {
				$result['errors'][] = 'Item '.$item_id.' not found in drug list - skipped.';
				continue;
			}

			$times_per_day = isset($vals['times_per_day']) ? max(0, (int)$vals['times_per_day']) : 0;
			$days = isset($vals['days']) ? max(0, (int)$vals['days']) : 0;
			if ($times_per_day > 0 && $days > 0) {
				// Total is computed server-side, never trusted from the form
				$total_dosage = $times_per_day * $days;
				$dosage = $times_per_day.' x '.$days.' day(s)';
			} else {
				// Injections / other: total amount entered directly
				$total_dosage = isset($vals['total_dosage']) ? max(0, (float)$vals['total_dosage']) : 0;
				if ($total_dosage == (int)$total_dosage) $total_dosage = (int)$total_dosage;
				$dosage = '';
			}
			if ($total_dosage <= 0) {
				$result['errors'][] = $item['item_description'].': no amount given - skipped.';
				continue;
			}
			$notes = isset($vals['notes']) ? trim((string)$vals['notes']) : '';

			$sql = "INSERT INTO care_encounter_prescription
				(encounter_nr, prescribe_date, notes, status, prescriber, dept_nr,
				 history, modify_id, create_id, create_time,
				 article, article_item_number, drug_class, dosage,
				 times_per_day, days, total_dosage, is_outpatient_prescription, issuer)
				VALUES (?,?,?,?,?,?,?,?,?,NOW(),?,?,?,?,?,?,?,?,?)";
			$params = array(
				$encounter_nr, $today, $notes, 'pending', $user,
				(int)($encounter['current_dept_nr'] ?? 0),
				'Created '.date('Y-m-d H:i:s').' by '.$user, $user, $user,
				$item['item_description'], (string)$item_id,
				$item['sub_class'] ?? '', $dosage,
				$times_per_day, $days, (string)$total_dosage,
				$is_outpatient, $user
			);
			if ($db->Execute($sql, $params)) {
				$result['saved'][] = $item['item_description'].' - total '.$total_dosage
					.($times_per_day > 0 && $days > 0 ? ' ('.$times_per_day.' per day x '.$days.' days)' : '');
			} else {
				$result['errors'][] = $item['item_description'].': database error - '.$db->ErrorMsg();
			}
		}
		return $result;
	}

	/*
	 * @name: ShowSaveConfirmation
	 * @description: Confirmation screen after SavePrescription, with links
	 * to Pharmacy TZ pending prescriptions, back to preselection, and close
	 * (this module opens in a popup window from Pharmacy TZ).
	 */
	public function ShowSaveConfirmation($result) {
		global $lang, $sid;
		$this->gui_init();
		$append = '?sid='.urlencode($sid ?? '').'&lang='.urlencode($lang ?? 'en');
		echo '<div class="modul">';
		if (!empty($result['saved'])) {
			echo '<h3>Prescription saved</h3><ul>';
			foreach ($result['saved'] as $line) echo '<li>'.htmlspecialchars($line).'</li>';
			echo '</ul><p>The prescription is now pending in Pharmacy TZ.</p>';
		}
		if (!empty($result['errors'])) {
			echo '<h3>Problems</h3><ul>';
			foreach ($result['errors'] as $line) echo '<li>'.htmlspecialchars($line).'</li>';
			echo '</ul>';
		}
		echo '<p>'
			.'<a href="'.$this->root_path.'modules/pharmacy_tz/pharmacy_tz_pending_prescriptions.php'.$append.'">Show pending prescriptions</a>'
			.' &nbsp;|&nbsp; '
			.'<a href="prescription.php'.$append.'&model=create&encounter_nr='.(int)$this->encounter_nr.'">Prescribe more</a>'
			.' &nbsp;|&nbsp; '
			.'<a href="javascript:window.close();">Close window</a>'
			.'</p></div>';
		return true;
	}

	public function UpdatePrescription($item_array=array()) {
		global $db;

		if ($this->debug) echo 'PatientPrescription::UpdatePrescription(); we look for encounter nuber: '.$this->encounter_nr.'<br>';
		return true;
	}
	
	public function DeletePrescription() {
		global $db;

		if ($this->debug) echo 'PatientPrescription::DeletePrescription(); we look for encounter nuber: '.$this->encounter_nr.'';
		return true;
	}
}

/*********************
 * 
 *  Place here the methods what are different to handle when webERP is enabled and add the method declaration to the interface section at the top of this file
 *  
*/

class PatientPrescriptionWebERP extends PatientPrescription implements StockMethod {
		/*
	 * @name: GetItemDetailsByID
	 * @description: Getting the details for this item of the druglist
	 * @parameter: the id (PK) of the main item row
	 * @returns array or false
	 * @author: Robert Meggle, 2011
	 *
	 */
	public function GetItemDetailsByID($item_array) {
		global $db;
		$arrayOfItemDetails = array();
		if ($this->debug) echo "GetItemDetailsByID()";
		if (!is_array($item_array)) return false;
		// Query each item for its details:
		foreach ($item_array as $v) {
			// Init the 2D assoc. array, key is the item number
			$arrayOfItemDetails[$v]['item_number']=$v;
			$this->sql="SELECT `item_id`, `item_number`,`partcode`, `item_description`, `purchasing_class`, `not_in_use`, `sub_class` FROM care_tz_drugsandservices where item_id=".(int)$v;
			if ($res=$db->execute($this->sql)) {
				$arr=$res->GetArray();
				foreach ($arr as $value) {
					//TODO: Put here the query about this item from webERP interface about availability & stuff - and add it to this array
					$arrayOfItemDetails[$v]['item_id']=$value['item_id'];
					$arrayOfItemDetails[$v]['item_number']=$value['item_number'];
					$arrayOfItemDetails[$v]['partcode']=$value['partcode'];
					$arrayOfItemDetails[$v]['item_description']=$value['item_description'];
					$arrayOfItemDetails[$v]['purchasing_class']=$value['purchasing_class'];
					$arrayOfItemDetails[$v]['not_in_use']=$value['not_in_use'];
					$arrayOfItemDetails[$v]['sub_class']=$value['sub_class'];	
				}
			}
		}
		if (is_array($arrayOfItemDetails)===TRUE) {
			// if there is an array at this point of the code, then we found something
			return $arrayOfItemDetails;
		} else {
			// there is no array, so we had an issue at all
			return false;
		}
	}
	
}

?>