<?php 
$modern_local = modern_local_var();
$modern_redux = modern_global_redux();

extract( $modern_redux );
$width = $header_layout == 'narrow' ? 'container' : 'container-fluid';
?>
<div class="modern_header modern_custom_header header_style6">
	<div class="">
	<div class="modern_header_main container">
		<div class="modern_header_main_inner">
			
			<div class="modern_logo">
				<?php if($site_logo != ''){ ?>
					<a href="<?php echo site_url(); ?>"><img src="<?php echo esc_url($site_logo); ?>" alt="<?php esc_attr__('modern_header','modern');?>"/></a>
				<?php }else{ ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<p class="site-description"><?php bloginfo( 'description' ); ?></p>
				<?php } ?>
				
			</div>
			<div class="modern_nav">
			    
			    <>php
				wp_nav_menu( array(
                	'menu'              => '', // ID, имя или ярлык меню
                	'menu_class'        => 'menu', // класс элемента <ul>
                	'menu_id'           => '', // id элемента <ul>
                	'container'         => 'div', // тег контейнера или false, если контейнер не нужен
                	'container_class'   => '', // класс контейнера
                	'container_id'      => '', // id контейнера
                	'fallback_cb'       => 'wp_page_menu', // колбэк функция, если меню не существует
                	'before'            => '', // текст (или HTML) перед <a
                	'after'             => '', // текст после </a>
                	'link_before'       => '', // текст перед текстом ссылки
                	'link_after'        => '', // текст после текста ссылки
                	'echo'              => true, // вывести или вернуть
                	'depth'             => 0, // количество уровней вложенности
                	'walker'            => '', // объект Walker
                	'theme_location'    => '', // область меню
                	'items_wrap'        => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'item_spacing'      => 'preserve',
                ) );
				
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