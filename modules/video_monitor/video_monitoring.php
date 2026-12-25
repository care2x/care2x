<?php
require('./roots.php');
require($root_path.'include/core/inc_environment_global.php');
error_reporting($ErrorLevel);

define('LANG_FILE','specials.php');
define('NO_2LEVEL_CHK',1);

require_once($root_path.'include/core/inc_front_chain_lang.php');
$breakfile=$root_path.'main/spediens.php?sid='.$sid.'&lang='.$lang;
require($root_path.'global_conf/inc_remoteservers_conf.php');

/**
 * Video security monitor.
 *
 * Cameras are configured in global_conf/inc_remoteservers_conf.php
 * as $video_cameras: a list of array('name'=>..., 'url'=>..., 'type'=>...)
 * where type is:
 *   'snapshot' - JPEG snapshot URL, refreshed every few seconds
 *                (most IP cameras: .../snapshot.jpg, .../cgi-bin/snapshot.cgi)
 *   'mjpeg'    - MJPEG stream URL, shown directly in an <img>
 *   'page'     - camera web page, shown in an <iframe>
 * Unconfigured slots show a placeholder instead of a black pane.
 */
$cameras = (isset($video_cameras) && is_array($video_cameras)) ? array_values($video_cameras) : array();
$refreshSeconds = (isset($video_refresh_seconds) && (int)$video_refresh_seconds>0) ? (int)$video_refresh_seconds : 3;
$panes = 4;
?>
<!DOCTYPE HTML>
<html>
<head>
<?php echo setCharSet(); ?>
<title>Video Security</title>
<style>
body{background:#000;color:#ccc;font-family:verdana,arial,sans-serif;margin:8px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;max-width:1100px;margin:0 auto}
.pane{background:#111;border:1px solid #333;padding:6px}
.pane img,.pane iframe{width:100%;height:300px;object-fit:contain;background:#000;border:0;display:block}
.placeholder{height:300px;display:flex;align-items:center;justify-content:center;color:#777;text-align:center;padding:0 20px}
.bar{display:flex;justify-content:space-between;align-items:center;margin-top:6px;font-size:12px}
select{background:#222;color:#ccc;border:1px solid #444}
.note{max-width:1100px;margin:12px auto;font-size:12px;color:#888}
</style>
<script>
var cameras = <?php echo json_encode($cameras); ?>;
var refreshMs = <?php echo $refreshSeconds*1000; ?>;

function renderPane(pane, idx){
  var box = document.getElementById('view'+pane);
  var label = document.getElementById('label'+pane);
  var cam = cameras[idx];
  if(!cam || !cam.url){
    box.innerHTML = '<div class="placeholder">No camera configured for this slot.<br>Add it to $video_cameras in global_conf/inc_remoteservers_conf.php</div>';
    label.textContent = 'Not configured';
    return;
  }
  label.textContent = cam.name || ('Camera '+(idx+1));
  if(cam.type === 'page'){
    box.innerHTML = '<iframe src="'+cam.url+'"></iframe>';
  } else if(cam.type === 'mjpeg'){
    box.innerHTML = '<img src="'+cam.url+'" alt="">';
  } else {
    box.innerHTML = '<img id="snap'+pane+'" src="'+cam.url+'" alt="">';
    box.firstChild.dataset.base = cam.url;
  }
}
function refreshSnapshots(){
  document.querySelectorAll('img[data-base]').forEach(function(img){
    var sep = img.dataset.base.indexOf('?') >= 0 ? '&' : '?';
    img.src = img.dataset.base + sep + 't=' + Date.now();
  });
}
window.onload = function(){
  for(var p=0;p<<?php echo $panes; ?>;p++){
    var sel = document.getElementById('sel'+p);
    renderPane(p, parseInt(sel.value,10));
    (function(pane, s){ s.onchange = function(){ renderPane(pane, parseInt(s.value,10)); }; })(p, sel);
  }
  setInterval(refreshSnapshots, refreshMs);
};
</script>
</head>
<body>
<div class="grid">
<?php for($p=0;$p<$panes;$p++){ ?>
  <div class="pane">
    <div id="view<?php echo $p; ?>"></div>
    <div class="bar">
      <span id="label<?php echo $p; ?>"></span>
      <select id="sel<?php echo $p; ?>">
<?php if(empty($cameras)){ ?>
        <option value="0">No cameras configured</option>
<?php } else { foreach($cameras as $i=>$cam){ ?>
        <option value="<?php echo $i; ?>"<?php echo ($i===$p)?' selected':''; ?>><?php echo htmlspecialchars($cam['name'] ?? ('Camera '.($i+1))); ?></option>
<?php } } ?>
      </select>
    </div>
  </div>
<?php } ?>
</div>
<?php if(empty($cameras)){ ?>
<p class="note">No cameras are configured yet. Edit <b>global_conf/inc_remoteservers_conf.php</b> and fill in
<b>$video_cameras</b> with each camera's snapshot, MJPEG, or web-page URL. Snapshot panes refresh every
<?php echo $refreshSeconds; ?> seconds.</p>
<?php } ?>
<p align="center">
<a href="<?php echo $breakfile; ?>"><?php echo createCssButton(care2xLangLabel($root_path,$lang,'actions','LDClose','Close'),''); ?></a>
</p>
</body>
</html>
