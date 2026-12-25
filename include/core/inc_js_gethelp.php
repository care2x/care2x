<script language="javascript" src="<?php echo $root_path; ?>js/care2x-help-modal.js?v=<?php echo @filemtime($root_path.'js/care2x-help-modal.js'); ?>"></script>
<script language="javascript" >
<!-- 
function gethelp(x,s,x1,x2,x3,x4)
{
	if (!x) x="";
	urlholder="<?php echo $root_path; ?>main/help-router.php<?php echo URL_REDIRECT_APPEND ?>&helpidx="+x+"&src="+s+"&x1="+x1+"&x2="+x2+"&x3="+x3+"&x4="+x4;
	if(window.care2xOpenHelpModal){care2xOpenHelpModal(urlholder);}else{var _hs=document.createElement('script');_hs.src=(urlholder.indexOf('main/help-router.php')>=0)?urlholder.replace(/main\/help-router\.php.*/,'js/care2x-help-modal.js'):urlholder.replace(/help-router\.php.*/,'../js/care2x-help-modal.js');_hs.onload=function(){care2xOpenHelpModal(urlholder);};_hs.onerror=function(){window.open(urlholder,"helpwin","width=790,height=540,menubar=no,resizable=yes,scrollbars=yes");};document.head.appendChild(_hs);}
}
// -->
</script> 
