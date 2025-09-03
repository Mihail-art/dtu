<?php
$modern_redux = modern_global_redux();
extract( $modern_redux );
$headerContent = get_post( $header_page );
echo '<div class="modern_header modern_custom_header mt4_custom_header_wraper">
		<div class="container mv4_custom_header">'. do_shortcode($headerContent->post_content) .'</div>
	  </div>';
?>