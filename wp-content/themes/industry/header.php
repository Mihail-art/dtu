<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package modern
 */

$modern_local = modern_local_var();
session_start();
$_SESSION["is_shedule"]= '';
global $modern_redux;
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<?php

	$LastModified_unix = strtotime(date("D, d M Y H:i:s", filectime($_SERVER['SCRIPT_FILENAME'])));
	$LastModified = gmdate("D, d M Y H:i:s \G\M\T", $LastModified_unix);
	$IfModifiedSince = false;

	if (isset($_ENV['HTTP_IF_MODIFIED_SINCE']))
	   $IfModifiedSince = strtotime(substr ($_ENV['HTTP_IF_MODIFIED_SINCE'], 5));

	if (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']))
	   $IfModifiedSince = strtotime(substr ($_SERVER['HTTP_IF_MODIFIED_SINCE'], 5));

	if ($IfModifiedSince && $IfModifiedSince >= $LastModified_unix) {
	   header($_SERVER['SERVER_PROTOCOL'] . ' 304 NotModified');
	   exit;
	}

	header('Last-Modified: '. $LastModified);

	?>

	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="https://www.dtu.kz/favicon.ico" type="image/x-icon">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Roboto+Flex:wght@100;200;300;400;500;600;700;800;900;1000&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">

	<?php wp_head(); ?>
	<!-- Google Tag Manager -->
	<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
	new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
	j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
	'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
	})(window,document,'script','dataLayer','GTM-TD47QFMW');</script>
	<!-- End Google Tag Manager -->
	<script>
        jQuery(document).ready(function ($) {
            var searchInput = $('#is-search-input-2522');
            var searchIcon = $('.is-search-icon');

            searchInput.keydown(function(event) {
                if (event.key === 'Enter' && searchInput.val().trim() === '') {
                    event.preventDefault();
                }
            });

            searchIcon.click(function() {
                if (searchInput.val().trim() === '') {
                    return false;
                }
            });
        });
    </script>
	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-CVB2ZPSFBT"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-CVB2ZPSFBT');
</script>
	<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(98161133, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/98161133" style="position:absolute; left:-9999px;" alt="" /></div></noscript>

</head>

<body <?php body_class(); ?>>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TD47QFMW"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
	<script>
		jQuery(document).ready(function($) {
			$(document).on('submit', '.contact', function(e) {
				e.preventDefault();
				var $form = $(this);
				var str = $(this).serialize();

				if (!validateDataForm($(this))) {
					return false;
				}

				$.ajax({
					type: "POST",
					url: "<?php bloginfo('template_url'); ?>/mail.php",
					data: str,
					success: function(msg) {

						if (msg == 'OK') {
							result = '<div class="ok">Заявка на курс отправлена</div>';
							$(".form-group").show();
						} else {
							result = msg;
						}
						$('.note').html(result);

						// $form.find('[name="email"], [name="name"], [name="phone"], [name="info"]').val('');
					}
				});
			});
		});
	</script>
	<!-- Boxed Layout -->
	<?php echo (isset($modern_redux['boxed_layout']) && $modern_redux['boxed_layout'] == 1) ? '<div class="modern_boxed_wrapper">' : ''; ?>

	<!-- preloader start -->
	<?php //$modern_local->modern_site_loader(); 
	?>
	<!-- preloader end -->


	<div class="modern_main_wrapper">
		<?php
		if (!is_page_template('template-parts/modern-underconstruction.php')) {
			$meta_values = function_exists('redux_post_meta') ? redux_post_meta('modern_options', get_the_id()) : array();
			//**header start**//
			if (isset($meta_values['modern_override_header']) && $meta_values['modern_override_header'] == "1") {
				$meta_values['modern_header_switch'] == "1" ? require get_template_directory() . '/vendor/header/header.php' : '';
			} else {
				require get_template_directory() . '/vendor/header/header.php';
			}
			//**header end**//

			//**page title start**//
			require get_template_directory() . '/vendor/partials/page_title.php';
			//**page title end**//
		}
		?>
		<div class="modern_page_content_wrapper <?php echo esc_attr($modern_redux['sidebar_style']); ?>">