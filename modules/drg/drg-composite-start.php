<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);
/*
CARE2X Integrated Information System Deployment 2.1 - 2004-10-02 for Hospitals and Health Care Organizations and Services
Copyright (C) 2002,2003,2004,2005  Elpidio Latorilla & Intellin.org

GNU GPL. For details read file "copy_notice.txt".
*/
define('LANG_FILE','drg.php');

require_once('drg_inc_local_user.php');

require_once($root_path.'include/core/inc_front_chain_lang.php');
/* Load the date formatter */
require_once($root_path.'include/core/inc_date_format_functions.php');
?>
<!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 3.0//EN" "html.dtd">
<?php html_rtl($lang); ?>
<HEAD>
 <TITLE>
 <?php
 	if(!empty($ln) && !empty($fn)) echo "$ln, $fn";
	if(!empty($bd)) echo formatDate2Local($bd,$date_format);
	echo " - $pn";
	if($opnr) echo" - OP# $opnr";
	$targetbuf="$sid&lang=$lang&pn=$pn&ln=$ln&fn=$fn&bd=$bd&opnr=$opnr&group_nr=$group_nr&dept_nr=$dept_nr&edit=$edit&is_discharged=$is_discharged&oprm=$oprm&y=$y&m=$m&d=$d&display=$display&newsave=$newsave";
?>

</TITLE>
<?php require($root_path.'include/core/inc_css_a_hilitebu.php'); ?>
<style>
/* DRG composite layout (2026-12-25): was a frameset rows="130,*"
   with a nested rows="52%,*", so in the full-height modal each
   section frame was half the remaining height and the ICD/OPS
   tables started mid/bottom screen with empty frame space.
   Stacked iframes in a full-height flex column instead: INTERN
   hugs its content (JS fit below, capped so a long intern list
   scrolls inside its own section), ICD and OPS split the
   remaining modal height equally (flex:1 1 0, min-height so
   they never collapse on short screens; the composite body
   scrolls if the minimums overflow). Their cards fill the
   section height (body.care2x-drg-fill in gui/css/care2x.css)
   and scroll internally on long lists. Iframe names
   INTERN/ICD/OPS are kept: window.parent.ICD / .OPS named
   access still works. Height chain: charts dialog (100vh-24)
   -> wrap flex column height:100% -> frame flex:1 min-height:0
   -> this html/body height:100% -> flex sections. */
html{height:100%}
html>body.care2x-drg-composite{height:100%;margin:0!important;padding:8px;box-sizing:border-box;background:transparent;display:flex;flex-direction:column;gap:8px;overflow:auto}
iframe.care2x-drg-section{display:block;width:100%;border:none;margin:0;background:transparent}
iframe.care2x-drg-section-intern{flex:0 1 auto;max-height:45%}
iframe.care2x-drg-section-fill{flex:1 1 0;min-height:140px}
</style>
<script language="javascript">
function care2xDrgMark(f){
	try{
		var d=f.contentDocument;
		if(!d||!d.body) return null;
		/* Composite embedded in the charts modal: modal X replaces
		   the in-page Close. Popup fallback (composite is top)
		   keeps its Close button. */
		if(window.parent!==window) d.documentElement.classList.add('care2x-in-modal');
		return d;
	}catch(e){return null;}
}
function care2xDrgFit(f){
	/* Only INTERN hugs content; ICD/OPS height comes from flex,
	   fitting them to scrollHeight would fight the fill layout.
	   A blank INTERN document (e.g. a fatal in drg-ops-intern.php
	   before any HTML, as happened 2026-12-25) must collapse
	   entirely: the old fit measured scrollHeight of the empty
	   doc, got 0/viewport height, and left the initial inline
	   height reserving a big empty slot above the ICD card. */
	var d=care2xDrgMark(f);
	if(!d) return;
	var card=d.querySelector?d.querySelector('.care2x-drg-card'):null;
	var text=(d.body.textContent||'').replace(/\s+/g,'');
	if(!card&&!text){f.style.display='none';return;}
	f.style.display='';
	/* Measure the form's real bottom edge (patient line + card),
	   not scrollHeight, which is inflated to the iframe viewport
	   for short content and would never shrink the section. */
	var el=(d.forms&&d.forms[0])||card||d.body;
	var h=0;
	if(el.getBoundingClientRect) h=Math.ceil(el.getBoundingClientRect().bottom);
	if(!h) h=Math.max(d.body.scrollHeight,d.body.offsetHeight);
	if(h) f.style.height=(h+2)+'px';
}
function care2xDrgSectionLoaded(f){
	if(f.name!=='INTERN'){care2xDrgMark(f);return;}
	care2xDrgFit(f);
	try{
		if(window.ResizeObserver&&f.contentDocument&&f.contentDocument.body){
			new ResizeObserver(function(){care2xDrgFit(f);}).observe(f.contentDocument.body);
		}
	}catch(e){}
	setTimeout(function(){care2xDrgFit(f);},50);
	setTimeout(function(){care2xDrgFit(f);},250);
}
</script>
</HEAD>
<BODY class="care2x-drg-composite" onLoad="if(window.focus) window.focus();">
<iframe class="care2x-drg-section care2x-drg-section-intern" name="INTERN" title="DRG internal" style="height:190px" scrolling="auto" onload="care2xDrgSectionLoaded(this)" src="drg-ops-intern.php?sid=<?php echo $targetbuf ?>"></iframe>
<iframe class="care2x-drg-section care2x-drg-section-fill" name="ICD" title="ICD-10" scrolling="auto" onload="care2xDrgSectionLoaded(this)" src="drg-icd10.php?sid=<?php echo $targetbuf ?>"></iframe>
<iframe class="care2x-drg-section care2x-drg-section-fill" name="OPS" title="OPS" scrolling="auto" onload="care2xDrgSectionLoaded(this)" src="drg-ops301.php?sid=<?php echo $targetbuf ?>"></iframe>
</BODY>
</HTML>
