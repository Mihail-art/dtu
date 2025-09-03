<?php
$modern_redux = modern_global_redux();
extract( $modern_redux );

if($page_title_switch){
?>
<div class="modern_pagetitle_wrapper modern_custom_pagetitle_wrapper modern_<?php echo esc_attr($page_title); ?>">
	<?php if($page_title == 'title_video'){ ?>
	<video src="<?php echo esc_url($page_title_bg_video['url']);?>" autoplay loop<?php echo $bg_video_muted == true ?  ' muted' : ''?>></video>
	<?php } ?>
	<div class="container container-breadcr">
		<div class="row">
		    <div class="col-md-12">
		        <div class="modern_pagetitle_inner">
			<div class="modern_pagetitle_heading">
			    <?php if( !is_home() && $breadcrumb_switch == true ){ ?>
    				<div class="modern_pagetitle_breadcrumb">
    					<ul> <?php echo modern_breadcrumbs(); ?> </ul>
    					<div class="post-date">
    					    <?php
    					
            					if (is_single()) {
                                   echo get_the_date();
                                }
        					
        					?>
    					</div>
    				</div>
    			<?php } ?>
				<div>
				    <h1>
        				<?php
        					if(is_search()){
        						printf( esc_html__( 'Search Results for: %s', 'modern' ), get_search_query() );
        					}elseif(class_exists("Woocommerce") && is_shop()){
        						esc_html_e( 'Shop', 'modern' );
        					}elseif(is_archive()){
        						the_archive_title();
        					}elseif(is_404()){
        						esc_html_e( 'Oops! That page can&rsquo;t be found.', 'modern' );
        					}elseif(is_home()){
        						esc_html_e( 'Blog', 'modern' );
        					}else{
        						the_title();
        					}
        				?>
    				</h1>
    				<?php
                			if ( is_single() ) {
                			    
                			    ?>
    				<div class="black">
                			<?php
                				echo get_the_term_list( get_the_ID(), 'course_category', '', '<span>|</span>' );
                			?>
                	</div>
                	<?php
                			}
                	
                	?>
				</div>
			</div>
			
		</div>
		    </div>
		</div>
	</div>
</div>
<div class="about-page">
    <div class="container container-breadcrumbs">
        <div class="row">
            <div class="col-12">
                
    		</div>
    	</div>
    </div>
</div>

<?php }