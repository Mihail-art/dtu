<?php
$modern_local = modern_local_var();
$modern_redux = modern_global_redux();
extract( $modern_redux );
$header_cls = $preheader_layout == 'narrow' ? ' container' : '';
?>
<div class="modern_header_top">
	<div class="modern_header_top_inner<?php echo esc_attr($header_cls);?>">
		<div class="row">
			<div class="col-md-12 col-xl-12 col-sm-12 d-flex">
			    <div class="header_contact">
			        <div class="header_contact_info">
    					<a class="link-phone" href="tel:+77008700777">
    					    <img src="/wp-content/uploads/2023/07/fa-solid_phone-alt.png" alt="phone">
    					    +7 (700) 870-07-77
    					</a>
    					<a class="header_contact_info_mail" href="mailto:university@dtu.kz">
    					    <img src="/wp-content/uploads/2023/07/fa-solid_envelope.png" alt="envelope"> 
    					    university@dtu.kz
    					</a>
				    </div>
				    <div class="header_contact_info">
    					<a class="link-phone" href="tel:+77273443099">
    					    <img src="/wp-content/uploads/2023/07/fa-solid_phone-alt.png" alt="phone">
    					    +7 (727) 344 30 99
    					</a>
    					<a class="header_contact_info_mail" href="mailto:university@dtu.kz">
    					    <img src="/wp-content/uploads/2023/07/fa-solid_envelope.png" alt="envelope">
    					    info@dtu.kz
    					</a>
				    </div>
			    </div>
				<div class="header_social d-flex">
				   <div class="social-item d-flex align-items-center">
					  <a href="https://t.me/dtu2020_bot">
						 <img src="/wp-content/uploads/2024/04/free-telegram-1754812-1490132.webp" style="max-width: 18px;" alt="telegram"></a>
				   </div>
				   <div class="social-item d-flex align-items-center">
					  <a href="https://wa.me/message/TX4HDANZANXUG1">
						 <img src="/wp-content/uploads/2024/04/119959_whatsapp_512x512.png" style="max-width: 18px;" alt="watchapp"></a>
				   </div>
				</div>
			</div>
		</div>
	</div>
</div>