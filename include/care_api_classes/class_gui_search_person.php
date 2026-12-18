<?php
/**
* @package care_api
*/

/**
*/
//require_once($root_path.'include/care_api_classes/class_core.php');
/**
*  GUI person search methods.
* Dependencies:
* assumes the following files are in the given path
* /include/care_api_classes/class_person.php
* /include/care_api_classes/class_paginator.php
* /include/care_api_classes/class_globalconfig.php
* /include/core/inc_date_format_functions.php
*  Note this class should be instantiated only after a "$db" adodb  connector object  has been established by an adodb instance
* @author Elpidio Latorilla
* @version beta 2.0.1
* @copyright 2002,2003,2004,2005,2005 Elpidio Latorilla
* @package care_api
*/

$thisfile = basename($_SERVER['PHP_SELF']);

class GuiSearchPerson {

	# Default value for the maximum nr of rows per block displayed, define this to the value you wish
	# In normal cases the value is derived from the db table "care_config_global" using the "pagin_insurance_list_max_block_rows" element.
	var $max_block_rows =30 ;

	# Set to TRUE if you want to show the option to select  inclusion of the first name in universal searches
	# This would give the user a chance to shut the search for first names and makes the search faster, but the user has one element more to consider
	# If set to FALSE the option will be hidden and both last name and first names will be searched, resulting to slower search
	var $show_firstname_controller = TRUE;

	# Set to TRUE if you want the sql query to be displayed
	# Useful for debugging or optimizing the query
	var $show_sqlquery = FALSE;

	# Set to TRUE to automatically show data if result count is only 1
	var $auto_show_bynumeric = FALSE;
	var $auto_show_byalphanumeric = FALSE;

	# The language tables
	var $langfile = array( 'aufnahme.php', 'personell.php');

	# Initialize some flags
	var $toggle = 0;
	var $mode = '';


	# Set color values for the search mask
	# Default search mask background color
	var $searchmask_bgcolor='#f3f3f3';

	# Default block background color
	var $entry_block_bgcolor='#fff3f3';

	# Default border color
	var $entry_border_bgcolor='#66ee66';

	# Defaut body border color
	var $entry_body_bgcolor='#ffffff';

	# Search key buffer
	var $searchkey='';

	# Optional url parameter to append to target url
	var $targetappend ='';

	# The text holder in front of output block
	var $pretext='';

	# The text holder after the output block
	var $posttext='';

	# script parameters buffer
	var $script_vars = array();

	# Tipps tricks flag
	var $showtips = TRUE;

	var $closefile='main/startframe.php';
	var $thisfile ='' ;
	var $cancelfile = 'main/startframe.php';
	var $targetfile = '';
	var $searchfile = '';

	# smarty template
	var $smarty;

	# Flag for output or returning form data
	var $bReturnOnly = FALSE;

	/**
	* Constructor
	*/
	function __construct($target='',$filename='',$cancelfile=''){
		global $thisfile, $root_path;
		if(empty($filename)) $this->thisfile = $thisfile;
			else $this->thisfile = $filename;
		if(!empty($cancelfile)) $this->cancelfile = $cancelfile;
			else $this->cancelfile =$root_path.$this->cancelfile;
		if(!empty($target)){
			$this->targetfile = $target;
			$this->withtarget=TRUE;
		}
	}
	/**
	* Sets the target file of each listed item
	*/
	function setTargetFile($target){
		$this->targetfile = $target;
	}
	/**
	* Sets the file name of the script where this gui is  being displayed
	*/
	function setThisFile($target){
		$this->targetfile = $target;
	}
	/**
	* Sets the file name of the script to run when the search button is pressed
	*/
	function setSearchFile($target){
		$this->searchfile = $target;
	}
	/**
	* Sets the file name of the script to run when the cancel button is pressed
	*/
	function setCancelFile($target){
		$this->cancelfile = $target;
	}
	/**
	* Appends a string of url parameters to the target url
	*/
	function appendTargetUrl($str){
		$this->targetappend = $this->targetappend.$str;
	}
	/**
	* Sets the prompt text string
	*/
	function setPrompt($str){
		$this->prompt = $str;
	}
	/**
	* Displaying the GUI
	*/

	function display($skey=''){
		global 	$db, $searchkey, $root_path,  $firstname_too, $_POST, $_GET,
				$sid, $lang, $mode,$totalcount, $pgx, $odir, $oitem, $_SESSION,$theme_com_icon,
				$dbf_nodate,  $user_origin, $parent_admit, $status, $target, $origin;

		if (isset($filename)) {
			$filename = $filename ?? '';
			$this->thisfile = $filename;
		} else {
			$this->filename='';
		}
		$this->searchkey = $skey;
		$this->mode = $mode;

		if(empty($this->targetfile)){
			$withtarget = FALSE;
			$navcolspan = 5;
		}else{
			$withtarget = TRUE;
			$navcolspan = 6;
		}

		if(!empty($skey)) $searchkey = $skey;

		# Load the language tables
		$lang_tables =$this->langfile;
		include($root_path.'include/core/inc_load_lang_tables.php');

		# Initialize pages control variables
		if($mode=='paginate'){
			$searchkey=(($_SESSION['sess_searchkey_owner'] ?? '')==='gui_search_person')
				? ($_SESSION['sess_searchkey'] ?? '') : '';
		}else{
			# Reset paginator variables
			$pgx=0;
			$totalcount=0;
			$odir='';
			$oitem='';
		}

		# Create an array to hold the config values
		$GLOBAL_CONFIG=array();

		#Load and create paginator object
		include_once($root_path.'include/care_api_classes/class_paginator.php');
		$pagen=new Paginator($pgx,$this->thisfile,($_SESSION['sess_searchkey'] ?? ''),$root_path);

		include_once($root_path.'include/care_api_classes/class_globalconfig.php');
		$glob_obj=new GlobalConfig($GLOBAL_CONFIG);
		$glob_obj->getConfig('person_id_%');

		# Get the max nr of rows from global config
		$glob_obj->getConfig('pagin_person_search_max_block_rows');
		if(empty($GLOBAL_CONFIG['pagin_person_search_max_block_rows'])){
			# Last resort, use the default defined at the start of this page
			$pagen->setMaxCount($max_block_rows);
		}else{
			$pagen->setMaxCount($GLOBAL_CONFIG['pagin_person_search_max_block_rows']);
		}

		//$db->debug=true;

		if(!defined('SHOW_FIRSTNAME_CONTROLLER')) define('SHOW_FIRSTNAME_CONTROLLER',$this->show_firstname_controller);

		if(SHOW_FIRSTNAME_CONTROLLER){
			if(isset($_POST['firstname_too'])){
				if(($_POST['firstname_too'] ?? '')){
					$firstname_too=1;
				}elseif($mode=='paginate'&&isset($_GET['firstname_too']) && ($_GET['firstname_too'] ?? '')){
					$firstname_too=1;
				}
			}elseif($mode!='search'){
				$firstname_too=TRUE;
			}

		}
		if(($this->mode=='search' || $this->mode=='paginate') && !empty($searchkey)){

			# Translate *? wildcards
			$searchkey=strtr($searchkey,'*?','%_');

			include_once($root_path.'include/core/inc_date_format_functions.php');

			include_once($root_path.'include/care_api_classes/class_person.php');
			$person= new Person();

			# ORDER BY identifiers cannot be bound: allowlist, else none.
			if(!in_array($oitem ?? '',array('pid','sex','name_last','name_first','date_birth','addr_zip'),true)) $oitem='';
			$odir=strtoupper((string)($odir ?? ''));
			if(!in_array($odir,array('ASC','DESC'),true)) $odir='';
			$sql3='';
			if(!empty($oitem)) $sql3 =" ORDER BY $oitem $odir";

			//$sql='SELECT * FROM '.$dbtable.$sql2;

			if($mode=='paginate'){
				# Session-stored SQL only reused with its own params
				# and owner; mismatch invalidates it (no query).
				$sql_params=(($_SESSION['sess_searchkey_owner'] ?? '')==='gui_search_person'
					&& is_array($_SESSION['sess_searchkey_params'] ?? null))
					? $_SESSION['sess_searchkey_params'] : null;
				$fromwhere=($sql_params!==null) ? ($_SESSION['sess_searchkey'] ?? '') : '';
				if($fromwhere==='' || substr_count($fromwhere,'?')!==count($sql_params)){
					$fromwhere=''; $sql_params=array(); $ergebnis=false; $linecount=0;
				}else{
					$sql='SELECT pid, name_last, name_first, date_birth, addr_zip, sex, death_date, status FROM '.$fromwhere.$sql3;
					$ergebnis=$db->SelectLimit($sql,$pagen->MaxCount(),$pagen->BlockStartIndex(),$sql_params);
					$linecount=$ergebnis ? $ergebnis->RecordCount() : 0;
				}
			}else{
				$ergebnis=$person->SearchSelect($searchkey,$pagen->MaxCount(),$pagen->BlockStartIndex(),$oitem,$odir,$firstname_too);
				#Retrieve the sql fromwhere portion + its bound params
				$fromwhere=$person->buffer;
				$sql_params=$person->buffer_params;
				$_SESSION['sess_searchkey']=$fromwhere;
				$_SESSION['sess_searchkey_params']=$sql_params;
				$_SESSION['sess_searchkey_owner']='gui_search_person';
				$sql=$person->getLastQuery();
				$linecount=$person->LastRecordCount();
			}

			if($ergebnis){
				if($linecount==1){
					if(( $this->auto_show_bynumeric && $person->is_nr) || $this->auto_show_byalphanumeric  ){
						# SearchSelect returns rows array; paginate returns result object.
						$zeile=is_array($ergebnis) ? ($ergebnis[0] ?? array()) : $ergebnis->FetchRow();
						header("location:".care2x_safe_redirect($this->targetfile."?sid=".rawurlencode((string)$sid)."&lang=".rawurlencode((string)$lang)."&pid=".rawurlencode((string)$zeile['pid'])."&edit=1&status=".rawurlencode((string)$status)."&user_origin=".rawurlencode((string)$user_origin)."&noresize=1&mode=",$this->thisfile."?sid=".rawurlencode((string)$sid)."&lang=".rawurlencode((string)$lang)));
						exit;
					}
				}

				$pagen->setTotalBlockCount($linecount);

				# If more than one count all available
				if(isset($totalcount) && $totalcount){
					$pagen->setTotalDataCount($totalcount);
				}else{
					# Count total available data
					$sql='SELECT COUNT(pid) AS maxnr FROM '.$fromwhere;
					if($fromwhere!=='' && $result=$db->Execute($sql,$sql_params)){
						if ($result->RecordCount()) {
							$rescount=$result->FetchRow();
							$totalcount=$rescount['maxnr'];
						}
					}
					$pagen->setTotalDataCount($totalcount);
				}

				# Set the sort parameters
				$pagen->setSortItem($oitem);
				$pagen->setSortDirection($odir);
			}

		} else {
			$mode='';
		}

		$entry_block_bgcolor=$this->entry_block_bgcolor;
		$entry_border_bgcolor=$this->entry_border_bgcolor;
		$entry_body_bgcolor=$this->entry_body_bgcolor;
		$searchmask_bgcolor= $this->searchmask_bgcolor;


		##############  Here starts the html output

		# Start Smarty templating here
		# Create smarty object without initiliazing the GUI (2nd param = FALSE)

		include_once($root_path.'gui/smarty_template/smarty_care.class.php');
		$this->smarty = new smarty_care('common',FALSE);

		# Output any existing text before the search block
		if(!empty($this->pretext)) {
			$this->smarty->assign('sPretext',$this->pretext);
		} else {
			$this->smarty->assign('sPretext','');
		}
		$this->smarty->assign('LDSearchFound','');
		$this->smarty->assign('sPostText','');
		# Show tips and tricks link and the javascript
		if($this->showtips){
			ob_start();
				include_once($root_path.'include/core/inc_js_gethelp.php');
				$sTemp = ob_get_contents();
				$this->smarty->assign('sJSGetHelp',$sTemp);
			ob_end_clean();

			$this->smarty->assign('LDTipsTricks','<a href="javascript:gethelp(\'person_search_tips.php\')">'.$LDTipsTricks.'</a>');
		}

		#
		# Prepare the javascript validator
		#
		if(!isset($searchform_count) || !$searchform_count){
			$this->smarty->assign('sJSFormCheck','<script language="javascript">
			<!--
				function chkSearch(d){
					if((d.searchkey.value=="") || (d.searchkey.value==" ")){
						d.searchkey.focus();
						return false;
					}else	{
						return true;
					}
				}
			// -->
			</script>');
		}

		#
		# Prepare the search file
		#
		if(empty($this->searchfile)) $search_script = $this->thisfile;
			else $search_script = $this->searchfile;

		#
		# Prepare the form params
		#
		$sTemp = 'method="post" name="searchform';
		if(isset($searchform_count)) $sTemp = $sTemp."_".(int)$searchform_count;
		$sTemp = $sTemp.'" onSubmit="return chkSearch(this)"';
		 if(isset($search_script) && $search_script!='') $sTemp = $sTemp.' action="'.care2x_h($search_script).'"';
		$this->smarty->assign('sFormParams',$sTemp);

		if(empty($this->prompt)) $searchprompt=$LDEntryPrompt;
			else $searchprompt=$this->prompt;
		//$searchprompt=$LDEnterEmployeeSearchKey;
		$this->smarty->assign('searchprompt',$searchprompt);

		#
		# Prepare the checkbox input
		#
		if(defined('SHOW_FIRSTNAME_CONTROLLER')&&SHOW_FIRSTNAME_CONTROLLER){
			if(isset($firstname_too) && $firstname_too) $sTemp= 'checked';
			$this->smarty->assign('sCheckBoxFirstName','<input type="checkbox" name="firstname_too" '.$sTemp.'>');
			$this->smarty->assign('LDIncludeFirstName',$LDIncludeFirstName);
		}

		#
		# Prepare the hidden inputs
		#
		if (!isset($noresize)) $noresize='';
		if (!isset($user_origin)) $user_origin='';
		if (!isset($origin)) $origin='';
		if (!isset($retpath)) $retpath='';
		if (!isset($aux1)) $aux1='';
		if (!isset($ipath)) $ipath='';
		$this->smarty->assign('sHiddenInputs',createCssSubmitButton($LDSearch).'
				<input type="hidden" name="sid" value="'.$sid.'">
				<input type="hidden" name="lang" value="'.$lang.'">
				<input type="hidden" name="noresize" value="'.care2x_h($noresize).'">
				<input type="hidden" name="target" value="'.care2x_h($target).'">
				<input type="hidden" name="user_origin" value="'.care2x_h($user_origin).'">
				<input type="hidden" name="origin" value="'.care2x_h($origin).'">
				<input type="hidden" name="retpath" value="'.care2x_h($retpath).'">
				<input type="hidden" name="aux1" value="'.care2x_h($aux1).'">
				<input type="hidden" name="ipath" value="'.care2x_h($ipath).'">
				<input type="hidden" name="mode" value="search">');

		$this->smarty->assign('sCancelButton',createCssButton($LDCancel,$this->cancelfile.URL_APPEND,array('title'=>$LDCancel)));

		//include($root_path.'include/core/inc_patient_searchmask.php');
		#
		# Create append data for previous and next page links
		#
		$this->targetappend.="&firstname_too=".rawurlencode((string)($firstname_too ?? ''))."&origin=".rawurlencode((string)($origin ?? ''));

		//echo $mode;
		if($parent_admit) $bgimg='tableHeaderbg3.gif';
			else $bgimg='tableHeader_gr.gif';
		$tbg= 'background="'.$root_path.'gui/img/common/'.$theme_com_icon.'/'.$bgimg.'"';

		if($mode=='search'||$mode=='paginate'){
			if ($linecount) $this->smarty->assign('LDSearchFound',str_replace("~nr~",$totalcount,$LDSearchFound).' '.$LDShowing.' '.$pagen->BlockStartNr().' '.$LDTo.' '.$pagen->BlockEndNr().'.');
				else $this->smarty->assign('LDSearchFound',str_replace('~nr~','0',$LDSearchFound));
		}

		if (isset($linecount)){

			$this->smarty->assign('bShowResult',TRUE);
			$this->smarty->assign('sHiddenBarcode','');

			$img_male=createComIcon($root_path,'spm.gif','0');
			$img_female=createComIcon($root_path,'spf.gif','0');

			$this->smarty->assign('LDRegistryNr',$pagen->makeSortLink($LDRegistryNr,'pid',$oitem,$odir,$this->targetappend));
			$this->smarty->assign('LDSex',$pagen->makeSortLink($LDSex,'sex',$oitem,$odir,$this->targetappend));
			$this->smarty->assign('LDLastName',$pagen->makeSortLink($LDLastName,'name_last',$oitem,$odir,$this->targetappend));
			$this->smarty->assign('LDFirstName',$pagen->makeSortLink($LDFirstName,'name_first',$oitem,$odir,$this->targetappend));
			$this->smarty->assign('LDBday',$pagen->makeSortLink($LDBday,'date_birth',$oitem,$odir,$this->targetappend));
			$this->smarty->assign('LDZipCode',$pagen->makeSortLink($LDZipCode,'addr_zip',$oitem,$odir,$this->targetappend));

			if(!empty($this->targetfile)){
				$this->smarty->assign('LDOptions',$LDOptions);
			}

			#
			# Generate the resulting list rows using the reg_search_list_row.tpl template
			#
			$sTemp = '';
			$toggle=0;
			if (is_array($ergebnis)) {
				foreach ($ergebnis as $zeile) {


				if($zeile['status']=='' || $zeile['status']=='normal'){

					$this->smarty->assign('toggle',$toggle);
					$toggle = !$toggle;

					$this->smarty->assign('sRegistryNr',(int)$zeile['pid']);

					switch(strtolower($zeile['sex'])){
						case 'f': $this->smarty->assign('sSex','<img '.$img_female.'>'); break;
						case 'm': $this->smarty->assign('sSex','<img '.$img_male.'>'); break;
						default: $this->smarty->assign('sSex','&nbsp;'); break;
					}
					$this->smarty->assign('sLastName',care2x_h(ucfirst((string)$zeile['name_last'])));
					$this->smarty->assign('sFirstName',care2x_h(ucfirst((string)$zeile['name_first'])));
					#
					# If person is dead show a black cross
					#
					if($zeile['death_date']&&$zeile['death_date']!=$dbf_nodate) $this->smarty->assign('sCrossIcon','<img '.createComIcon($root_path,'blackcross_sm.gif','0','absmiddle').'>');
						else $this->smarty->assign('sCrossIcon','');

					$this->smarty->assign('sBday',care2x_h(formatDate2Local($zeile['date_birth'],$date_format)));

					$this->smarty->assign('sZipCode',care2x_h($zeile['addr_zip']));

					}

					if($withtarget){

						$sTarget = "<a href=\"".care2x_h($this->targetfile).URL_APPEND."&pid=".(int)$zeile['pid']."&edit=1&status=".rawurlencode((string)$status)."&target=".rawurlencode((string)$target)."&user_origin=".rawurlencode((string)$user_origin)."&noresize=1&mode=\">";
						$sTarget=$sTarget.''.createCssButton(care2xLangLabel($root_path,$lang,'actions','LDOk','OK'),'',array('title'=>($LDShowDetails ?? ''))).'</a>';
						$this->smarty->assign('sOptions',$sTarget);
					}
					if(!file_exists($root_path.'cache/barcodes/pn_'.$zeile['pid'].'.png')){
						$this->smarty->assign('sHiddenBarcode',"<img src='".$root_path."classes/barcode/image.php?code=".(int)$zeile['pid']."&style=68&type=I25&width=180&height=50&xres=2&font=5&label=2' border=0 width=0 height=0>");
					}
					#
					# Generate the row in buffer and append as string
					#
					ob_start();
						$this->smarty->display('registration_admission/reg_search_list_row.tpl');
						$sTemp = $sTemp.ob_get_contents();
					ob_end_clean();
				}
			}
			#
			# Assign the rows string to template
			#
			$this->smarty->assign('sResultListRows',$sTemp);

			$this->smarty->assign('sPreviousPage',$pagen->makePrevLink($LDPrevious,$this->targetappend));
			$this->smarty->assign('sNextPage',$pagen->makeNextLink($LDNext,$this->targetappend));
		} else {
			$this->smarty->assign('bShowResult',FALSE);
		}
		#
		# Add eventual appending text block
		#
		if(!empty($this->posttext)) $this->smarty->assign('sPostText',$this->posttext);

		#
		# Displays the search page
		#
		if($this->bReturnOnly){
			ob_start();
				$this->smarty->display('registration_admission/reg_search_main.tpl');
				$sTemp=ob_get_contents();
			ob_end_clean();
			return $sTemp;
		}else{
			# show Template
			$this->smarty->display('registration_admission/reg_search_main.tpl');
		}
	} // end of function display()

	/**
	* Generates the search page contents but will not output it. Instead it will buffer the output and return it as a string.
	*/
	function create($skey=''){
		$this->bReturnOnly = TRUE;
		return $this->display($skey);
	}
} // end of class
?>
