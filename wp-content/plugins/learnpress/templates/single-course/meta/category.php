<?php
$modern_redux = modern_global_redux();
extract( $modern_redux );

if($page_title_switch){
?>
<div class="modern_pagetitle_wrapper modern_custom_pagetitle_wrapper modern_<?php echo esc_attr($page_title); ?>">
	<?php if($page_title == 'title_video'){ ?>
	<video src="<?php echo esc_url($page_title_bg_video['url']);?>" autoplay loop<?php echo $bg_video_muted == true ?  ' muted' : ''?>></video>
	<?php } ?>
	

<?php }