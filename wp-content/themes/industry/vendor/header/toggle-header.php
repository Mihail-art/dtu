<?php 
$modern_local = modern_local_var();
$modern_redux = modern_global_redux();
extract( $modern_redux );
if(isset($header_position)){
	$cls =  $header_position == 'header-top' ? ' trans_top_menu'
	   : ($header_position == 'header-bottom' ? ' trans_bottom_menu'
       : ($header_position == 'header-left'   ? ' trans_left_menu'
       : ($header_position == 'header-right'  ? ' trans_right_menu'
       : ($header_position == 'header-center'  ? ' trans_center_menu' : ''))));

}else{
	$cls = '';
}

?>
<div class="modern_header_wrapper modern_toggle_header<?php echo esc_attr($cls); ?>">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-3 col-md-3 col-sm-6 col-6">
				<div class="modern_logo_box">
					<?php if($site_logo != ''){ ?>
					<a href="<?php echo site_url(); ?>"><img src="<?php echo esc_url($site_logo); ?>" alt="<?php esc_attr__('modern_header','modern');?>"/></a>
				<?php }else{ ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
				<?php } ?>
				</div>
			</div>
			<div class="col-lg-9 col-md-9 col-sm-6 col-6">
				<div class="modern_menu_section">
				<div class="modern_menu_wrapper">
					<div class="modern_menu_close">
						<span class="fa fa-long-arrow-left"></span>
					</div>
					<div class="modern_menu_overlay"></div>
					<div class="modern_menu_box">
						<div class="modern_logo_box">
							<?php if($site_logo != ''){ ?>
							<a href="<?php echo site_url(); ?>"><img src="<?php echo esc_url($site_logo); ?>" alt="<?php esc_attr__('modern_header','modern');?>"/></a>
						<?php } ?>
						</div>
						<div class="modern_menu">
							<?php
							
							if(!empty($header_main_menu)){
								$args_menu = array( 'menu' => $header_main_menu, 'theme_location'  => 'modern_primary','container' => 'none','fallback_cb' => array($modern_local,'modern_add_menu_button'),'depth' => 4, 'menu_class' => 'modern-menu' );
							}else{
								$args_menu = array( 'theme_location'  => 'modern_primary','container' => 'none','fallback_cb' => array($modern_local,'modern_add_menu_button'),'depth' => 4, 'menu_class' => 'modern-menu' );
							}
							
							//Mega Menu Enable
							$locations = get_nav_menu_locations();
							if( isset($locations['modern_mega_menu']) ){
								$menu = get_term( $locations[ 'modern_mega_menu' ], 'nav_menu' );
								$items = wp_get_nav_menu_items( $menu->name );
								if(!empty($items)){
									$args_menu['theme_location'] = 'modern_mega_menu';
									$args_menu['walker'] = new modern_Mega_Menu();
									$args_menu['menu_class'] = 'modern-mega-menu';
								}					
							}
							
							wp_nav_menu( $args_menu );		
							?>
						</div>
					</div>
					<div class="modern_header_social">
						<?php if( function_exists('modern_social_icons') ){
								echo modern_social_icons();
						} ?>
					</div>
					
				</div>
				<div class="modern_header_icon">
					<ul>
						<?php echo $cart_icon == 1 ? modern_mini_cart() : ''; ?>
						<?php echo $user_icon == 1 ? '<li><a href="'.esc_url( home_url('my-account') ).'"><i class="fa fa-user"></i></a></li>' : ''; ?>
						<?php echo $search_icon == 1 ? '<li><a class="modern_search_link"><i class="fa fa-search"></i></a></li>' : ''; ?>
					</ul>
				</div>
				<div class="modern_toggle_box">
					<span></span>
					<span></span>
					<span></span>
				</div>
				<?php
				if($header_btn_switch == true){ echo '<div class="mv4_header_btn"><a href="'.esc_url($header_btn_link).'" class="modern_btn">'.esc_attr($header_btn_text).'</a></div>'; }
				?>
				</div>
			</div>
		</div>
	</div>
</div>