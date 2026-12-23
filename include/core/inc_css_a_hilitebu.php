<?php

if(isset($cfg['css']) && !empty($cfg['css']) && file_exists($root_path.'gui/css/themes/'.$cfg['css'])){
	$sCssFile =$root_path.'gui/css/themes/'.$cfg['css'];
}else{
	$sCssFile=$root_path.'gui/css/themes/default/default.css';
}

echo '<link rel="stylesheet" href="'.$sCssFile.'" type="text/css">';
echo '<link rel="stylesheet" href="'.$root_path.'gui/css/care2x-buttons.css" type="text/css">';
/* Central stylesheet (Stage A): loaded last. Its legacy base rules are in
   @layer care2x.base, so the selected theme above still wins; tokens,
   buttons and menu components are controlled from gui/css/care2x.css. */
$care2xCssV=@filemtime($root_path.'gui/css/care2x.css');
echo '<link rel="stylesheet" href="'.$root_path.'gui/css/care2x.css'.($care2xCssV?'?v='.$care2xCssV:'').'" type="text/css">';

/* $cfg colors as central token overrides (hex only; anything else keeps
   the token default in care2x.css). Legacy A:link rules below unchanged. */
$care2xCfgTokens=array(
	'--c2x-link'=>'body_txtcolor',
	'--c2x-link-hover'=>'body_hover',
	'--c2x-link-active'=>'body_alink',
	'--c2x-bg'=>'body_bgcolor',
	'--c2x-idx-bg'=>'idx_bgcolor',
	'--c2x-idx-text'=>'idx_txtcolor',
	'--c2x-idx-hover'=>'idx_hover',
	'--c2x-idx-active'=>'idx_alink',
	'--c2x-top-bg'=>'top_bgcolor',
	'--c2x-top-text'=>'top_txtcolor',
	'--c2x-bot-bg'=>'bot_bgcolor',
);
$care2xTokenCss='';
foreach($care2xCfgTokens as $care2xToken=>$care2xCfgKey){
	if(isset($cfg[$care2xCfgKey]) && preg_match('/^#[0-9a-fA-F]{3,8}$/',trim((string)$cfg[$care2xCfgKey]))){
		$care2xTokenCss.=$care2xToken.':'.trim((string)$cfg[$care2xCfgKey]).';';
	}
}
if($care2xTokenCss!==''){
	echo '<style>:root{'.$care2xTokenCss.'}</style>';
}

/* Right-frame card (2026-12-23): desktop image token + CONTENTS
   detection. Every helper call is function_exists-guarded: an older
   inc_desktop_image.php on an install (missing
   care2x_desktop_image_size) must never fatal a page again — that
   mismatch white-paged the iMac on 2026-12-23. The updated helper
   also ships in the same package. */
$care2xDesktopUrl=$root_path.'gui/img/desktop/landing_monterey.webp';
$care2xDesktopW=1920; $care2xDesktopH=1080;
if(file_exists($root_path.'include/core/inc_desktop_image.php')){
	require_once($root_path.'include/core/inc_desktop_image.php');
	if(function_exists('care2x_desktop_image_url')){
		$care2xDesktopUrl=care2x_desktop_image_url($root_path,isset($cfg)?$cfg:array());
	}
	if(function_exists('care2x_desktop_image_size')){
		list($care2xDesktopW,$care2xDesktopH)=care2x_desktop_image_size($root_path,isset($cfg)?$cfg:array());
	}
}
$care2xDesktopUrl=str_replace(array('\\','"',"'",'(',')'),'',$care2xDesktopUrl);
echo '<style>html.care2x-contents{background-image:url('.$care2xDesktopUrl.')}</style>';
echo '<script>(function(){'
	.'if(window.__care2xCard||window.name!=="CONTENTS")return;'
	.'window.__care2xCard=1;'
	.'document.documentElement.className+=" care2x-contents";'
	.'var iw='.(int)$care2xDesktopW.',ih='.(int)$care2xDesktopH.';'
	.'function bg(){try{'
	.'var W=window.top.innerWidth,H=window.top.innerHeight;if(!W||!H)return;'
	.'var s=Math.max(W/iw,H/ih),bw=iw*s,bh=ih*s;'
	.'var r=window.frameElement?window.frameElement.getBoundingClientRect():{left:0,top:0,width:window.innerWidth};'
	.'if(!r.width||r.left>=W)return;'
	.'var el=document.documentElement;'
	.'el.style.backgroundSize=bw+"px "+bh+"px";'
	.'el.style.backgroundPosition=((W-bw)/2-r.left)+"px "+((H-bh)/2-r.top)+"px";'
	.'}catch(e){}}'
	.'document.addEventListener("DOMContentLoaded",bg);'
	.'window.addEventListener("load",bg);window.addEventListener("resize",bg);'
	.'try{window.top.addEventListener("resize",bg);}catch(e){}'
	.'if(window.requestAnimationFrame)requestAnimationFrame(bg);'
	.'setTimeout(bg,50);setTimeout(bg,250);'
	.'})();</script>';

if(!empty($cfg['dhtml'])){

echo '
<STYLE TYPE="text/css">
A:link  {color: '.$cfg['body_txtcolor'].';}
A:hover {color: '.$cfg['body_hover'].';}
A:active {color: '.$cfg['body_alink'].';}
A:visited {color: '.$cfg['body_txtcolor'].';}
A:visited:active {color: '.$cfg['body_alink'].';}
A:visited:hover {color: '.$cfg['body_hover'].';}
</style>';
}
?>

<script language="JavaScript">
<!--
function popPic(pid,nm){

 if(pid!="") regpicwindow = window.open("<?php echo $root_path ?>main/pop_reg_pic.php<?php echo URL_REDIRECT_APPEND ?>&pid="+pid+"&nm="+nm,"regpicwin","toolbar=no,scrollbars,width=180,height=250");

}
// -->
</script>
