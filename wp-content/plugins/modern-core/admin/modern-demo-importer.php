<?php	
	/************************************************************************
	* Demo Importer:
	* Way to set menu, import revolution slider, and set home page.
	*************************************************************************/
	if ( !function_exists( 'mt4_import_stuff' ) ) {
		function mt4_import_stuff( $demo_active_import , $demo_directory_path ) {

			reset( $demo_active_import );
			$current_key = key( $demo_active_import );

			/************************************************************************
			* Import slider(s) for the current demo being imported
			*************************************************************************/

			if ( class_exists( 'RevSlider' ) ) {

				//If it's demo3 or demo5
				$wbc_sliders_array = array(
				'industry' => 'slider-1.zip',
				);

				if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] ) && array_key_exists( $demo_active_import[$current_key]['directory'], $wbc_sliders_array ) ) {
					$wbc_slider_import = $wbc_sliders_array[$demo_active_import[$current_key]['directory']];

					if( is_array( $wbc_slider_import ) ){
					foreach ($wbc_slider_import as $slider_zip) {
							if ( !empty($slider_zip) && file_exists( $demo_directory_path.$slider_zip ) ) {
								$slider = new RevSlider();
								$slider->importSliderFromPost( true, true, $demo_directory_path.$slider_zip );
							}
						}
					}else{
						if ( file_exists( $demo_directory_path.$wbc_slider_import ) ) {
							$slider = new RevSlider();
							$slider->importSliderFromPost( true, true, $demo_directory_path.$wbc_slider_import );
						}
					}
				}
			}

			/************************************************************************
			* Setting Menus
			*************************************************************************/

			$wbc_menu_array = array( 'industry' );

			if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] ) && in_array( $demo_active_import[$current_key]['directory'], $wbc_menu_array ) ) {
				$primary = get_term_by( 'name', 'Main Menu', 'nav_menu' );
				$mega_menu = get_term_by( 'name', 'Mega Menu', 'nav_menu' );
				$left_menu = get_term_by( 'name', 'Left Menu', 'nav_menu' );
				$right_menu = get_term_by( 'name', 'Right Menu', 'nav_menu' );
				if ( isset( $primary->term_id ) ) {
					set_theme_mod( 'nav_menu_locations', array(
							'modern_primary' => $primary->term_id,
							'modern_mega_menu' => $mega_menu->term_id,
							'modern_left_menu' => $left_menu->term_id,
							'modern_right_menu' => $right_menu->term_id,
						)
					);
				}
			}

			/************************************************************************
			* Set HomePage
			*************************************************************************/

			// array of demos/homepages to check/select from
			$wbc_home_pages = array(
				'industry' => 'Home'
			);

			if ( isset( $demo_active_import[$current_key]['directory'] ) && !empty( $demo_active_import[$current_key]['directory'] ) && array_key_exists( $demo_active_import[$current_key]['directory'], $wbc_home_pages ) ) {
				$page = get_page_by_title( $wbc_home_pages[$demo_active_import[$current_key]['directory']] );
				$blog_page_id  = get_page_by_title( 'Blog' );
				if ( isset( $page->ID ) ) {
					update_option( 'page_on_front', $page->ID );
					update_option( 'show_on_front', 'page' );
	                update_option( 'page_for_posts', $blog_page_id->ID );
				}
			}
			
			/************************************************************************
			* Import Forms
			*************************************************************************/
			
			if( isset( $demo_active_import[$current_key]['directory'] ) && class_exists( 'modern_formbuilder_Admin' ) ){
				global $wpdb;
				$table_name = $wpdb->prefix . 'modern_form_builder';
				
				//Delete old data before import
				$wpdb->query("TRUNCATE TABLE $table_name");
				
				$getdata = file_get_contents( __DIR__ . '/options/custom-extensions/extensions/wbc_importer/demo-data/'.$demo_active_import[$current_key]['directory'].'/forms.txt' );
				if(!empty($getdata)) {
					foreach( json_decode($getdata) as $data ){
						echo $wpdb->insert( $table_name, (array) $data );
					}
				}
			}		
		}

		add_action( 'wbc_importer_after_content_import', 'mt4_import_stuff', 10, 2 );
	}