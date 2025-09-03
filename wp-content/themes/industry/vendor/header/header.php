<?php
$modern_redux = modern_global_redux();
extract( $modern_redux );
if($header_switch){
	if(!empty($header_page)){
		get_template_part( 'vendor/header/custom-header' );
	}else{
		if( $signle_page_enable == 1 ){
			modern_menu_sorting();
			get_template_part( 'vendor/header/'.$header );
		}else{
			get_template_part( 'vendor/header/'.$header );
		}
	}	
}
?>