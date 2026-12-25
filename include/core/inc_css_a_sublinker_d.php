<?php
/* Menu-frame link colors from $cfg idx_* (unchanged), plus the same
   values as central CSS tokens for gui/css/care2x.css consumers. */
$care2xIdxTokens=array(
	'--c2x-idx-bg'=>'idx_bgcolor',
	'--c2x-idx-text'=>'idx_txtcolor',
	'--c2x-idx-hover'=>'idx_hover',
	'--c2x-idx-active'=>'idx_alink',
);
$care2xIdxCss='';
foreach($care2xIdxTokens as $care2xToken=>$care2xCfgKey){
	if(isset($cfg[$care2xCfgKey]) && preg_match('/^#[0-9a-fA-F]{3,8}$/',trim((string)$cfg[$care2xCfgKey]))){
		$care2xIdxCss.=$care2xToken.':'.trim((string)$cfg[$care2xCfgKey]).';';
	}
}
if($care2xIdxCss!==''){
	print '<style>:root{'.$care2xIdxCss.'}</style>';
}

if(!empty($cfg['dhtml']))
{ print'
	<STYLE TYPE="text/css">
	A:link  {text-decoration: none; color: '.$cfg['idx_txtcolor'].';}
	A:hover {text-decoration: underline; color: '.$cfg['idx_hover'].';}
	A:active {text-decoration: none; color: '.$cfg['idx_alink'].';}
	A:visited {text-decoration: none; color: '.$cfg['idx_txtcolor'].';}
	A:visited:active {text-decoration: none; color: '.$cfg['idx_alink'].';}
	A:visited:hover {text-decoration: underline; color: '.$cfg['idx_hover'].';}
	</style>';

}

?>
