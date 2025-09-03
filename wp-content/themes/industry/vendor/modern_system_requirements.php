<style>
	mark.error{
		color: red;
		background: none;
	}
	mark.yes{
		color: green;
		font-weight: 600;
		background: none;
	}
</style>
<div class="mt4_sys_req_wrapper">
	<div class="moto_main_heading">
		<h3 class=""><?php echo esc_html__( 'System Requirements', 'modern' ); ?></h3>
	</div>
	<div class="half_width" style="width:48%;float:left;margin:25px 25px 25px 0px;">
		<table class="widefat" cellspacing="0">
		<thead>
			<tr>
				<th colspan="2" data-export-label="WordPress Environment"><?php esc_attr_e( 'WordPress Environment', 'modern' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td data-export-label="Home URL"><?php esc_attr_e( 'Home URL:', 'modern' ); ?></td>
				<td><?php echo esc_url_raw( home_url() ); ?></td>
			</tr>
			<tr>
				<td data-export-label="Site URL"><?php esc_attr_e( 'Site URL:', 'modern' ); ?></td>
				<td><?php echo esc_url_raw( site_url() ); ?></td>
			</tr>
			<tr>
				<td data-export-label="WP Version"><?php esc_attr_e( 'WP Version:', 'modern' ); ?></td>
				<td><?php bloginfo( 'version' ); ?></td>
			</tr>
			<tr>
				<td data-export-label="WP Multisite"><?php esc_attr_e( 'WP Multisite:', 'modern' ); ?></td>
				<td><?php echo ( is_multisite() ) ? '&#10004;' : '&ndash;'; ?></td>
			</tr>
			<tr>
				<td data-export-label="PHP Memory Limit"><?php esc_attr_e( 'PHP Memory Limit:', 'modern' ); ?></td>
				<td>
					<?php
					// Get the memory from PHP's configuration.
					$memory = ini_get( 'memory_limit' );
					// If we can't get it, fallback to WP_MEMORY_LIMIT.
					if ( ! $memory || -1 === $memory ) {
						$memory = wp_convert_hr_to_bytes( WP_MEMORY_LIMIT );
					}
					// Make sure the value is properly formatted in bytes.
					if ( ! is_numeric( $memory ) ) {
						$memory = wp_convert_hr_to_bytes( $memory );
					}
					?>
					<?php if ( $memory < 128000000 ) : ?>
						<mark class="error">
						<?php echo esc_attr( size_format( $memory ) ) . ' - We recommend setting memory to at least <strong>128MB</strong>.'
						?>
						</mark>
					<?php else : ?>
						<mark class="yes">
							<?php echo esc_attr( size_format( $memory ) ); ?>
						</mark>
						
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<td data-export-label="WP Debug Mode"><?php esc_attr_e( 'WP Debug Mode:', 'modern' ); ?></td>
			
				<td>
					<?php if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) : ?>
						<mark class="yes">Yes</mark>
					<?php else : ?>
						<mark class="no">No</mark>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<td data-export-label="Language"><?php esc_attr_e( 'Language:', 'modern' ); ?></td>
				
				<td><?php echo esc_attr( get_locale() ) ?></td>
			</tr>
		</tbody>
	</table>
	</div>
	<div class="half_width" style="width:48%;float:left;margin:25px 0px 25px 0px;">
	<h3 class="screen-reader-text"><?php esc_attr_e( 'Server Environment', 'modern' ); ?></h3>
	<table class="widefat" cellspacing="0">
		<thead>
			<tr>
				<th colspan="2" data-export-label="Server Environment"><?php esc_attr_e( 'Server Environment', 'modern' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td data-export-label="Server Info"><?php esc_attr_e( 'Server Info:', 'modern' ); ?></td>
				<td><?php echo isset( $_SERVER['SERVER_SOFTWARE'] ) ? esc_attr( sanitize_text_field( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) ) ) : esc_attr__( 'Unknown', 'modern' ); ?></td>
			</tr>
			<tr>
				<td data-export-label="PHP Version"><?php esc_attr_e( 'PHP Version:', 'modern' ); ?></td>
				<td>
					<?php
					$php_version = null;
					if ( defined( 'PHP_VERSION' ) ) {
						$php_version = PHP_VERSION;
					} elseif ( function_exists( 'phpversion' ) ) {
						$php_version = phpversion();
					}
					if ( null === $php_version ) {
						$message = esc_attr__( 'PHP Version could not be detected.', 'modern' );
					} else {
						if ( version_compare( $php_version, '7.0.0' ) >= 0 ) {
							$message = '<mark class="yes">'.$php_version.'<mark>';
						} else {
							$message = '<mark class="error">' . $php_version . ' - Recommended 5.6 or grater. </mark>';
						}
					}
					echo '<mark class="error">'.wp_kses_post( $message ).'<mark>';
					?>
				</td>
			</tr>
			<?php if ( function_exists( 'ini_get' ) ) : ?>
				<tr>
					<td data-export-label="PHP Post Max Size"><?php esc_attr_e( 'PHP Post Max Size:', 'modern' ); ?></td>
					<td><?php echo esc_attr( size_format( wp_convert_hr_to_bytes( ini_get( 'post_max_size' ) ) ) ); ?></td>
				</tr>
				<tr>
					<td data-export-label="PHP Time Limit"><?php esc_attr_e( 'PHP Time Limit:', 'modern' ); ?></td>
					<td>
						<?php
						$time_limit = ini_get( 'max_execution_time' );

						if ( 180 > $time_limit && 0 != $time_limit ) {
							echo wp_kses_post( '<mark class="error">' . sprintf( __( '%1$s - We recommend setting max execution time to at least 180. <br /> To import classic demo content, <strong>300</strong> seconds of max execution time is required.<br />See: <a href="%2$s" rel="noopener noreferrer">Increasing max execution to PHP</a>', 'modern' ), $time_limit, 'http://codex.wordpress.org/Common_WordPress_Errors#Maximum_execution_time_exceeded' ) . '</mark>' );
						} else {
							echo '<mark class="yes">' . esc_attr( $time_limit ) . '</mark>';
							if ( 300 > $time_limit && 0 != $time_limit ) {
								echo wp_kses_post( '<br /><mark class="error">' . __( 'Current time limit is sufficient, but if you need import classic demo content, the required time is <strong>300</strong>.', 'modern' ) . '</mark>' );
							}
						}
						?>
					</td>
				</tr>
				<tr>
					<td data-export-label="PHP Max Input Vars"><?php esc_attr_e( 'PHP Max Input Vars:', 'modern' ); ?></td>
					<?php
					$registered_navs = get_nav_menu_locations();
					$menu_items_count = array(
						'0' => '0',
					);
					foreach ( $registered_navs as $handle => $registered_nav ) {
						$menu = wp_get_nav_menu_object( $registered_nav );
						if ( $menu ) {
							$menu_items_count[] = $menu->count;
						}
					}

					$max_items = max( $menu_items_count );
					$required_input_vars = $max_items * 20;
					/*if ( Modern()->settings->get( 'disable_megamenu' ) ) {
						$required_input_vars = $max_items * 20;
					} else {
						$required_input_vars = $max_items * 12;
					}*/
					?>
					<td>
						<?php
						$max_input_vars = ini_get( 'max_input_vars' );
						$required_input_vars = $required_input_vars + ( 500 + 1000 );
						// 1000 = theme options
						if ( $max_input_vars < $required_input_vars ) {
							echo wp_kses_post( '<mark class="error">' . sprintf( __( '%1$s - Recommended Value: %2$s.<br />Max input vars limitation will truncate POST data such as menus. See: <a href="%3$s" rel="noopener noreferrer">Increasing max input vars limit.</a>', 'modern' ), $max_input_vars, '<strong>' . $required_input_vars . '</strong>', 'http://sevenspark.com/docs/ubermenu-3/faqs/menu-item-limit' ) . '</mark>' );
						} else {
							echo '<mark class="yes">' . esc_attr( $max_input_vars ) . '</mark>';
						}
						?>
					</td>
				</tr>
			<?php endif; ?>
			<tr>
				<td data-export-label="ZipArchive"><?php esc_attr_e( 'ZipArchive:', 'modern' ); ?></td>
				
				<td><?php echo class_exists( 'ZipArchive' ) ? '<mark class="yes">&#10004;</mark>' : '<mark class="error">ZipArchive is not installed on your server, but it is required if you need to import demo content.</mark>'; ?></td>
			</tr>
			<tr>
				<td data-export-label="MySQL Version"><?php esc_attr_e( 'MySQL Version:', 'modern' ); ?></td>
				
				<td>
					<?php global $wpdb; ?>
					<?php echo esc_attr( $wpdb->db_version() ); ?>
				</td>
			</tr>
			<tr>
				<td data-export-label="Max Upload Size"><?php esc_attr_e( 'Max Upload Size:', 'modern' ); ?></td>
				
				<td><?php echo esc_attr( size_format( wp_max_upload_size() ) ); ?></td>
			</tr>
			<tr>
				<td data-export-label="GD Library"><?php esc_attr_e( 'GD Library:', 'modern' ); ?></td>
				
				<td>
					<?php
					$info = esc_attr__( 'Not Installed', 'modern' );
					if ( extension_loaded( 'gd' ) && function_exists( 'gd_info' ) ) {
						$info = esc_attr__( 'Installed', 'modern' );
						$gd_info = gd_info();
						if ( isset( $gd_info['GD Version'] ) ) {
							$info = $gd_info['GD Version'];
						}
					}
					echo esc_attr( $info );
					?>
				</td>
			</tr>
		</tbody>
	</table>
	</div>
</div>