<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package modern
 */
?>
</div> <!-- modern_page_content_wrapper Div End-->
<?php
$modern_redux = modern_global_redux();
$modern_options = modern_global_options();
extract( $modern_redux );
/**
 * footer start
*/
$meta_values = function_exists('redux_post_meta') ? redux_post_meta( 'modern_options', get_the_id() ) : array();
if( !is_page_template('template-parts/modern-underconstruction.php') ){
	if(isset($meta_values['modern_override_footer']) && $meta_values['modern_override_footer'] == "1"){
		$meta_values['modern_footer_switch'] == "1" ? require get_template_directory() . '/vendor/footer/footer.php' : '';
	}else{
		if($footer_switch){
			require get_template_directory() . '/vendor/footer/footer.php';
		}
	}
}
?>
</div>

<?php if( $backtotop == true ){
$extra_cls = $bakToTop_align == 'left' ? 'modern_gotop_left' : ($bakToTop_align == 'center' ? 'modern_gotop_center' : '');
$extra_cls .= !empty($backtotop_custom) ? ' modern_gotop_custom_img' : '';
?>
<!--Go to top start-->
<div class="modern_gotop <?php echo esc_attr($extra_cls);?>">
	<div class="modern_go_top">
	<?php
		if(!empty($backtotop_custom)){
			echo '<img src="'.esc_url($backtotop_custom).'" />';
		}else{
			echo '<svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" viewBox="0 0 349.629 349.629"><polygon points="174.827,73.433 0,253.42 23.434,276.19 174.827,120.318 326.216,276.196 349.629,253.42   " data-original="#000000" class="active-path" data-old_color="#ffffff" fill="#ffffff"/></svg>';
		}
	?>  
	</div>  
</div>
<?php } ?>

<?php echo ($boxed_layout == 1) ? '</div>' : ''; ?>

<!-- Modal -->
<div class="modal fade modal-course" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>
            <div class="modal-body">
                <h5 class="modal-title" id="exampleModalLongTitle">Стать преподавателем</h5>
                <p class="text-center">Заполните простую анкету ниже и мы обязательно с вами свяжемся!</p>
                <?php echo do_shortcode( '[contact-form-7 id="101771" title="Без названия"]' ); ?>
            </div>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
<!-- js-скрипт гугл капчи -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenterTwo" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h3>У вас остались вопросы?</h3>
<!--		--><?php //echo do_shortcode( '[contact-form-7 id="101454" title="Форма - вопрос"]' ); ?>
		<?php echo do_shortcode( '[contact-form-7 id="efdf29e" title="Форма - вопрос"]' ); ?>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModalcourcesign" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h3>Записаться на курс</h3>
		<?php echo do_shortcode( '[contact-form-7 id="80808012524" title="Форма - записаться на курс (шапка сайта)"]' ); ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

</body>
</html>
