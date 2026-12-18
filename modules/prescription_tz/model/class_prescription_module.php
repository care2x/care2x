<?php
# Stage 3: include fragment - deny direct web access.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) { http_response_code(403); exit; }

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
		if (!is_numeric($encounter_nr) || (int)$encounter_nr <= 0) return '';
		$this->sql="SELECT pid FROM care_encounter WHERE encounter_nr=?";
		if ($res=$db->Execute($this->sql, array((int)$encounter_nr))) {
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
		require($root_path.'include/core/inc_css_a_hilitebu.php');
		// embed the required advanced stylesheets
		echo '<link rel="stylesheet" type="text/css" href="'.care2x_h($root_path.$top_dir.'includes/css/module_template.css').'"/>	';
		include($root_path.$top_dir.'./includes/css/tabs_css.php');
		// embed the jQuery scripts needed for that module
		echo '
		<script language="javascript" src="'.care2x_h($root_path.'js/jQuery/jquery-1.5.js').'"></script>
		<script language="javascript" src="'.care2x_h($root_path.'js/jQuery/jquery.tools.min.js').'"></script>
		<script language="javascript" src="'.care2x_h($root_path.'js/jQuery/jquery.searchabledropdown-1.0.7.src.js').'"></script>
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
		$params=array();
		$SQLfilter='';
		if ($this->debug) echo 'PatientPrescription::GetArrayOfAllPurchasingClasses()<br>';

		// There could be some elements in purchasing class what should be not been shown in that list.
		// Stage 5: filter values are bound parameters, never interpolated.
		if (is_array($this->arr_purchasing_class_filter) && !empty($this->arr_purchasing_class_filter)) {
			$placeholders=array();
			foreach ($this->arr_purchasing_class_filter as $filter) {
				$placeholders[]='?';
				$params[]=(string)$filter;
			}
			$SQLfilter=' AND purchasing_class NOT IN ('.implode(',',$placeholders).')';
		}

		$this->sql="SELECT purchasing_class FROM ".$this->my_druglist_table." where purchasing_class<>''".$SQLfilter." GROUP BY purchasing_class";
		if ($res=$db->execute($this->sql, $params)) {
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
			$v=(int)$v;
			if ($v <= 0) continue;
			// Init the 2D assoc. array, key is the item number
			$arrayOfItemDetails[$v]['item_number']=$v;
			$this->sql="SELECT `item_id`, `item_number`,`partcode`, `item_description`, `purchasing_class`, `not_in_use`, `sub_class` FROM care_tz_drugsandservices where item_id=?";
			if ($res=$db->execute($this->sql, array($v))) {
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
		// Stage 5: category is a bound parameter, never interpolated.
		$params=array();
		$category='';
		if (!empty($cat)) {
			$category=" WHERE item_description<>'' AND purchasing_class=?";
			$params[]= (string)$cat;
		}
		$this->sql="SELECT item_id, item_description FROM ".$this->my_druglist_table.$category;

		if ($res=$db->execute($this->sql, $params)) {
			$item_array = $res->GetArray();
			foreach ($item_array as $v) {
					$key=$v['item_id'];
					$value=$v['item_description'];
					$a[$key]=$value;
				}
			}
			return $a;
	}
	


	/*
	 * Stage 5: implemented (was a stub returning true on a blank page).
	 * Lists this encounter's prescriptions from care_encounter_prescription
	 * using only installer-schema columns, so it works with or without the
	 * Tanzania extra columns. Pending rows (status pending/'') get POST
	 * update-notes and delete forms; the CSRF token field is injected
	 * centrally into POST forms and enforced on submit.
	 * $result: optional array('saved'=>..., 'errors'=>...) from update/delete.
	 */
	public function ShowPrescriptions($result=NULL) {
		global $db, $lang, $sid;
		$this->gui_init();
		$append = '?sid='.rawurlencode((string)($sid ?? ''))
			.'&lang='.rawurlencode((string)($lang ?? 'en'));
		echo '<div class="modul"><h3>Prescriptions</h3>';
		if (is_array($result)) {
			foreach ((array)($result['saved'] ?? array()) as $line)
				echo '<p>'.care2x_h($line).'</p>';
			foreach ((array)($result['errors'] ?? array()) as $line)
				echo '<p>'.care2x_h($line).'</p>';
		}
		if (!is_numeric($this->encounter_nr) || (int)$this->encounter_nr <= 0) {
			echo '<p>No encounter number given - no prescriptions to show.</p></div>';
			return false;
		}
		$encounter_nr=(int)$this->encounter_nr;
		$res=$db->Execute(
			"SELECT nr, prescribe_date, notes, status, prescriber, dept_nr
			 FROM care_encounter_prescription
			 WHERE encounter_nr=? ORDER BY prescribe_date DESC, nr DESC",
			array($encounter_nr));
		if (!$res) {
			echo '<p>Prescriptions could not be loaded (database error).</p></div>';
			return false;
		}
		$rows=$res->GetArray();
		if (empty($rows)) {
			echo '<p>No prescriptions recorded for encounter '.care2x_h($encounter_nr).'.</p>';
		} else {
			echo '<table border="1" cellpadding="4" cellspacing="0"><tr>'
				.'<th>Nr</th><th>Date</th><th>Status</th><th>Prescriber</th>'
				.'<th>Notes</th><th>Update notes</th><th>Delete</th></tr>';
			foreach ($rows as $row) {
				$nr=(int)($row['nr'] ?? 0);
				$status=(string)($row['status'] ?? '');
				$pending=($status==='pending' || $status==='');
				echo '<tr><td>'.care2x_h($nr).'</td>'
					.'<td>'.care2x_h($row['prescribe_date'] ?? '').'</td>'
					.'<td>'.care2x_h($status === '' ? 'pending' : $status).'</td>'
					.'<td>'.care2x_h($row['prescriber'] ?? '').'</td>'
					.'<td>'.care2x_h($row['notes'] ?? '').'</td>';
				if ($pending && $nr > 0) {
					echo '<td><form method="post" action="prescription.php'.care2x_h($append).'">'
						.'<input type="hidden" name="model" value="update">'
						.'<input type="hidden" name="encounter_nr" value="'.care2x_h($encounter_nr).'">'
						.'<input type="hidden" name="prescription_nr" value="'.care2x_h($nr).'">'
						.'<input type="text" name="notes" size="20" maxlength="255" value="'.care2x_h($row['notes'] ?? '').'">'
						.'<input type="submit" value="Update"></form></td>'
						.'<td><form method="post" action="prescription.php'.care2x_h($append).'" '
						.'onsubmit="return confirm(\'Delete this pending prescription?\');">'
						.'<input type="hidden" name="model" value="delete">'
						.'<input type="hidden" name="encounter_nr" value="'.care2x_h($encounter_nr).'">'
						.'<input type="hidden" name="prescription_nr" value="'.care2x_h($nr).'">'
						.'<input type="submit" value="Delete"></form></td>';
				} else {
					echo '<td></td><td></td>';
				}
				echo '</tr>';
			}
			echo '</table>';
		}
		echo '<p><a href="prescription.php'.care2x_h($append)
			.'&amp;model=create&amp;encounter_nr='.care2x_h($encounter_nr)
			.'">Create prescription</a> &nbsp;|&nbsp; '
			.'<a href="javascript:window.close();">Close window</a></p></div>';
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
		$smarty->assign('sToolbarTitle',care2x_h($this->pid));
		$smarty->assign('LDCaseNr',$LDFileNr ?? 'File Nr.');
		$smarty->assign('LDLastName',$LDLastName ?? 'Family name');
		$smarty->assign('LDFirstName',$LDFirstName ?? 'First name');
		$smarty->assign('LDBday',$LDBday ?? 'Date of birth');
		# Headline template vars that were never assigned (empty links).
		$smarty->assign('breakfile','javascript:window.close();');
		$smarty->assign('pbHelp','javascript:window.close();');
		$smarty->assign('gifBack2','');
		$smarty->assign('gifHilfeR','');
		$smarty->assign('gifClose2','');
		$smarty->assign('sDeathDate','');
		# Patient data escaped at assign: the prescription templates print
		# these without the |h modifier (templates outside this module).
		$smarty->assign('sPatientNumber',care2x_h($this->pid));
		$smarty->assign('sNameLast',care2x_h($this->pid ? $this->getValue('name_last',$this->pid) : ''));
		$smarty->assign('sNameFirst',care2x_h($this->pid ? $this->getValue('name_first',$this->pid) : ''));
		$smarty->assign('sBirthDay',care2x_h($this->pid ? $this->getValue('date_birth',$this->pid) : ''));
		$smarty->assign('EncounterNr',(int)$this->encounter_nr);
		
		switch ($task) {
			case 'preselection':
							if ($this->debug) echo 'PatientPrescription::CreatePrescription() -> task: preselection <br>';
							
							// using getValue method from class_persin to get patient details for this PID

							// using smarty array to show the tabs:
							$purchasing_class_array = $this->GetArrayOfAllPurchasingClasses();
							$smarty->assign('tabs', $purchasing_class_array);
							//For every tab there are several selectable elemenets:
							$CatArray=array();
							foreach((array)$purchasing_class_array as $article_category) {
								$ArticleAttributes=$this->GetArticleArray($article_category);
								# Item labels escaped: template prints them raw in <option>.
								foreach ((array)$ArticleAttributes as $k=>$v)
									$ArticleAttributes[$k]=care2x_h($v);
								$CatArray[$article_category]=$ArticleAttributes;
							}
							$smarty->assign('items',$CatArray);

							# Stage 5: the preselection template (outside this module)
							# has no encounter_nr field; inject the explicit hidden
							# field so the parameterisation POST carries it instead
							# of relying on the session/query string.
							ob_start();
							$smarty->display('pharmacy/prescription_preselection.tpl');
							$html=ob_get_clean();
							if (strpos($html,'name="encounter_nr"')===false) {
								$html=preg_replace('/(<form\b[^>]*>)/i',
									'$1<input type="hidden" name="encounter_nr" value="'
									.care2x_h((int)$this->encounter_nr).'">',
									$html, 1);
							}
							echo $html;
							break;
			case 'parameterisation':
				
							if ($this->debug) echo 'PatientPrescription::CreatePrescription() -> task: parameterisation <br>';
							if ($this->debug) print_r($item_array);
							// For each selected items getting the details and serve the template with it
							$item_details_arr = $this->GetItemDetailsByID($item_array);
							# Item descriptions escaped: template prints them raw.
							if (is_array($item_details_arr)) {
								foreach ($item_details_arr as $k=>$item) {
									if (isset($item['item_description']))
										$item_details_arr[$k]['item_description']=care2x_h($item['item_description']);
								}
							}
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
				$result['errors'][] = $item['item_description'].': database error - not saved.';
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
			foreach ($result['saved'] as $line) echo '<li>'.care2x_h($line).'</li>';
			echo '</ul><p>The prescription is now pending in Pharmacy TZ.</p>';
		}
		if (!empty($result['errors'])) {
			echo '<h3>Problems</h3><ul>';
			foreach ($result['errors'] as $line) echo '<li>'.care2x_h($line).'</li>';
			echo '</ul>';
		}
		echo '<p>'
			.'<a href="'.care2x_h($this->root_path.'modules/pharmacy_tz/pharmacy_tz_pending_prescriptions.php'.$append).'">Show pending prescriptions</a>'
			.' &nbsp;|&nbsp; '
			.'<a href="'.care2x_h('prescription.php'.$append.'&model=create&encounter_nr='.(int)$this->encounter_nr).'">Prescribe more</a>'
			.' &nbsp;|&nbsp; '
			.'<a href="javascript:window.close();">Close window</a>'
			.'</p></div>';
		return true;
	}

	/*
	 * Stage 5: implemented (was a stub returning true). Updates the notes
	 * of one pending prescription of this encounter. Caller must POST
	 * (controller POST-gate + central CSRF). Returns saved/errors array;
	 * a non-pending, foreign-encounter or missing row is an honest error,
	 * never fake success.
	 */
	public function UpdatePrescription($prescription_nr=0, $notes='') {
		global $db;
		$result=array('saved'=>array(), 'errors'=>array());
		$prescription_nr=is_numeric($prescription_nr) ? (int)$prescription_nr : 0;
		if (!is_numeric($this->encounter_nr) || (int)$this->encounter_nr <= 0
			|| $prescription_nr <= 0) {
			$result['errors'][]='No valid encounter/prescription number given - nothing updated.';
			return $result;
		}
		$user=$_SESSION['sess_user_name'] ?? ($_SESSION['sess_login_userid'] ?? '');
		# Pre-check: MySQL reports 0 affected rows when notes are unchanged,
		# so existence/pending state is verified before the UPDATE.
		$chk=$db->Execute(
			"SELECT nr FROM care_encounter_prescription
			 WHERE nr=? AND encounter_nr=? AND (status='pending' OR status='')",
			array($prescription_nr, (int)$this->encounter_nr));
		if (!$chk || !$chk->FetchRow()) {
			$result['errors'][]='Prescription '.$prescription_nr
				.' was not updated (not pending, or not part of this encounter).';
			return $result;
		}
		$res=$db->Execute(
			"UPDATE care_encounter_prescription SET notes=?, modify_id=?
			 WHERE nr=? AND encounter_nr=? AND (status='pending' OR status='')",
			array(trim((string)$notes), $user, $prescription_nr, (int)$this->encounter_nr));
		if ($res) {
			$result['saved'][]='Prescription '.$prescription_nr.' notes updated.';
		} else {
			$result['errors'][]='Prescription '.$prescription_nr.' could not be updated (database error).';
		}
		return $result;
	}

	/*
	 * Stage 5: implemented (was a stub returning true). Deletes one
	 * pending prescription of this encounter; billed/handed-out rows
	 * (any other status) are never deleted here. POST + CSRF as above.
	 */
	public function DeletePrescription($prescription_nr=0) {
		global $db;
		$result=array('saved'=>array(), 'errors'=>array());
		$prescription_nr=is_numeric($prescription_nr) ? (int)$prescription_nr : 0;
		if (!is_numeric($this->encounter_nr) || (int)$this->encounter_nr <= 0
			|| $prescription_nr <= 0) {
			$result['errors'][]='No valid encounter/prescription number given - nothing deleted.';
			return $result;
		}
		$res=$db->Execute(
			"DELETE FROM care_encounter_prescription
			 WHERE nr=? AND encounter_nr=? AND (status='pending' OR status='')",
			array($prescription_nr, (int)$this->encounter_nr));
		if ($res && $db->Affected_Rows() > 0) {
			$result['saved'][]='Pending prescription '.$prescription_nr.' deleted.';
		} elseif ($res) {
			$result['errors'][]='Prescription '.$prescription_nr
				.' was not deleted (not pending, or not part of this encounter).';
		} else {
			$result['errors'][]='Prescription '.$prescription_nr.' could not be deleted (database error).';
		}
		return $result;
	}
}

/*********************
 * 
 *  Place here the methods what are different to handle when webERP is enabled and add the method declaration to the interface section at the top of this file
 *  
*/

class PatientPrescriptionWebERP extends PatientPrescription implements StockMethod {
	/*
	 * Stage 5: this override was a byte-identical copy of the parent
	 * method; delegate so the bound-parameter fix lives in one place.
	 * Split it again only when webERP availability data is really added.
	 */
	public function GetItemDetailsByID($item_array) {
		return parent::GetItemDetailsByID($item_array);
	}
}

?>
