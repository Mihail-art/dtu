<?php
$modern_local = modern_local_var();
$modern_redux = modern_global_redux();

extract( $modern_redux );

$footer_page_content = get_post( $footer_page ); 

if( !empty($footer_page) ) {
?>
  <div class="<?php echo esc_attr($sidebar_style); ?>">	
	<div class="modern_footer">
		<div class="container">
			<?php echo do_shortcode($footer_page_content->post_content); ?>
		</div>
	</div>
  </div>
<?php
}
$allow_html = array(
		'a' => array(
			'href' => array()
		)
);
if($footer_style == 'style1'){ ?>
    <!-- copyright Style1 start -->
    <div class="modern_copyright modern_copyright_style1 modern_custom_footer">
    	<div class="container">
    		<div class="row">
    			<div class="col-lg-12">   
    				<p><?php echo !empty($footer_text)
					? wp_kses($footer_text, $allow_html)
					: esc_html__('&copy; '.date("Y").' Modern. All right reserved','modern'); ?></p>
    				<?php if(!empty($footer_bar_pages)){ ?>
            				<ul class="modern_copyright_terms">
            					<?php foreach($footer_bar_pages as $pages){ ?>
            						<li><a href="<?php echo get_the_permalink($pages); ?>"><?php echo get_the_title($pages); ?></a></li>
            					<?php } ?>
            				</ul>
            			<?php } ?>
    			</div>
    		</div>
    	</div>	
    </div>
    <!-- copyright Style1 end -->
<?php }elseif($footer_style == 'style2'){ ?>
    <!-- copyright Style2 start -->
    <div class="modern_copyright modern_copyright_style2 modern_custom_footer">
    	<div class="container">
    		<div class="row">
    			<div class="col-lg-12">   
    				<p><?php echo !empty($footer_text)
					? wp_kses($footer_text, $allow_html)
					: esc_html__('&copy; '.date("Y").' Modern. All right reserved','modern'); ?></p>
    				<div class="modern_header_social modern_footer_social">
    				    <?php if( !empty($footerbar_social) && function_exists('modern_social_icons') ){
	                        echo modern_social_icons();
                        } ?>
    				</div>
    			</div>
    		</div>
    	</div>	
    </div>
    <!-- copyright Style2 end -->
<?php }else{ ?>
    <!-- copyright default start -->
    <div class="modern_copyright modern_custom_footer">
    	<p><?php echo !empty($footer_text)
					? wp_kses($footer_text, $allow_html)
					: esc_html__('&copy; '.date("Y").' Modern. All right reserved','modern'); ?></p>
    </div>
    <!-- copyright default end -->
<?php } ?>