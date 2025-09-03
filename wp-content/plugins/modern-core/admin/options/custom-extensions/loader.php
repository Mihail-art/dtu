<?php

// Replace {$redux_opt_name} with your opt_name.
// Also be sure to change this function name!
if ( ! class_exists( 'Redux' ) ) {
    return;
}
$redux_opt_name = 'modern_options';

if(!function_exists('modern_redux_register_custom_extension')) :
    function modern_redux_register_custom_extension($ReduxFramework) {
			$path = dirname( __FILE__ ) . '/extensions/';
            $folders = scandir( $path, 1 );	
            foreach ( $folders as $folder ) {
                if ( $folder === '.' or $folder === '..' or ! is_dir( $path . $folder ) ) {
                    continue;
                }
                $extension_class = 'ReduxFramework_Extension_' . $folder;
                if ( ! class_exists( $extension_class ) ) {
                    // In case you wanted override your override, hah.
                    $class_file = $path . $folder . '/extension_' . $folder . '.php';
                    $class_file = apply_filters( 'redux/extension/' . $ReduxFramework->args['opt_name'] . '/' . $folder, $class_file );
                    if ( $class_file ) {
                        require_once( $class_file );
                    }
                }
                if ( ! isset( $ReduxFramework->extensions[ $folder ] ) ) {
                    $ReduxFramework->extensions[ $folder ] = new $extension_class( $ReduxFramework );
                }
            }
    }

    add_action("redux/extensions/{$redux_opt_name}/before", 'modern_redux_register_custom_extension', 0);
endif;
