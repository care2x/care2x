<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
define('LANG_FILE','stdpass.php');
define('NO_2LEVEL_CHK',1);
require_once($root_path.'include/core/inc_front_chain_lang.php');
?>

<?php html_rtl($lang); ?>
<HEAD>
<?php echo setCharSet(); ?>
<TITLE></TITLE>
<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>
</head>
<BODY class="care2x-login-page">
	<div class="care2x-login-wrap">
		<div class="care2x-login-card care2x-logout-card">
			<p class="care2x-logout-prompt"><?php echo htmlspecialchars($LDLogoutConfirm, ENT_QUOTES, 'UTF-8') ?></p>
			<form name="okbut" class="care2x-logout-buttons" action="logout.php">
				<input type="hidden" name="sid" value="<?php echo htmlspecialchars($sid, ENT_QUOTES, 'UTF-8') ?>">
				<input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>">
				<input type="hidden" name="logout" value="1">
				<input type="submit" class="care2x-btn" value="<?php echo htmlspecialchars($LDLogout, ENT_QUOTES, 'UTF-8') ?>">
				<input type="button" class="care2x-btn" value="<?php echo htmlspecialchars($LDCancel, ENT_QUOTES, 'UTF-8') ?>" onClick="javascript:window.history.back()">
			</form>
		</div>
	</div>
</BODY>
</HTML>
