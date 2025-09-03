<?php 
$modern_local = modern_local_var();
$modern_redux = modern_global_redux();

extract( $modern_redux );
$width = $header_layout == 'narrow' ? 'container' : 'container-fluid';
?>

<div class="modern_header modern_custom_header">
<?php if(!empty($top_header)) get_template_part( 'vendor/header/topbar' ); ?>
	<div class="modern_multicolor">
	<div class="modern_left_section"></div>
	<div class="<?php echo esc_attr($width); ?>">
		<div class="row">
			<div class="col-lg-4 col-md-4 col-sm-5 col-6">
				<div class="modern_logo">
				<?php if($site_logo != ''){ ?>
					<a href="<?php echo esc_url(site_url()); ?>"><img src="<?php echo esc_url($site_logo); ?>" alt="<?php esc_attr__('modern_header','modern');?>"/></a>
				<?php }else{ ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
				<?php } ?>
			</div>
			</div>
			<div class="col-lg-8 col-md-8 col-sm-7 col-6">
				<div class="modern_menu">
						<div class="modern_nav">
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
							$iconCls = ($user_icon != 1 && $search_icon != 1 && $cart_icon != 1 ) ? ' modern_header_icon_none' : '';		
							?>
						</div>
						
					<div class="modern_header_icon<?php echo esc_attr($iconCls);?>">
						<ul>
							<?php echo $cart_icon == 1 ? modern_mini_cart() : ''; ?>
							<?php echo $user_icon == 1 ? '<li><a href="'.esc_url( home_url('my-account') ).'"><i class="fa fa-user"></i></a></li>' : ''; ?>
							<?php echo $search_icon == 1 ? '<li><a class="modern_search_link"><i class="fa fa-search"></i></a></li>' : ''; ?>	
							<li class="modern_nav_toggle">
								<span></span>
								<span></span>
								<span></span>
							</li>
						</ul>
					</div>
					<?php
					if($header_btn_switch == true){ echo '<div class="mv4_header_btn"><a href="'.esc_url($header_btn_link).'" class="modern_btn">'.esc_attr($header_btn_text).'</a></div>'; }
					?>
				</div>
			</div>
		</div>
	</div>
</div>
</div>