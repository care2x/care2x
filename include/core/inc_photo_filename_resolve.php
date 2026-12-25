<?php
# Prepare the photo filename
if(empty($photo_path) || !is_dir($root_path.$photo_path)) $photo_path='uploads/photos/registration';
# If DB filename missing, or a newer pid.* photo exists, use the newest file
if(!empty($pid)){
	$newest=''; $newest_time=0;
	foreach(array('jpg','jpeg','png','gif','bmp','webp') as $ext){
		$f=$root_path.$photo_path.'/'.$pid.'.'.$ext;
		if(file_exists($f) && filemtime($f)>$newest_time){ $newest_time=filemtime($f); $newest=$pid.'.'.$ext; }
	}
	if($newest && (empty($photo_filename)||$photo_filename=='nopic'||!file_exists($root_path.$photo_path.'/'.$photo_filename)||filemtime($root_path.$photo_path.'/'.$photo_filename)<$newest_time)){
		$photo_filename=$newest;
	}
}
if (!isset($photo_filename) || !is_string($photo_filename) || $photo_filename=='' || $photo_filename=='nopic' || !file_exists($root_path.$photo_path.'/'.$photo_filename)){
   $img_source='src="'.$root_path.'gui/img/common/profile_placeholder.gif" border=0 width=150 height=150';
}else{
	# Escape the DB photo filename for the src attribute (Stage 5);
	# filemtime/GetImageSize below still use the raw filename.
	$img_source='src="'.care2x_h($root_path.$photo_path.'/'.$photo_filename).'?v='.filemtime($root_path.$photo_path.'/'.$photo_filename).'" border=0 ';
	$img_size=GetImageSize($root_path.$photo_path.'/'.$photo_filename);
	if ($img_size && ($img_size[0]>137||$img_size[1]>150)){
		if($img_size[1]>150) $buf=' height=150';
		if ($img_size[0]>137) $buf=' width=137';
		$img_source.=$buf;
	}elseif($img_size){ $img_source.=$img_size[3];}
}
?>
