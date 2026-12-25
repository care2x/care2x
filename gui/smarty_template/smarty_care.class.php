<?php
/**
* SETUP Smarty for CARE2X
*
* SMARTY.PHP
* 19.12.2003 Thomas Wiedmann
* Converted to smarty_care.class.php by Elpidio Latorilla 2003-12-25
* For global smarty template class
*/

/**
* LOAD Smarty Library
* Composer Smarty 5 preferred, bundled 3.1.40 fallback
* (see include/core/inc_smarty_loader.php).
*/
require_once (dirname(__DIR__, 2).'/include/core/inc_smarty_loader.php');

class smarty_care extends Care2xSmartyBase {

	var $bInitGUI = TRUE;
	var $bShowCopyright = TRUE;
	var $bLoadJS = TRUE;
	var $templatedir;

	#Set the default template, change this to the desired default template
	var $default_template='default';

	var $sDocRoot;
	var $templateCache;

	var $root_path;
	var $LDCloseAlt;
	var $cfg;
	var $lang;
	var $pgt;

	var $debug;

	/**
	* Constructor
	*
	* @param string modulname ==  cache directory /modules/$dirname
	* @param boolean Initialize GUI (default TRUE)
	* @param boolean Show copyright footer (default TRUE)
	* @param boolean Load standard Javascript code (default TRUE)
	*/
	function __construct ($dirname, $bInit = TRUE, $bShowCopy = TRUE, $bLoadJS = TRUE) {

 		global $root_path, $templatedir, $default_template, $sDocRoot, $LDCloseAlt, $cfg, $lang, $pgt, $GLOBAL_CONFIG;

//		$this->smarty();
		parent::__construct();
		# Plain-data escaping modifier (security Stage 5): {{$var|h}}.
		# Autoescape (escape_html) stays OFF: most template variables
		# are intentional HTML fragments (s*/pb*) or LD labels, so
		# escaping is opt-in per plain-data variable. care2x_h() is
		# loaded by inc_environment_global.php; require it here too
		# in case a page builds smarty_care without that bootstrap.
		require_once($root_path.'include/core/inc_escape.php');
		$this->registerPlugin('modifier','h','care2x_h');
		# Templates reference many optional variables; on PHP 8 each
		# unassigned one warns. Suppress warnings inside templates only
		# (real PHP warnings outside templates still show).
		if (method_exists($this,'setErrorReporting')) $this->setErrorReporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED);
		else $this->error_reporting = E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED;
		$this->root_path = $root_path;

		# Set the root path
		$this->assign('root_path',$root_path);

		# Defaults for optional template variables (pages may override)
		$this->assign('bHideTitleBar',FALSE);
		$this->assign('sTitleImage','');
		$this->assign('Subtitle','');
		$this->assign('sToolbarTitle','');
		$this->assign('pbAux1',FALSE);
		$this->assign('pbAux2',FALSE);
		$this->assign('pbBack',FALSE);
		$this->assign('pbHelp',FALSE);
		$this->assign('breakfile','');
		$this->assign('sCloseTarget','');
		$this->assign('sMainBlockIncludeFile','');
		$this->assign('sMainFrameBlockData','');

		# Path to the smarty care templates and classes
		$this->sDocRoot = $root_path.'gui/smarty_template';
		# Path to the template cache
		$this->templateCache = $root_path.'cache/templates_c';

		# Set the template
		# First check if the user config template is available
		if(isset($cfg['template_smarty'])&&!empty($cfg['template_smarty'])){
			$this->templatedir=$cfg['template_smarty'];
		}else{
			# Else get try to get the global config template
			if(!isset($GLOBAL_CONFIG)||!is_array($GLOBAL_CONFIG)) $GLOBAL_CONFIG=array();

			# create global config object
			if(!isset($GLOBAL_CONFIG['template_smarty'])){
				include_once($root_path.'include/care_api_classes/class_globalconfig.php');
				$gc= new GlobalConfig($GLOBAL_CONFIG);
				# Get the global template config
				$gc->getConfig('template_smarty');
			}

			# If the global config template is not available, use hard coded template theme
			if(!isset($GLOBAL_CONFIG['template_smarty'])||empty($GLOBAL_CONFIG['template_smarty'])){
				$template_theme = $template_theme ?? '';
				if(!empty($template_theme)) $this->templatedir=$template_theme; // use this theme if the global item is not available
					 else $this->templatedir = $this->default_template;
			}else{
				$this->templatedir=$GLOBAL_CONFIG['template_smarty'];
			}
		}

		# Set the flags
		$this->bInitGUI = $bInit;
		$this->bShowCopyright = $bShowCopy;
		$this->bLoadJS = $bLoadJS;

		$this->LDCloseAlt = $LDCloseAlt;
		$this->cfg = $cfg;
		$this->lang = $lang;
		$this->pgt = $pgt;

		# Another check if the working directory is really inside the template theme.
		# If not, use default template theme.

		# Smarty 5 compiled templates are incompatible with the
		# Smarty 3 cache, so Composer mode compiles into its own
		# directory; fallback mode keeps the legacy directory.
		$compileBase = $this->templateCache.(defined('CARE2X_SMARTY_COMPOSER') && CARE2X_SMARTY_COMPOSER ? '/smarty5' : '');
		if(file_exists($this->sDocRoot."/templates/$this->templatedir/$dirname/.")){
			$templateDir = $this->sDocRoot."/templates/$this->templatedir";
			$compileDir = $compileBase."/$this->templatedir";
		}else{
			$templateDir = $this->sDocRoot."/templates/$this->default_template";
			$compileDir = $compileBase."/$this->default_template";
		}
		foreach (array($compileDir, $this->templateCache.'/cache') as $dir) {
			if (!is_dir($dir)) @mkdir($dir, 0775, true);
		}
		if (method_exists($this,'setTemplateDir')) {
			$this->setTemplateDir($templateDir);
			$this->setCompileDir($compileDir);
			$this->setConfigDir($this->sDocRoot.'/configs');
			$this->setCacheDir($this->templateCache.'/cache');
		} else {
			$this->template_dir = $templateDir;
			$this->compile_dir = $compileDir;
			$this->config_dir = $this->sDocRoot.'/configs';
			$this->cache_dir = $this->templateCache.'/cache';
		}

		# For temporary debugging
/*		 if(0){
			echo  $this->template_dir."<p>";
			echo  $this->compile_dir."<p>";
			echo  $this->config_dir."<p>";
			echo  $this->cache_dir."<p>";
		 }
		/***/
		/* global configs
		*/

		$this->debug = false;
		if (method_exists($this,'setDebugging')) $this->setDebugging(false);
		// $this->caching = true;

		/**
		* Smarty delimiters
		*/
		if (method_exists($this,'setLeftDelimiter')) {
			$this->setLeftDelimiter('{{');
			$this->setRightDelimiter('}}');
		} else {
			$this->left_delimiter = '{{';
			$this->right_delimiter = '}}';
		}

		# Now assign standard GUI elements if bInitGUI flag is set to TRUE (default is TRUE)

		if($this->bInitGUI){
			$this->InitializeGUI();
		}
	} // end of constructor

	function InitializeGUI(){
 		global $root_path, $lang, $cfg;

		if(empty($root_path)) $root_path = $this->root_path;
		if(empty($lang)) $lang = $this->lang;

		# HEAD META definition

		$this->assign('setCharSet',setCharSet());

		# collect JavaScript for Smarty. By default collect the help javascript and css stylesheets

		$sTemp = '';
		if($this->bLoadJS){
			ob_start();
				include($this->root_path.'include/core/inc_js_gethelp.php');
				include($this->root_path.'include/core/inc_css_a_hilitebu.php');
				$sTemp = ob_get_contents();
			ob_end_clean();
		}

		$this->assign('JavaScript',$sTemp);

		# Added for the html tag direction
		$this->assign('HTMLtag',html_ret_rtl($this->lang));

		# Set colors
		$this->assign('top_txtcolor',care2x_h($this->cfg['top_txtcolor'] ?? ''));
		$this->assign('top_bgcolor',care2x_h($this->cfg['top_bgcolor'] ?? ''));
		$this->assign('body_bgcolor',care2x_h($this->cfg['body_bgcolor'] ?? ''));
		$this->assign('body_txtcolor',care2x_h($this->cfg['body_txtcolor'] ?? ''));
		$this->assign('bot_bgcolor',care2x_h($this->cfg['bot_bgcolor'] ?? ''));

		# Set title bar buttons (Back/Help/Close are CSS capsules with
		# translated text; variable names kept for template compatibility)
		$LDHelp='Help'; $LDClose='Close';
		$sHelpLangFile=$this->root_path.'language/'.$lang.'/lang_'.$lang.'_help.php';
		if(file_exists($sHelpLangFile)) include($sHelpLangFile);
		$LDBack=care2xLangLabel($this->root_path,$lang,'actions','LDBack','Back');
		$this->assign('gifBack2','<span class="care2x-btn care2x-btn-titlebar">'.htmlspecialchars($LDBack,ENT_QUOTES,'UTF-8',false).'</span>' );
		$this->assign('gifHilfeR','<span class="care2x-btn care2x-btn-titlebar">'.htmlspecialchars($LDHelp,ENT_QUOTES,'UTF-8',false).'</span>' );
		$this->assign('gifClose2','<span class="care2x-btn care2x-btn-titlebar">'.htmlspecialchars($LDClose,ENT_QUOTES,'UTF-8',false).'</span>' );
		$this->assign('LDCloseAlt',$this->LDCloseAlt );

		# Set default href of the title bar buttons
		# By default, the back button uses the javascript
		$this->assign('pbBack','javascript:window.history.back()');

		# By default the help button points to the main help window
		$this->assign('pbHelp',"javascript:gethelp()");

		# By default the break/close button points to the main startframe
		$this->assign('breakfile',$this->root_path.'main/landing.php'.URL_APPEND);


		# By default the toolbar title is empty
		//$this->assign('sToolbarTitle','');

		# By default the window title is Care2x
		 $this->assign('title','SIIS');

		# For the dhtml effects

		if($this->cfg['dhtml']) {

			# Overload css  document body attributes

			$this->assign('bgcolor','bgcolor="'.care2x_h($this->cfg['body_bgcolor'] ?? '').'"');
			$this->assign('dhtml','class="fadedOut"');
			$this->assign('sLinkColors','link="'.care2x_h($this->cfg['idx_txtcolor'] ?? '').'" alink="'.care2x_h($this->cfg['body_alink'] ?? '').'" vlink="'.care2x_h($this->cfg['idx_txtcolor'] ?? '').'"');
		}

		# Show Copyright

		if($this->bShowCopyright){
			$this->assign('sCopyright',$this->Copyright());
			$this->assign('sPageTime',$this->Pagetime());
		}
	}

	function Copyright(){
		global $root_path, $lang;

		if(empty($root_path)) $root_path = $this->root_path;
		if(empty($lang)) $lang = $this->lang;

		ob_start();
			$sTempFile=$this->root_path.'language/'.$this->lang.'/'.$this->lang.'_copyrite.php';
			if(file_exists($sTempFile)) include($sTempFile);
			else include($this->root_path.'language/sq/sq_copyrite.php');
			$sTemp = ob_get_contents();
		ob_end_clean();
		return "<div class=\"copyright\">$sTemp</div>";
	}

	function PageTime(){
		//global $pgt;
		ob_start();
			if(defined('USE_PAGE_GEN_TIME')&&USE_PAGE_GEN_TIME){
				$this->pgt->ende();
				$this->pgt->ausgabe();
			}
			$sTemp = ob_get_contents();
		ob_end_clean();
		return $sTemp;
	}

} // end class

?>
