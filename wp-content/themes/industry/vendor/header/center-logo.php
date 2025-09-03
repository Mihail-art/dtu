<?php 
$modern_local = modern_local_var();
$modern_redux = modern_global_redux();
extract( $modern_redux );
$width = $header_layout == 'narrow' ? 'container' : 'container-fluid';
?>
<div class="modern_header modern_custom_header">
<?php if(!empty($top_header)) get_template_part( 'vendor/header/topbar' ); ?>
	<div class="modern_centerlogo">
	<div class="<?php echo esc_attr($width); ?>">
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<div class="modern_menu">
					<div class="modern_res_logo">
						<?php if($site_logo != ''){ ?>
							<a href="<?php echo site_url(); ?>"><img src="<?php echo esc_url($site_logo); ?>" alt="<?php esc_attr__('modern_header','modern');?>"/></a>
						<?php }else{ ?>
							<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
							<p class="site-description"><?php bloginfo( 'description' ); ?></p>
						<?php } ?>
						<div class="modern_header_icon">
							<ul>
								<li class="modern_nav_toggle">
									<span></span>
									<span></span>
									<span></span>
								</li>
							</ul>
						</div>
					</div>
					<div class="modern_main_menu_inner">
						<div class="modern_nav nav-right">
							<?php
							wp_nav_menu( array( 'theme_location'  => 'modern_left_menu','container' => 'none','fallback_cb' => array($modern_local,'modern_add_menu_button'),'depth' => 4, 'menu_class' => 'modern-menu' ));		
							?>
						</div>
						<div class="modern_logo">
						    
							<?php if($site_logo != ''){ ?>
								<a href="<?php echo site_url(); ?>"><img src="<?php echo esc_url($site_logo); ?>" alt="<?php esc_attr__('modern_header','modern');?>"/></a>
								<p>qqqq</p>
							<?php }else{ ?>
								<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
								<p class="site-description"><?php bloginfo( 'description' ); ?></p>
							<?php } ?>
						</div>
						<div class="modern_nav">
							<?php
							wp_nav_menu( array( 'theme_location'  => 'modern_right_menu','container' => 'none','fallback_cb' => array($modern_local,'modern_add_menu_button'),'depth' => 4, 'menu_class' => 'modern-menu' ));		
							?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</div>