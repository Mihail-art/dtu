<?php
/**
 * Redux Framework is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * any later version.
 * Redux Framework is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 * You should have received a copy of the GNU General Public License
 * along with Redux Framework. If not, see <http://www.gnu.org/licenses/>.
 *
 * @package     ReduxFramework
 * @author      Dovy Paukstys (dovy)
 * @author      Kevin Provance (kprovance)
 * @version     1.2.9
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Don't duplicate me!
if ( ! class_exists( 'ReduxFramework_extension_metaboxes' ) ) {

	/**
	 * Main ReduxFramework customizer extension class
	 *
	 * @since       1.0.0
	 */
	class ReduxFramework_extension_metaboxes {

		static $version = "1.2.9";

		public $boxes = array();
		public $post_types = array();
		public $post_type;
		public $sections = array();
		public $output = array();
		private $parent;
		public $options = array();
		public $parent_options = array();
		public $parent_defaults = array();
		public $wp_links = array();
		public $options_defaults = array();
		public $localize_data = array();
		public $toReplace = array();
		public $_extension_url;
		public $_extension_dir;
		public $meta = array();
		public $post_id = 0;
		public $base_url;

		public function __construct( $parent ) {

			$this->parent = $parent;


			$this->parent->extensions['metaboxes'] = $this;

			if ( empty( self::$_extension_dir ) ) {
				$this->_extension_dir = trailingslashit( str_replace( '\\', '/', dirname( __FILE__ ) ) );
				$this->_extension_url = site_url( str_replace( trailingslashit( str_replace( '\\', '/', ABSPATH ) ), '', $this->_extension_dir ) );
			}

			// Only run metaboxes on the pages/posts, not the front-end
			// global $pagenow;
			// if ( $pagenow !== "post-new.php" && $pagenow !== "post.php" ) {
				// if ( is_admin() ) {
					// return;
				// }

			// }
			global $pagenow;
			if ($pagenow !== "post-new.php" && $pagenow !== "post.php") {
				if (is_admin() && (!defined('DOING_AJAX') || !DOING_AJAX)) {
					return;
				}
			}

			// Must not update the DB when just updating metaboxes. Sheesh.
			if ( is_admin() && ( $pagenow == "post-new.php" || $pagenow == "post.php" ) ) {
				$this->parent->never_save_to_db = true;
			}

			//add_filter( 'admin_footer_text', array( &$this, 'admin_footer_text' ) );


			add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
			add_action( 'save_post', array( $this, 'meta_boxes_save' ), 1, 2 );
			add_action( 'pre_post_update', array( $this, 'pre_post_update' ) );
			add_action( 'admin_notices', array( $this, 'meta_boxes_show_errors' ), 0 );

			add_action( 'admin_enqueue_scripts', array( $this, '_enqueue' ), 20 );

			// Fix for wp-seo embedding an old version (RC3) of qtip. Bah.
			add_action( 'wp_print_scripts', array( $this, 'FIX_wp_seo' ), 100 );
			add_action( 'admin_enqueue_scripts', array( $this, 'FIX_wp_seo' ), 100 );

			// Global variable overrides for within loops
			add_action( 'the_post', array( $this, '_loop_start' ), 0 );
			add_action( 'loop_end', array( $this, '_loop_end' ), 0 );

			$this->init();

		} // __construct()

		public function init() {
			global $pagenow;

			$this->boxes = apply_filters( 'redux/metaboxes/' . $this->parent->args['opt_name'] . '/boxes', $this->boxes );

			if ( empty( $this->boxes ) ) {
				return; // Don't do it! There's nothing here.
			}

			$this->base_url = 'http://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
			$this->post_id  = $this->url_to_postid( 'http://' . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"] );
			if ( is_admin() && isset( $_GET['post_type'] ) && ! empty( $_GET['post_type'] ) ) {
				$this->post_type = $_GET['post_type'];
			} else {
				$this->post_type = get_post_type( $this->post_id );
			}


			foreach ( $this->boxes as $bk => $box ) {
				// If the post ids for this box are set, we're limiting to the current post id
				if ( isset( $box['post_ids'] ) && ! empty( $box['post_ids'] ) ) {
					if ( ! is_array( $box['post_ids'] ) ) {
						$box['post_ids'] = array( $box['post_ids'] );
					}
					if ( ! in_array( $this->post_id, $box['post_ids'] ) ) {
						continue;
					}

				}
				if ( ! empty( $box['sections'] ) ) {
					$this->sections = $box['sections'];
					array_merge( $this->parent->sections, $box['sections'] );

					$this->post_types = wp_parse_args( $this->post_types, $box['post_types'] );

					if ( is_admin() && ( $pagenow == "post-new.php" || $pagenow == "post.php" ) ) {
						// NEST IN THE BOX ID

					}

					// Checking to overide the parent variables
					$addField = false;

					if( $box['post_types'] ){
						foreach ( $box['post_types'] as $type ) {
							if ( $this->post_type == $type ) {
								$addField = true;
							}
						}
					}

					// Replacing all the fields
					if ( $addField
						 || (
							( is_admin() && ( $pagenow == "post-new.php" || $pagenow == "post.php" ) )
							||
							( ! is_admin() )
						)
					) {
						$runHooks = true;

						$boxID = 'redux-' . $this->parent->args['opt_name'] . '-metabox-' . $box['id'];

						if ( isset( $box['page_template'] ) && $this->post_type == "page" ) {
							if ( ! is_array( $box['page_template'] ) ) {
								$box['page_template'] = array( $box['page_template'] );
							}
							$this->wp_links[ $boxID ]['page_template'] = isset( $this->wp_links[ $boxID ]['page_template'] ) ? wp_parse_args( $this->wp_links['page_template'], $box['page_template'] ) : $box['page_template'];
						}
						if ( isset( $box['post_format'] ) && ( in_array( $this->post_type, $this->post_types ) || $this->post_type == "" ) ) {
							if ( ! is_array( $box['post_format'] ) ) {
								$box['post_format'] = array( $box['post_format'] );
							}
							$this->wp_links[ $boxID ]['post_format'] = isset( $this->wp_links[ $boxID ]['post_format'] ) ? wp_parse_args( $this->wp_links['post_format'], $box['post_format'] ) : $box['post_format'];
						}

						$this->meta[ $this->post_id ] = $this->get_meta( $this->post_id );

						//$this->parent->options = wp_parse_args($this->meta[$this->post_id], $this->parent->options);
						foreach ( $box['sections'] as $sk => $section ) {
							if ( isset( $section['fields'] ) && ! empty( $section['fields'] ) ) {
								foreach ( $section['fields'] as $fk => $field ) {
									if ( ! isset( $field['class'] ) ) {
										$field['class']                                         = "";
										$this->boxes[ $bk ]['sections'][ $sk ]['fields'][ $fk ] = $field;
									}
									if ( stripos( $field['class'], 'redux-field-init' ) === 0 ) {
										//$field['class'] = trim( $field['class'] . ' redux-field-init' );
									}
									if ( $addField
										 || (
											( is_admin() && ( $pagenow == "post-new.php" || $pagenow == "post.php" ) )
											||
											( ! is_admin() )
										)
									) {


										if ( empty( $field['id'] ) ) {
											continue;
										}

										if ( isset( $field['default'] ) ) {
											$this->options_defaults[ $field['id'] ] = $field['default'];
										} else {
											$this->options_defaults[ $field['id'] ] = $this->_field_default( $field );
										}

										if( $box['post_types'] ){
											foreach ( $box['post_types'] as $type ) {
												$this->post_type_fields[ $type ][ $field['id'] ] = 1;
											}
										}

										if ( isset( $field['output'] ) && ! empty( $field['output'] ) ) {
											$this->output[ $field['id'] ] = isset( $this->output[ $field['id'] ] ) ? array_merge( $field['output'], $this->output[ $field['id'] ] ) : $field['output'];
										}

										// Detect what field types are being used
										if ( ! isset( $this->parent->fields[ $field['type'] ][ $field['id'] ] ) ) {
											$this->parent->fields[ $field['type'] ][ $field['id'] ] = 1;
										} else {
											$this->parent->fields[ $field['type'] ] = array( $field['id'] => 1 );
										}

										if ( ! isset( $this->options_defaults[ $field['id'] ] ) ) {
											$this->toReplace[ $field['id'] ] = $field;
										}
										//
										//if( isset( $field['default'] ) ) {
										//    $this->options_defaults[$field['id']] = $field['default'];
										//} else {
										//    $field['default'] = $this->options_defaults[$field['id']];
									}

									//} elseif (isset($field['options'])) {
									//$this->options_defaults[$field['id']] = $field['options'];
									//}

									if ( ! isset( $this->parent->options[ $field['id'] ] ) ) {
										$this->parent->sections[ ( count( $this->parent->sections ) - 1 ) ]['fields'][] = $field;
									}

									//echo 'post meta';
									//print_r($this->meta[$this->post_id]);
									//print_r($this->options[$field['id']]);
									if ( ! isset( $this->meta[ $this->post_id ][ $field['id'] ] ) ) {
										$this->meta[ $this->post_id ][ $field['id'] ] = $this->options_defaults[ $field['id'] ];
									}

									//if (!isset($this->meta[$this->post_id][$field['id']]) && isset($this->options_defaults[$field['id']])) {
									//$this->meta[$this->post_id][$field['id']] = $this->options_defaults[$field['id']];
									//}

									//$setDefaults = false;
									//if (!isset($this->parent->options[$field['id']]) || $this->parent->options[$field['id']] == $this->parent->options_defaults[$field['id']]) {
									//    $setDefaults = true;
									//}

									//if (!isset($this->meta[$this->post_id][$field['id']])) {
									//    $this->meta[$this->post_id][$field['id']][$field['id']] = $this->parent->options_defaults[$field['id']];
									//    $this->parent->options[$field['id']] = $this->parent->options_defaults[$field['id']];
									//}

									//if ( !empty($this->meta[$this->post_id]) && isset( $this->meta[$this->post_id][$field['id']] ) ) {
									//$this->parent->options[$field['id']] = $this->meta[$this->post_id][$field['id']];
									//}
									/*
									if( isset( $field['default'] ) ) {
										$this->parent->options_defaults[$field['id']] = $field['default'];
									} elseif (isset($field['options'])) {
										$this->parent->options_defaults[$field['id']] = $field['options'];
									}
									if (isset($setDefaults) && isset($field['default'])) {
										$this->parent->options[$field['id']] = $this->parent->options_defaults[$field['id']];
									}
									*/


									// Only override if it exists and it's not the default
									if ( isset( $this->meta[ $this->post_id ][ $field['id'] ] ) && isset( $field['default'] ) && $this->meta[ $this->post_id ][ $field['id'] ] == $field['default'] ) {
										//unset($this->meta[$this->post_id][$field['id']]);
									}


								}
							}
						}

					}
				}

			}

			if ( isset( $runHooks ) && $runHooks == true ) {

				//$this->parent->get_options();
				$this->parent_options = ''; //$this->parent->options;

				if ( ! empty( $this->toReplace ) ) {
					foreach ( $this->toReplace as $id => $field ) {
						add_filter( "redux/options/{$this->parent->args['opt_name']}/field/{$id}/register", array(
							$this,
							'replace_field'
						) );
					}
				}

				//$this->parent->options_defaults = wp_parse_args($this->options_defaults, $this->parent->options_defaults);

				// Override the defaults, the but options have already been grabbed
				//add_filter( "redux/options/{$this->parent->args['opt_name']}/defaults", array( $this, '_override_defaults' ) );

				//add_filter( "redux/options/{$this->args['opt_name']}/defaults", '' );
				add_filter( "redux/options/{$this->parent->args['opt_name']}/options", array(
					$this,
					'_override_options'
				) );

				add_filter( "redux/field/{$this->parent->args['opt_name']}/_can_output_css", array(
					$this,
					'_override_can_output_css'
				) );

				add_filter( "redux/field/{$this->parent->args['opt_name']}/output_css", array(
					$this,
					'_output_css'
				) );

				//add_filter( "redux/options/{$this->parent->args['opt_name']}/global_variable", array( $this, '_override_values' ) );

			}

		}

		function replace_field( $field ) {
			if ( isset( $this->toReplace[ $field['id'] ] ) ) {
				$field = $this->toReplace[ $field['id'] ];
			}

			return $field;
		}

		function _override_can_output_css( $field ) {

			if ( isset( $this->output[ $field['id'] ] ) ) {
				$field['force_output'] = true;
			}

			return $field;
		}

		function _output_css( $field ) {

			if ( isset( $this->output[ $field['id'] ] ) ) {
				$field['output'] = $this->output[ $field['id'] ];
			}

			return $field;
		}

		// Fix for wp-seo embedding an old version (RC3) of qtip. Bah.
		public function FIX_wp_seo() {
			wp_dequeue_script( 'jquery-qtip' );
			wp_deregister_script( 'jquery-qtip' );
		}

		// DEPRECATED, just for storage
		public function _override_defaults( $defaults ) {
			$defaults = wp_parse_args( $this->options_defaults, $defaults );
			foreach ( $this->options_defaults as $field => $value ) {
				if ( ! isset( $this->parent->options[ $field ] ) || ( ! isset( $defaults[ $field ] ) || ! isset( $this->parent->options[ $field ] ) || $defaults[ $field ] == $this->parent->options[ $field ] ) ) {
					$this->parent->options[ $field ] = $value;
					$this->meta[ $field ]            = $value;
				}
			}

			return wp_parse_args( $this->options_defaults, $defaults );
		}

		// Make sure the defaults are the defaults
		public function _override_options( $options ) {

			$this->parent->_default_values();
			$this->parent_defaults = $this->parent->options_defaults;

			$meta = $this->get_meta( $this->post_id );
			//print_r($meta);
			$data = wp_parse_args( $meta, $this->options_defaults );
			foreach ( $data as $key => $value ) {
				if ( isset( $meta[ $key ] ) ) {
					$data[ $key ] = $meta[ $key ];
					continue;
				}

				if ( isset( $options[ $key ] ) ) {
					//if ( isset($options[$key]) && isset($this->parent->options_defaults[$key]) && $options[$key] != $this->parent->options_defaults[$key]) {
					if ( isset( $options[ $key ] ) ) {
						$data[ $key ] = $options[ $key ];
					}
				}
			}
			$this->parent->options_defaults = wp_parse_args( $this->options_defaults, $this->parent->options_defaults );

			$options = wp_parse_args( $data, $options );

			return $options;
		}

		public function _loop_start( $the_post = array() ) {

			if ( is_admin() ) {
				return $the_post;
			}

			if ( isset( $the_post ) && is_array( $the_post ) ) {
				global $post;
				$the_post = $post;
			}

			//echo "POST ID: ".$the_post->ID;

			if ( isset( $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ] ) ) {
				$GLOBALS[ $this->parent->args['global_variable'] ] = $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ];
				unset( $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ] );
			}
			
			// Override these values if they differ from the admin panel defaults.  ;)
			if ( in_array( $the_post->post_type, $this->post_types ) ) {
				$meta = $this->get_meta( $the_post->ID );
				if ( empty( $meta ) ) {
					return;
				}
				// Backup the args
				$GLOBALS[ $this->parent->args['global_variable'] . '-loop' ] = $GLOBALS[ $this->parent->args['global_variable'] ];
				$GLOBALS[ $this->parent->args['global_variable'] ]           = wp_parse_args( $meta, $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ] );
			}
		}

		public function _loop_end() {
			if ( isset( $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ] ) ) {
				$GLOBALS[ $this->parent->args['global_variable'] ] = $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ];
				unset( $GLOBALS[ $this->parent->args['global_variable'] . '-loop' ] );
			}
		}

		public function _enqueue() {
			//$screen = get_current_screen();
			//print_r($screen->post_type);
			global $pagenow;

			$types = array();
			// Enqueue css
			if( $this->boxes ){
				foreach ( $this->boxes as $key => $box ) {
					if ( empty( $box['sections'] ) ) {
						continue;
					}
					if ( isset( $box['post_types'] ) ) {
						$types = array_merge( $box['post_types'], $types );
					}
					if ( isset( $box['post_types'] ) && ! empty( $box['post_types'] ) ) {
						if ( ! is_array( $box['post_types'] ) ) {
							$box['post_types']                 = array( $box['post_types'] );
							$this->boxes[ $key ]['post_types'] = $box['post_types'];
						}
					}
				}
			}


			if ( $pagenow == "post-new.php" || $pagenow == "post.php" ) {
				global $post;

				if ( in_array( $post->post_type, $types ) ) {
					$this->parent->transients = $this->parent->transients_check = get_transient( $this->parent->args['opt_name'] . '-transients-metaboxes' );

					if ( isset( $this->parent->transients['notices'] ) ) {
						$this->notices                              = $this->parent->transients['notices'];
						$this->parent->transients['last_save_mode'] = "metaboxes";
					}


					delete_transient( $this->parent->args['opt_name'] . '-transients-metaboxes' );
					$this->parent->_enqueue();

					do_action( "redux/metaboxes/{$this->parent->args['opt_name']}/enqueue" );

					/**
					 * Redux metaboxes CSS
					 * filter 'redux/page/{opt_name}/enqueue/redux-extension-metaboxes-css'
					 *
					 * @param string  bundled stylesheet src
					 */


					wp_enqueue_style(
						'redux-extension-metaboxes-css',
						apply_filters( "redux/metaboxes/{$this->parent->args['opt_name']}/enqueue/redux-extension-metaboxes-css", $this->_extension_url . 'extension_metaboxes.css' ),
						'',
						filemtime( $this->_extension_dir . 'extension_metaboxes.css' ), // todo - version should be based on above post-filter src
						'all'
					);

					/**
					 * Redux metaboxes JS
					 * filter 'redux/page/{opt_name}/enqueue/redux-extension-metaboxes-js
					 *
					 * @param string  bundled javscript
					 */

					wp_enqueue_script(
						'redux-extension-metaboxes-js',
						apply_filters( "redux/metaboxes/{$this->parent->args['opt_name']}/enqueue/redux-extension-metaboxes-js", $this->_extension_url . 'extension_metaboxes' . Redux_Functions::isMin() . '.js' ),
						array( 'jquery', 'redux-js' ),
						self::$version,
						'all'
					);
					// Values used by the javascript
					wp_localize_script(
						'redux-extension-metaboxes-js',
						'reduxMetaboxes',
						$this->wp_links
					);
				}

			}

		} // _enqueue()

		/* Post URLs to IDs function, supports custom post types - borrowed and modified from url_to_postid() in wp-includes/rewrite.php */
		// Taken from http://betterwp.net/wordpress-tips/url_to_postid-for-custom-post-types/
		// Customized to work with non-rewrite URLs
		// Copyright Dovy Paukstys (@dovy) of Redux Framework
		function url_to_postid( $url ) {
			global $wp_rewrite;

			if ( ! empty( $this->post_id ) ) {
				return $this->post_id;
			}

			if ( isset( $_GET['post'] ) && ! empty( $_GET['post'] ) && is_numeric( $_GET['post'] ) ) {
				return $_GET['post'];
			}

			// First, check to see if there is a 'p=N' or 'page_id=N' to match against
			if ( preg_match( '#[?&](p|page_id|attachment_id)=(\d+)#', $url, $values ) ) {
				$id = absint( $values[2] );
				if ( $id ) {
					return $id;
				}
			}

			// Check to see if we are using rewrite rules
			if ( isset( $wp_rewrite ) ) {
				$rewrite = $wp_rewrite->wp_rewrite_rules();
			}


			// Not using rewrite rules, and 'p=N' and 'page_id=N' methods failed, so we're out of options
			if ( empty( $rewrite ) ) {
				if ( isset( $_GET ) && ! empty( $_GET ) ) {

					/************************************************************************
					* ADDED: Trys checks URL for ?posttype=postname
					*************************************************************************/

					// Assign $url to $tempURL just incase. :)
					$tempUrl = $url;

					// Get rid of the #anchor
					$url_split = explode( '#', $tempUrl );
					$tempUrl = $url_split[0];

					// Get rid of URL ?query=string
					$url_query = explode( '&', $tempUrl );
					$tempUrl = $url_query[0];

					// Get rid of ? mark
					$url_query = explode( '?', $tempUrl);


					if(isset($url_query[1]) && !empty($url_query[1]) && strpos( $url_query[1], '=' )){
						$url_query = explode( '=', $url_query[1] );

						if(isset($url_query[0]) && isset($url_query[1])){
							$args = array(
								'name'      => $url_query[1],
								'post_type' => $url_query[0],
								'showposts' => 1,
							);
							
							if ( $post = get_posts( $args ) ) {
								return $post[0]->ID;
							}
						}
					}
					//END ADDITION                        
					
					//print_r($GLOBALS['wp_post_types']);
					//if (isset($GLOBALS['wp_post_types']['acme_product']))
					// Add custom rules for non-rewrite URLs
					foreach ( $GLOBALS['wp_post_types'] as $key => $value ) {
						if ( isset( $_GET[ $key ] ) && ! empty( $_GET[ $key ] ) ) {
							$args = array(
								'name'      => $_GET[ $key ],
								'post_type' => $key,
								'showposts' => 1,
							);
							if ( $post = get_posts( $args ) ) {
								return $post[0]->ID;
							}
						}
					}
				}
			}

			// Get rid of the #anchor
			$url_split = explode( '#', $url );
			$url       = $url_split[0];

			// Get rid of URL ?query=string
			$url_query = explode( '?', $url );
			$url       = $url_query[0];


			// Add 'www.' if it is absent and should be there
			if ( false !== strpos( home_url(), '://www.' ) && false === strpos( $url, '://www.' ) ) {
				$url = str_replace( '://', '://www.', $url );
			}

			// Strip 'www.' if it is present and shouldn't be
			if ( false === strpos( home_url(), '://www.' ) ) {
				$url = str_replace( '://www.', '://', $url );
			}

			// Strip 'index.php/' if we're not using path info permalinks
			if ( isset( $wp_rewrite ) && ! $wp_rewrite->using_index_permalinks() ) {
				$url = str_replace( 'index.php/', '', $url );
			}

			if ( false !== strpos( $url, home_url() ) ) {
				// Chop off http://domain.com
				$url = str_replace( home_url(), '', $url );
			} else {
				// Chop off /path/to/blog
				$home_path = parse_url( home_url() );
				$home_path = isset( $home_path['path'] ) ? $home_path['path'] : '';
				$url       = str_replace( $home_path, '', $url );
			}

			// Trim leading and lagging slashes
			$url = trim( $url, '/' );

			$request = $url;
			if ( empty( $request ) && ( ! isset( $_GET ) || empty( $_GET ) ) ) {
				return get_option( 'page_on_front' );
			}

			// Look for matches.
			$request_match = $request;


			foreach ( (array) $rewrite as $match => $query ) {

				// If the requesting file is the anchor of the match, prepend it
				// to the path info.
				if ( ! empty( $url ) && ( $url != $request ) && ( strpos( $match, $url ) === 0 ) ) {
					$request_match = $url . '/' . $request;
				}

				if ( preg_match( "!^$match!", $request_match, $matches ) ) {

					// Got a match.
					// Trim the query of everything up to the '?'.
					$query = preg_replace( "!^.+\?!", '', $query );

					// Substitute the substring matches into the query.
					$query = addslashes( WP_MatchesMapRegex::apply( $query, $matches ) );

					// Filter out non-public query vars
					global $wp;
					parse_str( $query, $query_vars );
					$query = array();
					foreach ( (array) $query_vars as $key => $value ) {
						if ( in_array( $key, $wp->public_query_vars ) ) {
							$query[ $key ] = $value;
						}
					}

					/************************************************************************
					* ADDED: $GLOBALS['wp_post_types'] doesn't seem to have custom postypes
					* Trying below to find posttypes in $rewrite rules
					*************************************************************************/

					// PostType Array
					$custom_post_type = false;
					$post_types = array();
					foreach ($rewrite as $key => $value) {
						if(preg_match('/post_type=([^&]+)/i', $value, $matched)){
							if(isset($matched[1]) && !in_array($matched[1], $post_types)){
								$post_types[] = $matched[1];
							}
						}
					}

					foreach ((array) $query_vars as $key => $value) {
						if(in_array($key, $post_types)){
							$custom_post_type = true;

							$query['post_type'] = $key;
							$query['postname'] = $value;
						}
					}

					// print_r($post_types);

					/************************************************************************
					* END ADD
					*************************************************************************/                        
					
					// Taken from class-wp.php
					foreach ( $GLOBALS['wp_post_types'] as $post_type => $t ) {
						if ( $t->query_var ) {
							$post_type_query_vars[ $t->query_var ] = $post_type;
						}
					}

					foreach ( $wp->public_query_vars as $wpvar ) {
						if ( isset( $wp->extra_query_vars[ $wpvar ] ) ) {
							$query[ $wpvar ] = $wp->extra_query_vars[ $wpvar ];
						} elseif ( isset( $_POST[ $wpvar ] ) ) {
							$query[ $wpvar ] = $_POST[ $wpvar ];
						} elseif ( isset( $_GET[ $wpvar ] ) ) {
							$query[ $wpvar ] = $_GET[ $wpvar ];
						} elseif ( isset( $query_vars[ $wpvar ] ) ) {
							$query[ $wpvar ] = $query_vars[ $wpvar ];
						}


						if ( ! empty( $query[ $wpvar ] ) ) {
							if ( ! is_array( $query[ $wpvar ] ) ) {
								$query[ $wpvar ] = (string) $query[ $wpvar ];
							} else {
								foreach ( $query[ $wpvar ] as $vkey => $v ) {
									if ( ! is_object( $v ) ) {
										$query[ $wpvar ][ $vkey ] = (string) $v;
									}
								}
							}

							if ( isset( $post_type_query_vars[ $wpvar ] ) ) {
								$query['post_type'] = $post_type_query_vars[ $wpvar ];
								$query['name']      = $query[ $wpvar ];
							}
						}
					}
					// Do the query
					if ( isset( $query['pagename'] ) && ! empty( $query['pagename'] ) ) {
						$args = array(
							'name'      => $query['pagename'],
							'post_type' => 'page',
							'showposts' => 1,
						);
						if ( $post = get_posts( $args ) ) {
							return $post[0]->ID;
						}
					}
					$query = new WP_Query( $query );

					if ( ! empty( $query->posts ) && $query->is_singular ) {
						return $query->post->ID;
					} else {
						return 0;
					}

				}
			}

			return 0;
		}

		// DEPRECATED
		public function _override_values( $options ) {
			// Override the global defaults
			$options = wp_parse_args( $this->meta[ $this->post_id ], $options );

			$this->parent->options = wp_parse_args( $options, $this->parent->options );

			return $options;

		} // _override_values()

		// DEPRECATED
		public function _default_values() {
			if ( ! empty( $this->boxes ) && empty( $this->options_defaults ) ) {
				foreach ( $this->boxes as $key => $box ) {
					if ( empty( $box['sections'] ) ) {
						continue;
					}
					// fill the cache
					foreach ( $box['sections'] as $sk => $section ) {
						if ( ! isset( $section['id'] ) ) {
							if ( ! is_numeric( $sk ) || ! isset( $section['title'] ) ) {
								$section['id'] = $sk;
							} else {
								$section['id'] = sanitize_title( $section['title'], $sk );
							}
							$this->boxes[ $key ]['sections'][ $sk ] = $section;
						}
						if ( isset( $section['fields'] ) ) {
							foreach ( $section['fields'] as $k => $field ) {
								if ( empty( $field['id'] ) ) {
									continue;
								}
								//$this->parent->used_fields[$field['type']] = isset($this->parent->used_fields[$field['type']]) ? $this->parent->used_fields[$field['type']]++ : 1;

								if ( $field['type'] == "section" && $field['indent'] == "true" ) {
									$field['class'] = isset( $field['class'] ) ? $field['class'] : '';
									$field['class'] .= "redux-section-indent-start";
									$this->boxes[ $key ]['sections'][ $sk ]['fields'][ $k ] = $field;
								}
								// Detect what field types are being used
								if ( ! isset( $this->fields[ $field['type'] ][ $field['id'] ] ) ) {
									$this->parent->fields[ $field['type'] ][ $field['id'] ] = 1;
								} else {
									$this->parent->fields[ $field['type'] ] = array( $field['id'] => 1 );
								}
								if ( isset( $field['default'] ) ) {
									$this->options_defaults[ $field['id'] ] = $field['default'];
								} elseif ( isset( $field['options'] ) ) {
									//$this->options_defaults[$field['id']] = $field['options'];
								}

							}
						}
					}
				}
			}


			//$this->options_defaults = apply_filters( 'redux/metabox/'.$this->parent->args['opt_name'].'/defaults', $this->options_defaults );

			if ( empty( $this->meta[ $this->post_id ] ) ) {
				$this->meta[ $this->post_id ] = $this->get_meta( $this->post_id );
			}

			// Add the defaults to the current meta
			//$this->meta[$this->post_id] = wp_parse_args( $this->meta[$this->post_id], $this->parent->options_defaults );

		} // _default_values()


		public function add_meta_boxes() {
			//echo "add_meta_boxes()";
			//$this->parent->get_options();
			//print_r($this->parent->options);

			if ( empty( $this->boxes ) || ! is_array( $this->boxes ) ) {
				return;
			}

			foreach ( $this->boxes as $key => $box ) {
				if ( empty( $box['sections'] ) ) {
					continue;
				}

				// Save users from themselves
				if ( isset( $box['position'] ) && ! in_array( strtolower( $box['position'] ), array(
						'normal',
						'advanced',
						'side'
					) )
				) {
					unset( $box['position'] );
				}

				if ( isset( $box['priority'] ) && ! in_array( strtolower( $box['priority'] ), array(
						'high',
						'core',
						'default',
						'low'
					) )
				) {
					unset( $box['priority'] );
				}

				$defaults = array(
					'id'         => $key . '-' . $this->parent->args['opt_name'],
					'post_types' => array( 'page', 'post' ),
					'position'   => 'normal',
					'priority'   => 'high',
				);

				$box = wp_parse_args( $box, $defaults );
				if ( isset( $box['post_types'] ) && ! empty( $box['post_types'] ) ) {
					foreach ( $box['post_types'] as $posttype ) {
						if ( isset( $box['title'] ) ) {
							$title = $box['title'];
						} else {
							if ( isset( $box['sections'] ) && count( $box['sections'] ) == 1 && isset( $box['sections'][0]['fields'] ) && count( $box['sections'][0]['fields'] ) == 1 && isset( $box['sections'][0]['fields'][0]['title'] ) ) {
								// If only one field in this box
								$title = $box['sections'][0]['fields'][0]['title'];
							} else {
								$title = ucfirst( $posttype ) . " " . __( 'Options', 'redux-framework' );
							}

						}
						$args = array(
							'position' => $box['position'],
							'sections' => $box['sections']
						);
						// Override the parent args on a metabox level
						if ( ! isset( $this->orig_args ) || empty( $this->orig_args ) ) {
							$this->orig_args = $this->parent->args;
						}
						if ( isset( $box['args'] ) ) {
							$this->parent->args = wp_parse_args( $box['args'], $this->orig_args );
						} else if ( $this->parent->args != $this->orig_args ) {
							$this->parent->args = $this->orig_args;
						}

						add_meta_box( 'redux-' . $this->parent->args['opt_name'] . '-metabox-' . $box['id'], $title, array(
							$this,
							'generate_boxes'
						), $posttype, $box['position'], $box['priority'], $args );
					}
				}
			}
		} // add_meta_boxes()

		function _field_default( $field_id ) {

			if ( ! isset( $this->parent->options_defaults ) ) {
				$this->parent->options_defaults = $this->parent->_default_values();
			}

			if ( ! isset( $this->parent->options ) || empty( $this->parent->options ) ) {
				$this->parent->get_options();
			}

			$this->options = $this->parent->options;

			if ( isset( $this->parent->options[ $field_id['id'] ] ) && isset( $this->parent->options_defaults[ $field_id['id'] ] ) && $this->parent->options[ $field_id['id'] ] != $this->parent->options_defaults[ $field_id['id'] ] ) {
				//print_r($this->parent->options[$field_id['id']]);
				return $this->parent->options[ $field_id['id'] ];
			} else {
				if ( empty( $this->options_defaults ) ) {
					$this->_default_values(); // fill cache
				}

				$data = '';
				if ( ! empty( $this->options_defaults ) ) {
					$data = isset( $this->options_defaults[ $field_id['id'] ] ) ? $this->options_defaults[ $field_id['id'] ] : '';
				}

				if ( empty( $data ) && isset( $this->parent->options_defaults[ $field_id['id'] ] ) ) {
					//$data = $this->parent->options_defaults[$field_id['id']];
					$data = isset( $this->parent->options_defaults[ $field_id['id'] ] ) ? $this->parent->options_defaults[ $field_id['id'] ] : '';
				}

				return $data;
			}

		} // _field_default()

		// Function to get and cache the post meta.
		function get_meta( $id ) {

			if ( ! isset( $this->meta[ $id ] ) ) {
				$this->meta[ $id ] = array();
				$oData             = get_post_meta( $id );
				
				if ( ! empty( $oData ) ) {
					foreach ( $oData as $key => $value ) {
						if ( count( $value ) == 1 ) {
							$this->meta[ $id ][ $key ] = maybe_unserialize( $value[0] );
						} else {
							$new_value = array_map( 'maybe_unserialize', $value );
							
							if (is_array($new_value)) {
								$this->meta[ $id ][ $key ] = $new_value[0];
							} else {
								$this->meta[ $id ][ $key ] = $new_value;
							}
						}
					}
				}

				if ( isset( $this->meta[ $id ][ $this->parent->args['opt_name'] ] ) ) {
					$data = maybe_unserialize( $this->meta[ $id ][ $this->parent->args['opt_name'] ] );
					foreach ( $data as $key => $value ) {
						$this->meta[ $id ][ $key ] = $value;
						update_post_meta( $id, $key, $value );
					}
					unset( $this->meta[ $id ][ $this->parent->args['opt_name'] ] );
					delete_post_meta( $id, $this->parent->args['opt_name'] );
				}
			}

			return $this->meta[ $id ];
		}

		function get_values( $thePost, $meta_key = "" ) {
			// Override these values if they differ from the admin panel defaults.  ;)
			if ( !empty($thePost) && in_array( $thePost->post_type, $this->post_types ) ) {
				if ( isset( $this->post_type_values[ $thePost->post_type ] ) ) {
					$meta = $this->post_type_fields[ $thePost->post_type ];
				} else {
					$defaults = array();
					foreach ( $this->post_type_fields[ $thePost->post_type ] as $key => $null ) {
						if ( isset( $this->options_defaults[ $key ] ) ) {
							$defaults[ $key ] = $this->options_defaults[ $key ];
						}
					}
					$meta                                          = wp_parse_args( $this->get_meta( $thePost->ID ), $defaults );
					$this->post_type_fields[ $thePost->post_type ] = $meta;
				}


				if ( ! empty( $meta_key ) ) {
					return $meta[ $meta_key ];
				} else {
					return $meta;
				}
			}

			return;
		}

		function generate_boxes( $post, $metabox ) {
			global $wpdb;

			$sections = $metabox['args']['sections'];

			wp_nonce_field( 'redux_metaboxes_meta_nonce', 'redux_metaboxes_meta_nonce' );

			wp_dequeue_script( 'json-view-js' );

			$sidebar = true;
			if ( $metabox['args']['position'] == "side" || count( $sections ) == 1 || ( isset( $metabox['args']['sidebar'] ) && $metabox['args']['sidebar'] === false ) ) {
				$sidebar = false; // Show the section dividers or not
			}
			//$this->parent->options = wp_parse_args(get_post_meta( $post->ID, $this->parent->args['opt_name'], true ), $this->parent->options);
			//$data = $this->get_meta( $post->ID );

//print_r($data);
			?>

			<div
				class="redux-container<?php echo ( $sidebar ) ? ' redux-has-sections' : ' redux-no-sections'; ?> redux-box-<?php echo $metabox['args']['position']; ?>">
				<div class="redux-notices">
					<?php if ( $sidebar ) : ?>
						<div class="saved_notice admin-notice notice-blue" style="display:none;">
							<strong><?php echo apply_filters( "redux-imported-text-{$this->parent->args['opt_name']}", __( 'Settings Imported!', 'redux-framework' ) ) ?></strong>
						</div>
						<div class="redux-save-warn notice-yellow">
							<strong><?php echo apply_filters( "redux-changed-text-{$this->parent->args['opt_name']}", __( 'Settings have changed, you should save them!', 'redux-framework' ) ) ?></strong>
						</div>
					<?php endif; ?>
					<div class="redux-field-errors notice-red">
						<strong><span></span> <?php echo __( 'error(s) were found!', 'redux-framework' ) ?></strong>
					</div>
					<div class="redux-field-warnings notice-yellow">
						<strong><span></span> <?php echo __( 'warning(s) were found!', 'redux-framework' ) ?>
						</strong></div>
				</div>
				<?php
					echo '<a href="javascript:void(0);" class="expand_options hide" style="display:none;">' . __( 'Expand', 'redux-framework' ) . '</a>';
					if ( $sidebar ) {
						?>
						<div class="redux-sidebar">
							<ul class="redux-group-menu">
								<?php
									foreach ( $sections as $sKey => $section ) {
										echo $this->parent->section_menu( $sKey, $section, '_box_' . $metabox['id'], $sections );
									}
								?>
							</ul>
						</div>
					<?php } ?>

				<div class="redux-main">

					<?php

						$updateLocalize = false;

						foreach ( $sections as $sKey => $section ) :

							if ( isset( $section['fields'] ) && ! empty( $section['fields'] ) ) {

								if ( isset( $section['args'] ) ) {
									$this->parent->args = wp_parse_args( $section['args'], $this->orig_args );
								} else if ( $this->parent->args != $this->orig_args ) {
									$this->parent->args = $this->orig_args;
								}

								$hide             = $sidebar ? "" : ' display-group';
								$section['class'] = isset( $section['class'] ) ? ' ' . $section['class'] : '';
								echo '<div id="' . $sKey . '_box_' . $metabox['id'] . '_section_group' . '" class="redux-group-tab' . $section['class'] . ' redux_metabox_panel' . $hide . '">';
								//}
								if ( isset( $section['title'] ) && ! empty( $section['title'] ) ) {
									//if ( count( $sections ) == 1 && isset( $section[0]['fields'] ) && count( $section[0]['fields'] ) == 1 && isset( $section[0]['fields'][0]['title'] ) ) {
									echo '<h3 class="redux-section-title">' . $section['title'] . '</h3>';
									//}
								}

								if ( isset( $section['desc'] ) && ! empty( $section['desc'] ) ) {
									echo '<div class="redux-section-desc">' . $section['desc'] . '</div>';
								}
								echo '<table class="form-table"><tbody>';
								foreach ( $section['fields'] as $fKey => $field ) {
									$field['name'] = $this->parent->args['opt_name'] . '[' . $field['id'] . ']';
									echo '<tr valign="top">';


									$th = $this->parent->get_header_html( $field );

									if ( $sidebar ) {
										if ( ! ( isset( $metabox['args']['sections'] ) && count( $metabox['args']['sections'] ) == 1 && isset( $metabox['args']['sections'][0]['fields'] ) && count( $metabox['args']['sections'][0]['fields'] ) == 1 ) && isset( $field['title'] ) ) {
											echo '<th scope="row">';
											if ( ! empty( $th ) ) {
												echo $th;
											}
											echo '</th>';
											echo '<td>';
										}
									} else {
										//<i style="float:right; " class="elusive el-icon-address-book"></i>  //hints for right metaboxes
										echo '<td>' . $th . '';
									}

									if ( $field['type'] == "section" && $field['indent'] == "true" ) {
										$field['class'] = isset( $field['class'] ) ? $field['class'] : '';
										$field['class'] .= "redux-section-indent-start";
										//$this->sections[$sk]['fields'][$k] = $field;
									}

									//if (!isset($this->parent->options[$field['id']])) {
									//    $this->parent->options[$field['id']] = "";
									//}
									if ( ! isset( $this->meta[ $this->post_id ][ $field['id'] ] ) ) {
										$this->meta[ $this->post_id ][ $field['id'] ] = "";
									}

//print_r($this->options_defaults[$field['id']]);s
//print_r($this->options[$field['id']]);
									//print_r($this->meta[$this->post_id][$field['id']]);

									$this->parent->_field_input( $field, $this->meta[ $this->post_id ][ $field['id'] ] );
									echo '</td></tr>';
								}
								echo '</tbody></table>';
							}
							//if ( $sidebar ) {
							echo '</div>';
							//}
						endforeach; ?>
				</div>
				<div class="clear"></div>
			</div>
		<?php

		} // generate_boxes()

		/**
		 * Save meta boxes
		 * Runs when a post is saved and does an action which the write panel save scripts can hook into.
		 *
		 * @access public
		 *
		 * @param mixed $post_id
		 * @param mixed $post
		 *
		 * @return void
		 */
		function meta_boxes_save( $post_id, $post ) {

			// Check if our nonce is set.
			if ( ! isset( $_POST['redux_metaboxes_meta_nonce'] ) ) {
				return $post_id;
			}

			$meta = $this->get_meta($post_id);

			$nonce = $_POST['redux_metaboxes_meta_nonce'];
			// Verify that the nonce is valid.
			// Validate fields (if needed)
			//$plugin_options = $this->_validate_values( $plugin_options, $this->options );

			if ( ! wp_verify_nonce( $nonce, 'redux_metaboxes_meta_nonce' ) ) {
				return $post_id;
			}

			// If this is an autosave, our form has not been submitted, so we don't want to do anything.
			if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return $post_id;
			}

			// Check the user's permissions, even allowing custom capabilities
			$obj = get_post_type_object( $post->post_type );
			if ( ! current_user_can( $obj->cap->edit_post, $post_id ) ) {
				return $post_id;
			}

			// Import
			if ( isset( $_POST[ $this->parent->args['opt_name'] ]['import_code'] ) && ! empty( $_POST[ $this->parent->args['opt_name'] ]['import_code'] ) ) {
				$import = json_decode( stripslashes( $_POST[ $this->parent->args['opt_name'] ]['import_code'] ), true );
				unset( $_POST[ $this->parent->args['opt_name'] ]['import_code'] );
				foreach ( $_POST[ $this->parent->args['opt_name'] ] as $key => $value ) {
					if ( ! isset( $import[ $key ] ) ) {
						$import[ $key ] = $value;
					}
				}
				$_POST[ $this->parent->args['opt_name'] ] = $import;
			}

			$toSave    = array();
			$toCompare = array();
			$toDelete  = array();


			foreach ( $_POST[ $this->parent->args['opt_name'] ] as $key => $value ) {
				// Have to remove the escaping for array comparison
				if ( is_array( $value ) ) {
					foreach ( $value as $k => $v ) {
						if ( ! is_array( $v ) ) {
							$value[ $k ] = stripslashes( $v );
						}
					}
				}

				$save = true;

				//parent_options
				if ( isset( $this->options_defaults[ $key ] ) && $value == $this->options_defaults[ $key ] ) {
					$save = false;
				}

				if ( $save && isset( $this->parent_options[ $key ] ) && $this->parent_options[ $key ] != $value ) {
					$save = false;
				}

				if ( $save && ! isset( $this->parent_options[ $key ] ) && isset( $this->parent_defaults[ $key ] ) && $this->parent_defaults[ $key ] == $value ) {
					//$save = false;
				}

				if ( $save ) {
					$toSave[ $key ]    = $value;
					$toCompare[ $key ] = isset( $this->parent->options[ $key ] ) ? $this->parent->options[ $key ] : "";
				} else {
					$toDelete[ $key ] = $value;
				}

			}


			$validate = $this->parent->_validate_values( $toSave, $toCompare, $this->sections );

			// Validate fields (if needed)
			foreach ( $toSave as $key => $value ) {
				if ( isset( $validate[ $key ] ) && $validate[ $key ] != $toSave[ $key ] ) {
					if ( isset( $this->parent->options[ $key ] ) && $validate[ $key ] == $this->parent->options[ $key ] ) {
						unset( $toSave[ $key ] );
					} else {
						$toSave[ $key ] = $validate[ $key ];
					}
				}
			}


			if ( ! empty( $this->parent->errors ) || ! empty( $this->parent->warnings ) ) {
				$this->parent->transients['notices'] = ( isset( $this->parent->transients['notices'] ) && is_array( $this->parent->transients['notices'] ) ) ? $this->parent->transients['notices'] : array();
				if ( ! isset( $this->parent->transients['notices']['errors'] ) || $this->parent->transients['notices']['errors'] != $this->parent->errors ) {
					$this->parent->transients['notices']['errors'] = $this->parent->errors;
					$updateTransients                              = true;
				}
				if ( ! isset( $this->parent->transients['notices']['warnings'] ) || $this->parent->transients['notices']['warnings'] != $this->parent->warnings ) {
					$this->parent->transients['notices']['warnings'] = $this->parent->warnings;
					$updateTransients                                = true;
				}
				if ( isset( $updateTransients ) ) {
					$this->parent->transients['notices']['override'] = 1;
					set_transient( $this->parent->args['opt_name'] . '-transients-metaboxes', $this->parent->transients );
				}
			}
			//exit();
			$check = $this->post_type_fields[ $_POST['post_type'] ];

			foreach ( $toSave as $key => $value ) {
				$prev_value = isset( $this->meta[ $post_id ][ $key ] ) ? $this->meta[ $post_id ][ $key ] : '';
				if ( isset( $check[ $key ] ) ) {
					unset( $check[ $key ] );
				}
				update_post_meta( $post_id, $key, $value, $prev_value );
			}
			
			foreach ( $toDelete as $key => $value ) {
				if ( isset( $check[ $key ] ) ) {
					unset( $check[ $key ] );
				}
				$prev_value = isset( $this->meta[ $post_id ][ $key ] ) ? $this->meta[ $post_id ][ $key ] : '';
				delete_post_meta( $post_id, $key, $prev_value );
			}

			if(isset($check)){
				foreach ( $check as $key => $value ) {
					delete_post_meta( $post_id, $key );
				}
			}

			//update_post_meta( $post_id, $this->parent->args['opt_name'], $toSave );
			//print_r($toSave);
			//exit();
		} // meta_boxes_save()


		/**
		 * Some functions, like the term recount, require the visibility to be set prior. Lets save that here.
		 *
		 * @access public
		 *
		 * @param mixed $post_id
		 *
		 * @return void
		 */
		function pre_post_update( $post_id ) {
			if ( isset( $_POST['_visibility'] ) ) {
				update_post_meta( $post_id, '_visibility', stripslashes( $_POST['_visibility'] ) );
			}
			if ( isset( $_POST['_stock_status'] ) ) {
				update_post_meta( $post_id, '_stock_status', stripslashes( $_POST['_stock_status'] ) );
			}
		} // pre_post_update()

		/**
		 * Show any stored error messages.
		 *
		 * @access public
		 * @return void
		 */
		function meta_boxes_show_errors() {
			if ( isset( $this->notices['errors'] ) && ! empty( $this->notices['errors'] ) ) {
				echo '<div id="redux_metaboxes_errors" class="error fade">';
				echo '<p><strong><span></span> ' . count( $this->notices['errors'] ) . ' ' . __( 'error(s) were found!', 'redux-framework' ) . '</strong></p>';
				echo '</div>';
			}
			if ( isset( $this->notices['warnings'] ) && ! empty( $this->notices['warnings'] ) ) {
				echo '<div id="redux_metaboxes_warnings" class="error fade" style="border-left-color: #E8E20C;">';
				echo '<p><strong><span></span> ' . count( $this->notices['warnings'] ) . ' ' . __( 'warnings(s) were found!', 'redux-framework' ) . '</strong></p>';
				echo '</div>';
			}
		} // meta_boxes_show_errors()

	} // class ReduxFramework_extension_metaboxes

} // if ( !class_exists( 'ReduxFramework_extension_metaboxes' ) )


if ( ! function_exists( 'redux_metaboxes_loop_start' ) ) {
	function redux_metaboxes_loop_start( $opt_name, $the_post = array() ) {
		$redux     = ReduxFrameworkInstances::get_instance( $opt_name );
		$metaboxes = $redux->extensions['metaboxes'];
		$metaboxes->_loop_start( $the_post );
	}
}

if ( ! function_exists( 'redux_metaboxes_loop_end' ) ) {
	function redux_metaboxes_loop_end( $opt_name, $the_post = array() ) {
		$redux     = ReduxFrameworkInstances::get_instance( $opt_name );
		$metaboxes = $redux->extensions['metaboxes'];

		$metaboxes->_loop_end();
	}
}


if ( ! function_exists( 'redux_post_meta' ) ) {
	function redux_post_meta( $opt_name = "", $thePost = array(), $meta_key = "" ) {
		if ( empty( $opt_name ) ) {
			return;
		}
		global $post;
		$redux     = ReduxFrameworkInstances::get_instance( $opt_name );
		$metaboxes = $redux->extensions['metaboxes'];
		if ( isset( $thePost ) && is_array( $thePost ) ) {
			$thePost = $post;
		} else if ( is_integer( $thePost ) ) {
			$thePost = get_post( $thePost );
		} else if ( ! is_object( $thePost ) ) {
			$thePost = $post;
		}

		return $metaboxes->get_values( $thePost, $meta_key );


	}

}

add_action('redux/metaboxes/modern_options/boxes',  'modern_redux_add_metaboxes' );

function modern_redux_add_metaboxes($metaboxes) {
	// Declare your sections
	if(isset($_GET['post'])){
		$post_type = get_post_type($_GET['post']);
	}elseif(isset($_GET['post_type'])){
		$post_type = $_GET['post_type'];
	}else{
		$post_type = '';
	}
	
	global $wp_filesystem;
	$footerPreview = $wp_filesystem->get_contents( dirname(dirname(dirname(dirname( __FILE__ )))) . '/footer-preview.html' );
	$topHeaderPreview = $wp_filesystem->get_contents( dirname(dirname(dirname(dirname( __FILE__ )))) . '/topheader-preview.html' );
		
	$boxSections = array();
	
	$boxSections[] = array(
		'title'         => __('Top Header', 'modern'),
		'icon'          => 'el el-minus',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
				array(
					'id'       => 'modern_section-topbar-start',
					'type'     => 'section',
					'title'    => __( 'Override', 'modern' ),
					'subtitle' => __( 'You can override all the Top Header related settings.', 'modern' ),
					'indent'   => true,
				),
				array(
					'id'       => 'modern_override_preheader',
					'type'     => 'switch',
					'title'    => 'Override Top Header',
					'default'  => false
				),
				array(
				   'id' => 'section-modern-topheader-example-start',
				   'type' => 'section',
				   'title' => __('Example', 'modern'),
				   'subtitle' => __('Top header will be visible before the main header. You can add here some general info like Email, Phone, Social Icons etc. We have attached some screenshots of basic headers but you can create more according to your needs.', 'modern'),
				   'indent' => true 
				),
				array(
					'id'       => 'modern_top_header_preview',
					'type'     => 'raw',
					'content'  => $topHeaderPreview,
				),
				array(
					'id'       => 'modern_section-topbar-main-start',
					'type'     => 'section',
					'title'    => __( 'Main Settings', 'modern' ),
					'indent'   => true,
					'required' => array( 'modern_override_preheader', '=', true )
				),
				array(
					'id'       => 'modern_top_header',
					'type'     => 'switch',
					'title'    => 'Top Header Show/Hide',
					'desc' => __( 'Top-header will not work with toggle header.', 'modern' ),
					'default'  => true,
				),
				array(
					'id'      => 'modern-preheader-sorter',
					'type'    => 'sorter',
					'title'   => 'Top Header Manager',
					'desc'    => 'You can enable only three elements at a time.',
					'options' => array(
						'enabled'  => array(
							'button'   => 'Button',
							'info' => 'General Info',
							'social' => 'Social Icons'
						),
						'disabled' => array(
							'news_slider'     => 'News Slider',
							'links'   => 'Page Links',
							'basic_icons'   => 'Basic Icons'
						)
					),
					'required' => array( 'modern_override_preheader', '=', true )
				),
				array(
					'id'             => 'modern_topbar_padding',
					'type'           => 'spacing',
					'mode'           => 'padding',
					'units'          => array( 'em', 'px', '%' ), 
					'units_extended' => 'true', 
					'right'          => false,
					'left'           => false,
					'title'          => __( 'Padding', 'modern' ),
				),
				array(
					'id'       => 'modern_header_topbar_bg',
					'type'     => 'color',
					'title'    => __( 'Topbar Background Color', 'modern' ),
					'desc' => __( 'Change topbar header background color', 'modern' ),
					'default'  => '#232323',
					'mode'     => 'background',
				),
				array(
					'id'       => 'modern_header_topbar_color',
					'type'     => 'color',
					'title'    => __( 'Topbar Text Color', 'modern' ),
					'desc' => __( 'Change topbar header color', 'modern' ),
					'default'  => '#ffffff',
				),
				array(
					'id'       => 'modern_preheader_layout',
					'type'     => 'select',
					'title'    => __( 'Width', 'modern' ),
					'options'  => array(
						'wide' => 'Wide',
						'narrow' => 'Narrow'
					),
					'default'  => 'wide',
				),				
				array(
				   'id' => 'section-prebutton-start',
				   'type' => 'section',
				   'title' => __('Button Settings', 'modern'),
				   'indent' => true,
				   'required' => array( 'modern_override_preheader', '=', true )
			   ),
				array(
					'id'       => 'modern_pre_button_text',
					'type'     => 'text',
					'title'    => __( 'Button Text', 'modern' ),
					'desc'	   => __('Enter button text.','modern'),
					'default'  => __('Get A Quote','modern'),
				),
				array(
					'id'       => 'modern_pre_button_link',
					'type'     => 'text',
					'title'    => __( 'Button Link', 'modern' ),
					'desc'	   => __('Enter button link.','modern'),
					'default'  => __('#','modern'),
				),
				array(
					'id'             => 'modern_pre_btn_brdr_radi',
					'type'           => 'text',
					'title'          => __('Border Radius', 'modern'),
					'desc'          => __('Example: 10px 10px 10px 10px OR 10px 20px, Enter the value in the given format, you can change the numeric values.Please don\'t add comma(,) between the values.', 'modern')
				),
				
				array(
				"type" => "select",
				"title" => __( "Color Style", "modern" ),
				"id" => "mv4_pre_header_btn_color_style",
				'options'  => array( 'solid' => 'Solid', 'gradient' => 'Gradient' ),
				'default' => 'solid',
			 ),
			 array(
				"type"  => "color",		
				"title" => __( "Background Color", "modern" ),
				"id" 	=> "mv4_pre_header_btn_back_color",
				'default' => '#5575e3',
				'required'    => array('mv4_pre_header_btn_color_style','equals','solid')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 1", "modern" ),
				"id" => "mv4_pre_header_btn_grad_color1",
				'required'    => array('mv4_pre_header_btn_color_style','equals','gradient')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 2", "modern" ),
				"id" => "mv4_pre_header_btn_grad_color2",
				'required'    => array('mv4_pre_header_btn_color_style','equals','gradient')
			  ),
			  array(
				"type" => "text",	
				"title" => __("Percent One",'modern'),
				"id" => "mv4_pre_header_btn_gra_per1",
				'required'    => array('mv4_pre_header_btn_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "text",
				"title" => __("Percent Two",'modern'),
				"id" => "mv4_pre_header_btn_gra_per2",
				'required'    => array('mv4_pre_header_btn_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "select",					
				"title" => __( "Gradient Type", "modern" ),
				"id" => "mv4_pre_header_btn_gra_type",
				'required'    => array('mv4_pre_header_btn_color_style','equals','gradient'),
				"options"		  => array( "select" => 'Select',"vertical" => 'Vertical', "horizontal" => "Horizontal", "diago_up_down" => "Diagonal Up/Diagonal Down" ),
			 ),
			 array(
				"type" => "text",
				"title" => __("Degree",'modern'),
				"id" => "mv4_pre_header_btn_gra_degree",
				'required'    => array('pre_header_btn_gra_type','equals','diago_up_down'),
				"desc" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "color",		
				"title" => __( "Text Color", "modern" ),
				"id" => "mv4_pre_header_btn_text_color",
				'default' => '#ffffff',
			  ),
			array(
				"type" => "checkbox",
				"title" => __("Hover", "modern"),
				"id"   => "mv4_pre_header_btn_hover_chk",
			 ),
			 array(
				"type" => "select",
				"title" => __( "Color Style", "modern" ),
				"id" => "mv4_pre_header_btn_hov_color_style",
				'options'  => array( 'solid' => 'Solid', 'gradient' => 'Gradient' ),
				'default' => 'solid',
				'required'    => array('mv4_pre_header_btn_hover_chk','equals',true)
			 ),
			 array(
				"type"  => "color",		
				"title" => __( "Background Color", "modern" ),
				"id" 	=> "mv4_pre_header_btn_hov_back_color",
				'default' => '#ffffff',
				'required'    => array('mv4_pre_header_btn_hov_color_style','equals','solid')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 1", "modern" ),
				"id" => "mv4_pre_header_btn_hov_grad_color1",
				'required'    => array('mv4_pre_header_btn_hov_color_style','equals','gradient')
			  ),
			  array(
				"type" => "color",	
				"title" => __( "Gradient Color 2", "modern" ),
				"id" => "mv4_pre_header_btn_hov_grad_color2",
				'required'    => array('mv4_pre_header_btn_hov_color_style','equals','gradient')
			  ),
			  array(
				"type" => "text",	
				"title" => __("Percent One",'modern'),
				"id" => "mv4_pre_header_btn_hov_gra_per1",
				'required'    => array('mv4_pre_header_btn_hov_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "text",
				"title" => __("Percent Two",'modern'),
				"id" => "mv4_pre_header_btn_hov_gra_per2",
				'required'    => array('mv4_pre_header_btn_hov_color_style','equals','gradient'),
				"desc" => __("Please enter percentage value here(Ex: 20,30,100,do not add % sign after the value).",'modern')
			 ),
			 array(
				"type" => "select",					
				"title" => __( "Gradient Type", "modern" ),
				"id" => "mv4_pre_header_btn_hov_gra_type",
				'required'    => array('mv4_pre_header_btn_hov_color_style','equals','gradient'),
				"options"		  => array( "select" => 'Select',"vertical" => 'Vertical', "horizontal" => "Horizontal", "diago_up_down" => "Diagonal Up/Diagonal Down" ),
			 ),
			 array(
				"type" => "text",
				"title" => __("Degree",'modern'),
				"id" => "mv4_pre_header_btn_hov_gra_degree",
				'required'    => array('pre_header_btn_hov_gra_type','equals','diago_up_down'),
				"desc" => __("Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.",'modern')
			 ),
			 array(
				"type" => "color",		
				"title" => __( "Text Color", "modern" ),
				"id" => "mv4_pre_header_btn_hov_text_color",
				'default' => '#5575e3',
				'required'    => array('mv4_pre_header_btn_hover_chk','equals',true)
			  ),
			  
				array(
				   'id' => 'section-preinfo-start',
				   'type' => 'section',
				   'title' => __('General Info Settings', 'modern'),
				   'indent' => true,
				   'required' => array( 'modern_override_preheader', '=', true )
			   ),
			   
			   array(
					'id'       => 'modern_top_notice1',
					'type'     => 'text',
					'title'    => __( 'First Notice', 'modern' ),
				),
				array(
					'id'       => 'modern_top_notice2',
					'type'     => 'text',
					'title'    => __( 'Second Notice', 'modern' ),
				),
				array(
					'id'       => 'modern_top_icon1',
					'type'     => 'text',
					'title'    => __( 'Icon For First Noticce', 'modern' ),
					'desc'	   => __('<a href="https://fontawesome.com/v4.7.0/icons/">Get Your Icon</a> Past icon class here Example: fa fa-car','modern'),			 
				),
				array(
					'id'       => 'modern_top_icon2',
					'type'     => 'text',
					'title'    => __( 'Icon For Second Noticce', 'modern' ),
					'desc'	   => __('<a href="https://fontawesome.com/v4.7.0/icons/">Get Your Icon</a> Past icon class here Example: fa fa-car','modern'),					 
				),
				array(
					'id'       => 'modern_top_icon_clr',
					'type'     => 'color',
					'title'    => __( 'Both Icon Color', 'modern' ),
				),
				
				array(
				   'id' => 'section-preslider-start',
				   'type' => 'section',
				   'title' => __('News Slider Settings', 'modern'),
				   'indent' => true,
				   'required' => array( 'modern_override_preheader', '=', true )
			   ),
				array(
					'id'       => 'modern_slider_heading',
					'type'     => 'text',
					'title'    => __( 'Slider Heading', 'modern' ),
					'desc'	   => __('Enter Heading for text slider.','modern'),
					'indent'   => true,
				),
				array(
					'id'       => 'modern_news_posts',
					'type'     => 'select',
					'data'     => 'posts',
					'multi'    => true,
					'title'    => __( 'Slider Posts', 'modern' ),
				),
				array(
					'id'       => 'modern_slider_headbackclr',
					'type'     => 'color',
					'title'    => __( 'Slider Heading Background Color', 'modern' ),
				),
				array(
					'id'       => 'modern_slider_headtxtclr',
					'type'     => 'color',
					'title'    => __( 'Slider Heading Text Color', 'modern' ),
				),		
				array(
				   'id' => 'section-prepages-start',
				   'type' => 'section',
				   'title' => __('Page Links Settings', 'modern'),
				   'indent' => true,
				   'required' => array( 'modern_override_preheader', '=', true )
			   ),
			   array(
					'id'       => 'modern_topbar_pages',
					'type'     => 'select',
					'data'     => 'pages',
					'multi'    => true,
					'title'    => __( 'Topbar Page Links', 'modern' ),
					'desc' => __( 'This settings will not work for Corporate and Corporate Narrow herder style.', 'modern' ),
				),
				array(
					'id'       => 'modern_topbar_page_link_color_Text',
					'type'     => 'color',
					'title'    => __( 'Topbar Page Link Text Color', 'modern' ),
					'desc' => __( 'Change page link text color', 'modern' ),
					'default'  => '#e0e0e0',
				),
				array(
					'id'       => 'modern_topbar_page_link_bg_color_Text',
					'type'     => 'color',
					'title'    => __( 'Topbar Page Link Text Hover Color', 'modern' ),
					'desc' => __( 'Change page link text hover color', 'modern' ),
					'default'  => '#0eb2ff',
				),
				
		),
	);
	
	$boxSections[] = array(
		'title'         => __('Main Menu', 'modern'),
		'icon'          => 'dashicons dashicons-archive', // Only used with metabox position normal or advanced
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				'id'       => 'modern_section-nav-start',
				'type'     => 'section',
				'title'    => __( 'Override', 'modern' ),
				'subtitle' => __( 'You can override all the Main Menu related settings.', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'modern_override_header',
				'type'     => 'switch',
				'title'    => 'Override Main Menu',
				'default'  => false
			),
			array(
			   'id' => 'modern-section-navigatoin-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true,
			   'required' => array( array( 'modern_override_header', '=', true ) )
		   ),
			array(
				'id'       => 'modern_header_switch',
				'type'     => 'switch',
				'title'    => 'Main Menu',
				'default'  => false,
				'required' => array( array( 'modern_override_header', '=', true ) )
			),
			array(
				'id'       => 'modern_site_logo',
				'type'     => 'media',
				'url'      => true,
				'title'    => __( 'Site Logo', 'modern' ),
				'default'  => array( 'url' => get_template_directory_uri() . '/assets/images/modern-logo.png' ),
				'required' => array( array( 'modern_override_header', '=', true ) )
			),
			array(
				'id'       => 'modern_site_favicon',
				'type'     => 'media',
				'url'      => true,
				'title'    => __( 'Site Favicon Icon', 'modern' ),
				'required' => array( array( 'modern_override_header', '=', true ) )
			),
			array(
				'id'       => 'modern_header',
				'type'     => 'image_select',
				'title'    => __('Main Menu Style', 'modern'),
				'desc'     => __('Set Main Menu from here <a href="'.esc_url(admin_url()).'nav-menus.php">Nav Menu</a>', 'modern'),
					'options'  => array(
						'default' => array(
							'alt'   => 'Default', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/default_header.jpg'
						),
						'transparent' => array(
							'alt'   => 'Transparent', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/transparent_header.jpg'
						),
						'multi-color' => array(
							'alt'   => 'Multi Color', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/multi-color-header.jpg'
						),
						'toggle-header' => array(
							'alt'   => 'Toggle', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/toggle_header.jpg'
						),
						'capsule-header' => array(
							'alt'   => 'Capsule Header', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/capsule_header.jpg'
						),
						'center-logo' => array(
							'alt'   => 'Centered Logo', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/center_logo_header.jpg'
						),
						'center-large-logo' => array(
							'alt'   => 'Centered Large Logo', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/center_large_logo.jpg'
						),
						'left-large-logo' => array(
							'alt'   => 'Left Large Logo', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/left_larger_logo.jpg'
						),
						'skew-header' => array(
							'alt'   => 'Skew Header', 
							'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/skew_header.jpg'
						),
					),
					'default' => 'default',
				'required' => array( array( 'modern_override_header', '=', true ) )
			),
			array(
			'id'       => 'modern_toggle_header_position',
			'type'     => 'select',
			'title'    => __( 'Toggle Menu Position', 'modern' ),
			'desc'     => __('Select position where you want to show the Main Menu.', 'modern'),
			'options'  => array(
				'header-left' => 'Left',
				'header-right' => 'Right',
				'header-top' => 'Top',
				'header-bottom' => 'Bottom',
				'header-center' => 'Center'
			),
			'default'  => 'header-top',
			'required' => array( 'modern_header', '=', array('toggle-header') )
		),
			array(
				'id'       => 'modern_social_box',
				'type'     => 'color',
				'title'    => __( 'Social Box Color', 'modern' ),
				'desc'     => __('Change social box background color.', 'modern'),
				'required' => array( 'modern_toggle_header_position', '=', array('header-top','header-bottom') )
			),
			array(
				'id'       => 'modern_tgl_scl_icn_clr',
				'type'     => 'color',
				'title'    => __( 'Social Icon Color', 'modern' ),
				'desc'     => __('Social icons color for toggle header.', 'modern'),
				'required' => array( 'modern_header', '=', array('toggle-header') )
			),
			array(
				'id'       => 'modern_tgl_scl_icn_hr_clr',
				'type'     => 'color',
				'title'    => __( 'Social Icon Hover Color', 'modern' ),
				'desc'     => __('Social icons color on hover for toggle header.', 'modern'),
				'required' => array( 'modern_header', '=', array('toggle-header') )
			),
			array(
				'id'       => 'modern_header_layout',
				'type'     => 'select',
				'title'    => __( 'Width', 'modern' ),
				'options'  => array(
					'wide' => 'Wide',
					'narrow' => 'Narrow'
				),
				'default'  => 'narrow',
				'required' => array( 'modern_header', '!=', array('toggle-header') )
			),
			array(
				'id'       => 'modern_fixed_header',
				'type'     => 'switch',
				'title'    => 'Sticky Main Menu',
				'default'  => true,
				'required' => array( array( 'modern_override_header', '=', true ) )
			),
			array(
			'id'       => 'modern_fix_header_bg',
			'type'     => 'color_rgba',
			'title'    => __( 'Sticky Bar Bakground Color', 'modern' ),
			'default'   => array(
				'color'     => '#222',
				'alpha'     => 0.5
			),
			'required' => array( 'modern_fixed_header', '=', true )
		),
		array(
			'id'       => 'modern_fix_header_txt_clr',
			'type'     => 'color',
			'title'    => __( 'Sticky Bar Text Color', 'modern' ),
			'default'   => '#fff',
			'required' => array( 'modern_fixed_header', '=', true )
		),
		array(
			'id'       => 'modern_fix_header_current_page_clr',
			'type'     => 'color',
			'title'    => __( 'Current Page Menu Color', 'modern' ),
			'required' => array( 'modern_fixed_header', '=', true )
		),
		
			/* Main Header Setting start */
			array(
				'id'       => 'modern_section-header-start',
				'type'     => 'section',
				'title'    => __( 'Additional Settings', 'modern' ),
				'subtitle' => __( 'Here you can set more settings', 'modern' ),
				'indent'   => true, // Indent all options below until the next 'section' option is set.
				'required' => array( array( 'modern_override_header', '=', true ) )
			),
				array(
					'id'       => 'modern_header_bg',
					'type'     => 'color',
					'title'    => __( 'Background Color', 'modern' ),
					'desc' => __( 'Change background color', 'modern' ),
					'default'  => '#313131',
					'mode'     => 'background',
				),
				array(
				'id'       => 'modern_logo_back',
				'type'     => 'color',
				'title'    => __( 'Logo Background Color', 'modern' ),
				'desc' => __( 'This setting will be applicable for multi color.', 'modern' ),
				'default'  => '#ff5150',
				'mode'     => 'background',
				'required' => array( 'modern_header', '=', 'multi-color' )
			),
				array(
					'id'             => 'modern_header_padding',
					'type'           => 'spacing',
					'mode'           => 'padding',
					'units'          => array( 'em', 'px', '%' ), 
					'units_extended' => 'true', 
					'right'           => false,
					'left'          => false,
					'title'          => __( 'Padding', 'modern' )
				),
				array(
					'id'       => 'modern_header_main_menu',
					'type'     => 'select',
					'title'    => __( 'Select Menu', 'modern' ),
					'data'     => 'menu',
				),
				array(
					'id'       => 'modern_navigation_txt_color',
					'type'     => 'color',
					'title'    => __( 'Menu Text Color', 'modern' ),
					'desc' => __( 'Change menu text color', 'modern' ),
					'default'  => '#ffffff',
				),
				array(
					'id'       => 'modern_navigation_hovr_txt_color',
					'type'     => 'color',
					'title'    => __( 'Menu Text Hover Color', 'modern' ),
					'desc' => __( 'Change menu text hover color', 'modern' ),
					'default'  => '#ffd049',
				),
				array(
					'id'       => 'modern_submenu_bg_color',
					'type'     => 'color',
					'title'    => __( 'Dropdown Background Color', 'modern' ),
					'desc' => __( 'This settings will be applicable for Submenu and Mega Menu background color.', 'modern' ),
					'default'  => '#ffd049',
				),
				array(
					'id'       => 'modern_submenu_txt_color',
					'type'     => 'color',
					'title'    => __( 'Dropdown Links Color', 'modern' ),
					'desc' => __( 'Change submenu and megamenu links color.', 'modern' ),
					'default'  => '#ffffff',
				),
				array(
					'id'       => 'modern_submenu_hovr_txt_color',
					'type'     => 'color',
					'title'    => __( 'Dropdown Links Color On Hover', 'modern' ),
					'desc' => __( 'Change submenu and megamenu links color on hover.', 'modern' ),
					'default'  => '#ffd049',
				),
				array(
					'id'       => 'modern_submenu_bg_hvr_color',
					'type'     => 'color',
					'title'    => __( 'Dropdown Links Background Color On Hover', 'modern' ),
					'desc' => __( 'Change submenu background color on hover.', 'modern' ),
					'default'  => '#313131',
				),
				array(
					'id'       => 'modern_mega_widg_head_clr',
					'type'     => 'color',
					'title'    => __( 'Mega Menu Headings Color', 'modern' ),
					'desc' => __( 'Change megamenu widgets heading color.', 'modern' ),
				),
				array(
					'id'       => 'modern_mega_widg_txt_clr',
					'type'     => 'color',
					'title'    => __( 'Mega Menu Text Color', 'modern' ),
					'desc' => __( 'Change megamenu widgets text color.', 'modern' ),
				),
				array(
					'id'       => 'modern_user_icon',
					'type'     => 'switch',
					'title'    => 'User Icon',
					'default'  => true,
				),
				array(
				'id'       => 'modern_search_icon',
				'type'     => 'switch',
				'title'    => 'Search Icon',
				'default'  => true,
				),
				array(
					'id'       => 'modern_header_icon_color',
					'type'     => 'color',
					'title'    => __( 'Icon Color', 'modern' ),
					'desc' => __( 'Change icon color', 'modern' ),
					'default'  => '#ffffff',
				),
			array(
				'id'     => 'modern_section-header-end',
				'type'   => 'section',
				'indent' => false, 
			),
			/* Main Header Setting ends */
			array(
			'id'       => 'section-mv4-header-button-start',
			'type'     => 'section',
			'title'    => __( 'Custom Button', 'modern' ),
			'indent'   => true, // Indent all options below until the next 'section' option is set.
			'required' => array( 'modern_override_header', '=', true )
		),
			array(
				'id'       => 'modern_header_btn_switch',
				'type'     => 'switch',
				'title'    => 'Header Button',
				'default'  => false,
				'desc'    => __( 'You can desing this button by navigating Button Settings under Appearance.', 'modern' ),
			),
			array(
				'id'       => 'modern_header_btn_text',
				'type'     => 'text',
				'title'    => 'Button Text',
				'required' => array( 'modern_header_btn_switch', '=', true )
			),
			array(
				'id'       => 'modern_header_btn_link',
				'type'     => 'text',
				'title'    => 'Button Link',
				'required' => array( 'modern_header_btn_switch', '=', true )
			)
		),
	);
	
	$boxSections[] = array(
		'title'         => __('Page Title', 'modern'),
		'icon'          => 'dashicons dashicons-admin-page', // Only used with metabox position normal or advanced
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				'id'       => 'modern_section-pagetitle-start',
				'type'     => 'section',
				'title'    => __( 'Override', 'modern' ),
				'subtitle' => __( 'You can override all the Page Title related settings.', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'modern_override_page_title',
				'type'     => 'switch',
				'title'    => 'Override Page Title',
				'default'  => false
			),
			array(
			   'id' => 'modern-section-titlemain-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true,
			   'required' => array( 'modern_override_page_title', '=', true )
		   ),
			array(
    			'id'       => 'modern_page_title_switch',
    			'type'     => 'switch',
    			'title'    => 'Page Title',
    			'default'  => false,
				'required' => array( 'modern_override_page_title', '=', true )
    		),
			array(
				'id'       => 'modern_page_title',
                'type'     => 'select',
                'title'    => __( 'Page Title Style', 'modern' ),
                'desc'     => __( '', 'modern' ),
                'options'  => array(
                    'title_center' => 'Title Center',
                    'title_left' => 'Title Left',
                    'title_right' => 'Title Right',
                    'title_paralax' => 'Title Paralax',
                    'title_video' => 'Title Video'
                ),
                'default'  => 'title_center',
				'required' => array( 'modern_override_page_title', '=', true )
			),
			array(
				'id'       => 'modern_page_title_color',
				'type'     => 'color',
				'title'    => __( 'Title Color', 'modern' ),
				'default'  => '#ffffff'
			),
			array(
                'id'       => 'modern_title_transformation',
                'type'     => 'select',
                'title'    => __( 'Text Transformation', 'modern' ),
                'options'  => array(
                    'capitalize' => 'Capitalize',
                    'uppercase' => 'Uppercase',
                    'lowercase' => 'Lowercase',
                ),
                'default'  => 'uppercase'
            ),
			array(
                'id'             => 'modern_page_title_padding',
                'type'           => 'spacing',
                'mode'           => 'padding',
                'units'          => array( 'px' ), 
                'units_extended' => 'true', 
                'title'          => __( 'Padding', 'modern' ),
                'default'        => array(
                    'padding-top'    => '60px',
                    'padding-right'    => '45px',
                    'padding-bottom'    => '60px',
                    'padding-left'    => '45px'
                ),
				'required' => array( 'modern_override_page_title', '=', true )
            ),
			array(
                'id'       => 'modern_title_backType',
                'type'     => 'select',
                'title'    => __( 'Background Type', 'modern' ),
                'options'  => array(
                    'color' => 'Color',
                    'image' => 'Image'
                ),
                'default'  => 'color',
				'required' => array( array( 'modern_page_title', '=', array('title_center', 'title_left', 'title_right', 'title_paralax') ) )
            ),
            array(
                'id'       => 'modern_page_title_bg_color',
                'type'     => 'color_gradient',
                'title'    => __( 'Background Color', 'modern' ),
                'desc' => __( 'Change background color', 'modern' ),
                'default'  => array(
                	'from' => '#ffd049',
                    'to'   => '#fe8a52'
                ),
                'mode'     => 'background',
                'required' => array( array( 'modern_title_backType', '=', array('color') ) )
            ),
            array(
    			'id'       => 'modern_page_title_bg_image',
    			'type'     => 'media',
    			'url'      => true,
    			'title'    => __( 'Background Image', 'modern' ),
    			'compiler' => 'true',
    			//'default'  => array( 'url' => get_template_directory_uri() . '/assets/images/TitleBg.jpg' ),
                'mode'       => false,
    			'required' => array( array( 'modern_title_backType', '=', array('image') ) )
    		),
			array(
    			'id'       => 'modern_page_title_bg_video',
    			'type'     => 'media',
				'url'      => true,
				'mode' => false,
    			'title'    => __( 'Upload Video', 'modern' ),
    			'required' => array( array( 'modern_page_title', '=', array('title_video') ) )
    		),
			array(
    			'id'       => 'modern_bg_video_muted',
    			'type'     => 'checkbox',
    			'title'    => __( 'Muted Video', 'modern' ),
    			'required' => array( array( 'modern_page_title', '=', array('title_video') ) )
    		),
    		array(
    			'id'       => 'modern_page_title_overlay_switch',
    			'type'     => 'switch',
    			'title'    => 'Image Overlay',
    			'default'  => false,
    			'required' => array( array( 'modern_title_backType', '=', array('image') ) )
    		),
    		array(
    			'id'       => 'modern_page_title_overlay_color',
    			'type'     => 'color_rgba',
    			'title'    => __( 'Overlay Color', 'modern' ),
    			'desc' => __( 'Change text color', 'modern' ),
    			'default'   => array(
					'color'     => '#222222',
					'alpha'     => 0.5
				),
    			'required' => array( array( 'modern_page_title_overlay_switch', '=', true ) )
    		),
    		array(
    			'id'       => 'modern_breadcrumb_switch',
    			'type'     => 'switch',
    			'title'    => 'Breadcrumb',
    			'default'  => true,
				'required' => array( array( 'modern_override_page_title', '=', true ) )
    		),
			array(
				'id'       => 'modern_breadcrumb_color',
				'type'     => 'color',
				'title'    => __( 'Breadcrumb Color', 'modern' ),
				'default'  => '#ffffff',
				'required' => array( 'modern_breadcrumb_switch', '=', true )
			),
			array(
    			'id'       => 'page_title_bottom_space',
    			'type'     => 'switch',
    			'title'    => 'Bottom Space',
    			'default'  => true,
    			'required' => array( array( 'modern_override_page_title', '=', true ) )
    		),
		),
	);
	
	$boxSections[] = array(
		'title'         => __('Sidebar', 'modern'),
		'icon'          => 'dashicons dashicons-align-left', // Only used with metabox position normal or advanced
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				'id'       => 'modern_section-sidebar-start',
				'type'     => 'section',
				'title'    => __( 'Override', 'modern' ),
				'subtitle' => __( 'You can override all the Sidebar related settings.', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'modern_override_sidebar',
				'type'     => 'switch',
				'title'    => 'Override Sidebar',
				'default'  => false
			),
			array(
			   'id' => 'modern-section-sidebar-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true,
			   'required' => array( array( 'modern_override_sidebar', '=', true ) )
		   ),
			array(
				'id'       => 'modern_sidebar_postion',
                'type'     => 'image_select',
                'title'    => __( 'Sidebar Position', 'modern' ),
                'desc'     => __( 'Select sidebar position as you want to show on page.', 'modern' ),
                //Must provide key => value(array:title|img) pairs for radio options
                'options'  => array(
                    'full' => array(
                        'alt' => 'No sidebar',
                        'img' => ReduxFramework::$_url . 'assets/img/1col.png'
                    ),
                    'left' => array(
                        'alt' => 'Left Sidebar',
                        'img' => ReduxFramework::$_url . 'assets/img/2cl.png'
                    ),
                    'right' => array(
                        'alt' => 'Right Sidebar',
                        'img' => ReduxFramework::$_url . 'assets/img/2cr.png'
                    ),
					'both' => array(
						'alt' => 'Both Side Sidebars',
						'img' => ReduxFramework::$_url . 'assets/img/3cm.png'
					),
                ),
                'default'  => 'right',
				'required' => array( array( 'modern_override_sidebar', '=', true ) )
			),
			array(
				"type" => "select",					
				"title" => __( "Width", "modern" ),
				"id" => "modern_container_width",
				"options"	 => array( "container" => 'Container', "container-fluid" => "Full Width" ),
				"default"	=> 'container',
				'required' => array( 'modern_sidebar_postion', '=', 'both' )
			 ),
			array(
				'id'       => 'modern_sidebar_style',
				'type'     => 'select',
				'title'    => __('Sidebar Style', 'modern'),
				'options'  => array(
					'sidebar_default' => 'Default',
					'sidebar_blog' => 'Square',
					'sidebar_corporate' => 'Curve',
					'sidebar_dark' => 'Dark',
				),
				'default'  => 'sidebar_default',
				'required' => array( array( 'modern_sidebar_postion', '!=', 'full' ) )
			),
			array(
			'id'       => 'section-sidebar-title-start',
			'type'     => 'section',
			'title'    => __( 'Widget Title Settings', 'modern' ),
			'indent'   => true, // Indent all options below until the next 'section' option is set.
			'required' => array( array( 'modern_sidebar_postion', '!=', 'full' ) )
		),
		array(
			'id'       => 'sidebar_hea_bak',
			'type'     => 'color',
			'title'    => __( 'Background Color', 'modern' ),
			'required' => array( array( 'modern_sidebar_postion', '!=', 'full' ) )
		),
		array(
			'id'       => 'sidebar_heads_color',
			'type'     => 'color',
			'title'    => __( 'Text Color', 'modern' ),
			'required' => array( array( 'modern_sidebar_postion', '!=', 'full' ) )
		),
		array(
			'id'       => 'side_hed_font_size',
			'type'     => 'text',
			'title'    => __( 'Font Size', 'modern' ),
			'desc'    => __( 'Enter numeric value here, value will be calculated in modern automatically.', 'modern' ),
		),
		array(
			'id'       => 'side_hed_line_hight',
			'type'     => 'text',
			'title'    => __( 'Line Height', 'modern' ),
			'desc'    => __( 'Enter numeric value here, value will be calculated in modern automatically.', 'modern' ),
		),
		array(
			'id'       => 'side_hed_ltr_spc',
			'type'     => 'text',
			'title'    => __( 'Letter Spacing', 'modern' ),
			'desc'    => __( 'Enter numeric value here, value will be calculated in modern automatically.', 'modern' ),
		),
		array(
			'id'       => 'side_dvdr',
			'type'     => 'select',
			'title'    => __( 'Divider', 'modern' ),
			'options'	   => array( 
				'none'	 => 'None',
				'left'	 => 'Left',
				'right'	 => 'Right',
				'bottom' => 'Bottom',
				'horizontal_right'	 => 'Horizontal Right'
			),
			'default' => 'bottom',
			'desc'    => __( 'Divider will not work if you set background color in heading.', 'modern' ),
			//'required' => array( array( 'modern_override_sidebar', '=', true ) )
		),
		array(
            "type" => "text",	
            "title" => __( "Divider Width", "modern" ),
            "id" => "side_brdr_length",
			"default"		 => 0,
			"desc" => __("Please enter length of Divider(Ex:5,10,15). Entered number will be in percentage(%) by default.This length will be applicable only for Divider bottom.","modern"),
			'required' => array( 'side_dvdr', '=', array('left','right','bottom') )
        ),
		array(
            "type" => "text",	
            "title" => __( "Divider Height", "modern" ),
            "id" => "side_brdr_width",
			"default"		 => 1,
			"desc" => __("Please enter number if you need custom width (Ex: 2,3). This size will be in Modern automatically.","modern"),
			'required' => array( 'side_dvdr', '!=', 'none' )
         ),
		 array(
            "type" => "color",	
            "title" => __( "Divider Color", "modern" ),
            "id" => "side_dvdr_clr",
			'required' => array( 'side_dvdr', '!=', 'none' )
         ),
		 array(
			"type" => "select",					
			"title" => __( "Border", "modern" ),
			"id" => "side_head_border",
			"options"	 => array( "on" => 'On', "off" => "Off" ),
			"default"	=> 'off',
			//'required' => array( array( 'modern_override_sidebar', '=', true ) )
		 ),
		array(
			"type" => "select", 					
			"title" => __( "Border Style", "modern" ),
			"id" => "side_head_border_style",
			"options"		  => array( "solid" => 'Solid', "dashed" => "Dashed", "dotted" => "Dotted", "double" => "Double", "groove" => "Groove", "inset" => "Inset", "outset" => "Outset" ),
			"default"	=> 'solid',
			'required' => array( 'side_head_border', '=', 'on' )
		 ),
		array(
			"type" => "text",
			"title" => __("Border Width",'modern'),
			"id" => "side_head_brdr_width",
			'required' => array( 'side_head_border', '=', 'on' ),
			"desc" => __("Don't add suffix like px.",'modern')
		 ),	
		array(
			"type" => "color",
			"title" => __("Border Color",'modern'),
			"id" => "side_head_brdr_clr",
			'required' => array( 'side_head_border', '=', 'on' ),
		 ),	
		array(
			"type" => "text",
			"title" => __("Border Radius",'modern'),
			"id" => "side_head_brdr_radius",
			'required' => array( 'side_head_border', '=', 'on' ),
			"default" => __("0px 0px 0px 0px",'modern'),
			"desc" => __("You can change each of the number individually like 5px 10px 5px 10px. Please don't add comma(,) between the values, always keep empty space in between them.",'modern')
		 ),		 
		array(
		   'id' => 'section-sidebar-additional-start',
		   'type' => 'section',
		   'title' => __('Additional Settings', 'modern'),
		   'indent' => true,
		   'required' => array( 'modern_sidebar_postion', '!=', 'full' )
	    ),
		array(
			'id'       => 'sidebar_links_color',
			'type'     => 'color',
			'title'    => __( 'Link Color', 'modern' ),
			//'required' => array( array( 'modern_override_sidebar', '=', true ) )
		),
		array(
			'id'       => 'sidebar_texts_color',
			'type'     => 'color',
			'title'    => __( 'Text Color', 'modern' ),
			//'required' => array( array( 'modern_override_sidebar', '=', true ) )
		),
		array(
			'id'       => 'sidebar_hover_color',
			'type'     => 'color',
			'title'    => __( 'Hover Color', 'modern' ),
			//'required' => array( array( 'modern_override_sidebar', '=', true ) )
		)
		),
	);
	
	$boxSections[] = array(
		'title'         => __('Footer', 'modern'),
		'icon'          => 'el el-credit-card', // Only used with metabox position normal or advanced
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				   'id' => 'section-modern-footer-example-start',
				   'type' => 'section',
				   'title' => __('Example', 'modern'),
				   'subtitle' => __('You can create these types of Footers. All these are just examples, you can create different types of Footers according to your need.', 'modern'),
				   'indent' => true,
			),
			array(
					'id'       => 'mt4_local_footer_preview',
					'type'     => 'raw',
					'content'  => $footerPreview,
			),
			array(
				'id'       => 'modern_section-footer-start',
				'type'     => 'section',
				'title'    => __( 'Override', 'modern' ),
				'subtitle' => __( 'You can override Footer related settings.', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'modern_override_footer',
				'type'     => 'switch',
				'title'    => 'Override Footer',
				'default'  => false
			),
			array(
			   'id' => 'section-footermain-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true,
			   'required' => array( array( 'modern_override_footer', '=', true ) )
		   ),
			array(
				'id'       => 'modern_footer_switch',
				'type'     => 'switch',
				'title'    => 'Footer',
				'default'  => false,
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_footer_page',
				'type'     => 'select',
				'data'     => 'pages',
				'title'    => __( 'Select Footer Page', 'modern' ),
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_footer_background',
				'type'     => 'select',
				'title'    => 'Footer Background',
				'options'  => array(
					'color' => 'Color',
					'image' => 'Image'
				),
				'default'  => 'color',
				'desc'    => __( 'These settings will be applicable only for the page which is selected for the footer.', 'modern' ),
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_footer_bg_color',
				'type'     => 'color',
				'title'    => __( 'Background Color', 'modern' ),
				'desc' => __( 'Change footer background color', 'modern' ),
				'default'  => '#131313',
				'mode'     => 'background',
				'required' => array( 'modern_footer_background', '=', array('color') )
			),
			array(
				'id'       => 'modern_footer_back_img',
				'type'     => 'media',
				'url'      => true,
				'title'    => __( 'Background Image', 'modern' ),
				'required' => array( 'modern_footer_background', '=', 'image' )
			),
			array(
			   'id' => 'modern-section-copyright-start',
			   'type' => 'section',
			   'title' => __('Copyright Settings', 'modern'),
			   'indent' => true,
			   'required' => array( array( 'modern_override_footer', '=', true ) )
		   ),
			array(
				'id'       => 'modern_footer_style',
				'type'     => 'image_select',
				'title'    => __('Footer Copyright Style', 'modern'),
				'options'  => array(
					'default'   => array(
						'alt'   => 'Default', 
						'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/default_copyright.jpg'
					),
					'style1'   => array(
						'alt'   => 'Style 1', 
						'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/copyright_style1.jpg'
					),
					'style2' => array(
						'alt'   => 'Style 2', 
						'img'   => plugin_dir_url( '' ) . 'modern-core/admin/options/images/copyright_style2.jpg'
					),
				),
				'default' => 'default',
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_footer_text',
				'type'     => 'textarea',
				'title'    => __( 'Footer Copyright Text', 'modern' ),
				'default'  => 'Copyright &copy; '.date("Y").' Modern. All rights reserved',
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_copy_back_color',
				'type'     => 'color',
				'title'    => __( 'Copyright Background Color', 'modern' ),
				'default'  => '#131313',
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_copy_txt_color',
				'type'     => 'color',
				'title'    => __( 'Copyright Text Color', 'modern' ),
				'desc' => __( 'Change text color', 'modern' ),
				'default'  => '#ffffff',
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_copy_links_color',
				'type'     => 'color',
				'title'    => __( 'Copyright Link Color', 'modern' ),
				'desc' => __( 'Change link color', 'modern' ),
				'default'  => '#ffd049',
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_copy_linkhover_color',
				'type'     => 'color',
				'title'    => __( 'Copyright Link hover Color', 'modern' ),
				'desc' => __( 'Change link hover color', 'modern' ),
				'default'  => '#0eb2ff',
				'required' => array( array( 'modern_override_footer', '=', true ) )
			),
			array(
				'id'       => 'modern_footer_bar_pages',
				'type'     => 'select',
				'data'     => 'pages',
				'multi'    => true,
				'title'    => __( 'Copyright Bar Page Links', 'modern' ),
				'required' => array( 'modern_footer_style', '=', array('style1') )
			),
			array(
				'id'       => 'modern_footerbar_social',
				'type'     => 'switch',
				'title'    => 'Copyright Section Social Icon',
				'default'  => true,
				'required' => array( array( 'modern_footer_style', '=', array('style2') ) )
			),
			array(
				'id'       => 'modern_footer_socialhover_color',
				'type'     => 'color',
				'title'    => __( 'Social hover Color', 'modern' ),
				'desc' => __( 'Change Social hover color', 'modern' ),
				'default'  => '#0e71ff',
				'required' => array( array( 'modern_footer_style', '=', array('style2') ) )
			),
		),
	);
		
	$boxSections[] = array(
		'title' => __( 'Appearance', 'modern' ),
		'id'    => 'modern-page-appearance',
		'icon'  => 'dashicons dashicons-welcome-view-site',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
				'id'       => 'modern_section-appearance-start',
				'type'     => 'section',
				'title'    => __( 'Override', 'modern' ),
				'subtitle' => __( 'You can override all theme appearance settings.', 'modern' ),
				'indent'   => true,
			),
			array(
				'id'       => 'modern_override_appearance',
				'type'     => 'switch',
				'title'    => 'Override Theme Appearance',
				'default'  => false
			),
			array(
				'id'       => 'modern_section-bodysett-start',
				'type'     => 'section',
				'title'    => __( 'Body Settings', 'modern' ),
				'indent'   => true,
				'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(      
				'id'       => 'body-background',
				'type'     => 'background',
				'title'    => __('Body Background', 'modern'),
				'subtitle' => __('Body background with image, color, etc.', 'modern'),
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
			   'id' => 'section-single-typo-start',
			   'type' => 'section',
			   'title' => __('Typography Settings', 'modern'),
			   'indent' => true,
			   'required' => array( array( 'modern_override_appearance', '=', true ) )
		    ),
			array(
				'id'       => 'page-typography-body',
				'type'     => 'typography',
				'title'    => __( 'Body Font', 'modern' ),
				'subtitle' => __( 'Specify the body font properties.', 'modern' ),
				'google'   => true,
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
				'id'          => 'modern_h1_typo',
				'type'        => 'typography', 
				'title'       => __('H1', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h1'),
				'units'       =>'px',
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
				'id'          => 'modern_h2_typo',
				'type'        => 'typography',
				'title'       => __('H2', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h2'),
				'units'       =>'px',
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
				'id'          => 'modern_h3_typo',
				'type'        => 'typography',
				'title'       => __('H3', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h3'),
				'units'       =>'px',
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
				'id'          => 'modern_h4_typo',
				'type'        => 'typography', 
				'title'       => __('H4', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h4'),
				'units'       =>'px',
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
				'id'          => 'modern_h5_typo',
				'type'        => 'typography',
				'title'       => __('H5', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h5'),
				'units'       =>'px',
				//'required' => array( array( 'modern_override_appearance', '=', true ) )
			),
			array(
				'id'          => 'modern_h6_typo',
				'type'        => 'typography',
				'title'       => __('H6', 'modern'),
				'google'      => true, 
				'font-backup' => true,
				'output'      => array('h6'),
				'units'       =>'px',
				'required' => array( array( 'modern_override_appearance', '=', true ) )
			)
		)
	);
	
	$boxSections[] = array(
		'title' => __( 'Sticky Bar', 'modern' ),
		'id'    => 'modern-sticky-bar',
		'icon'  => 'dashicons dashicons-backup',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
				'id'       => 'modern_override_sticky_bar',
				'type'     => 'switch',
				'title'    => 'Override Sticky Bar',
				'default'  => false
			),
			array(
			   'id' => 'section-mt4-stickybar-start',
			   'type' => 'section',
			   'title' => __('Main Settings', 'modern'),
			   'indent' => true,
			   'required' => array( array( 'modern_override_sticky_bar', '=', true ) )
			),
			array(
				'id'       => 'modern_bar_switch',
				'type'     => 'switch', 
				'title'    => __('Sticky Bar', 'modern'),
			),
			array(
				'id'       => 'modern_timerPosition',
				'type'     => 'select', 
				'title'    => __('Position', 'modern'),
				"options" => array( "top" => 'Top',"bottom" => 'Bottom' ),
				'default' 	   => 'bottom',
			),
			array(
				'id'       => 'modern_timer_head',
				'type'     => 'text',
				'title'    => 'Heading'
			),
			array(
				'id'       => 'modern_timer_date',
				'type'     => 'date',
				'title'    => 'Date'
			),
			array(
				'id'       => 'modern_timer_time',
				'type'     => 'text',
				'title'    => 'Time',
				'desc'  => __('Please enter the targeted time here. Format of time will be hh:mm.', 'modern')
			),
			array(
				'id'       => 'modern_period',
				'type'     => 'switch', 
				'title'    => __('Time Period', 'modern'),
				'on' 	   => 'AM',
				'off' 	   => 'PM'
			),
			array(
				'id'       => 'modern_timeZone',
				'type'     => 'text', 
				'title'    => __('Time Zone', 'modern'),
				'desc'  => __('Set a value from -12 to 14. Decimal values, e.g. 3.5 are also allowed. Get your time <a href="https://en.wikipedia.org/wiki/List_of_time_zone_abbreviations" target="_blank">zone</a>', 'modern'),
				'default' => '-4'
			),
			array(
				'id'       => 'modern_timer_tag',
				'type'     => 'text', 
				'title'    => __('Tag Line', 'modern'),
			),
			array(
				'id'       => 'modern_short_desc',
				'type'     => 'text', 
				'title'    => __('Short Description', 'modern'),
			),
			array(
				'id'       => 'modern_btn1_text',
				'type'     => 'text',
				'title'    => 'Lable For Button1'
			),
			array(
				'id'       => 'modern_btn1_link',
				'type'     => 'text',
				'title'    => 'Link For Button1',
			),
			array(
				'id'       => 'modern_btn2_text',
				'type'     => 'text',
				'title'    => 'Lable For Button2',
			),
			array(
				'id'       => 'modern_btn2_link',
				'type'     => 'text',
				'title'    => 'Link For Button2',
			),
			array(
				'id'      => 'modern_sticky_timer_sorter',
				'type'    => 'sorter',
				'title'   => 'Re-arrange Elements',
				'desc'    => 'Organize how you want the layout to appear on the Bar.',
				'options' => array(
					'Enable'  => array(
						'timer'=> 'Timer',
						'desc' => 'Short Description',
						'btn1' => 'Button One',
						'btn2' => 'Button Two'
					),
					'Disabled' => array(
					)
				),
			),
			array(
			   'id' => 'section-mt4-autoUpdate-start',
			   'type' => 'section',
			   'title' => __('Timer Auto Update', 'modern'),
			   'indent' => true,
			   'required' => array( 'modern_override_sticky_bar', '=', true )
			),
			array(
				"type"    => "select",					
				"title"   => __( "Update In", "modern" ),
				"id" 	  => "modern_updateIn",
				"options" => array( "0" => 'Select',"hour" => 'Hour',"minute" => 'Minute', "second" => "Second" ),
				'desc'     => __('Auto Updates system works for the current day.','modern'),
				"default" => "0",
			 ),
			 array(
				'id'       => 'modern_autoUpdateTime',
				'type'     => 'text',
				'title'    => 'Add Time',
				'desc'     => __('This is the common field to enter time for all Hour, Minute and Second.So,please enter the value according to the selection.','modern'),
				'required' => array( 'modern_updateIn', '!=', '0' )
			),
			array(
			   'id' => 'section-mt4-stickybar-add-start',
			   'type' => 'section',
			   'title' => __('Additional Settings', 'modern'),
			   'indent' => true,
			   'required' => array( 'modern_override_sticky_bar', '=', true )
			),
			array(
				'id'       => 'modern_bar_back_color',
				'type'     => 'color',
				'title'    => 'Sticky Bar Background Color',
			),	
			array(
				'id'       => 'modern_bar_text_color',
				'type'     => 'color',
				'title'    => 'Default Font Color',
			),	
			array(
				"type"  => "color",
				"title" => __("Timer Button Color", "modern"),
				"id"	=> "modern_timer_btn_bak_color",
			 ),
			 array(
				"type" => "color",
				"title" => __("Timer Button Text Color", "modern"),
				"id" => "modern_timer_btn_txt_color",
			 ),
		)
	);

	$boxSections[] = array(
		'title' => __( 'Google Analytics/AdSense', 'modern' ),
		'id'    => 'modern-google_analytics',
		'icon'  => 'dashicons dashicons-chart-area',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
				'id'       => 'modern_override_scripts',
				'type'     => 'switch',
				'title'    => 'Override Google Analytics/AdSense',
				'default'  => false
			),
			array(
				'id'       => 'modern_analytics_script',
				'type'     => 'textarea',
				'title'    => 'Analytics Script',
				'desc'  => __('Please enter Google Analytics script here.', 'modern'),
				'required' => array( array( 'modern_override_scripts', '=', true ) )
			),
			array(
				'id'       => 'modern_adsense_script',
				'type'     => 'textarea',
				'title'    => 'AdSense Script',
				'desc'  => __('Please enter Google AdSense script here. After adding it, you can add your add script on any place of the page using WP editor or Text Widget.', 'modern'),
				'required' => array( array( 'modern_override_scripts', '=', true ) )
			),
		)
	);
	
	$boxSections[] = array(
		'title' => __( 'SEO', 'modern' ),
		'id'    => 'modern-gseo',
		'icon'  => 'dashicons dashicons-dashboard',
		//'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'     => array(
			array(
				'id'       => 'modern_seo_desc',
				'type'     => 'textarea',
				'title'    => 'SEO Description',
				'desc'  => __('Please enter description for SEO. Keep it within 160 characters, and write it to catch the user\'s attention.', 'modern'),
			),
			array(
				'id'       => 'modern_seo_keywords',
				'type'     => 'textarea',
				'title'    => ' Keywords',
				'desc'  => __('Please enter keywords here. You have to place comma(,) between each keyword.', 'modern'),
			),
		)
	); 
	
	if($post_type != 'page'){
	$boxSections[] = array(
		'title' => __( 'Single Post Page', 'modern' ),
		'id'    => 'modern-single-post',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'icon'  => 'dashicons dashicons-align-left',
		'fields'     => array(
			array(
				'id'       => 'modern_override_single_post_style',
				'type'     => 'switch',
				'title'    => 'Override Single Post Page',
				'default'  => false
			),
			array(
				'id'       => 'post_style',
				'type'     => 'select',
				'title'    => __('Select Style', 'modern'),
				'options'  => array(
					'modern_single_default' => 'Default',
					'modern_single_square' => 'Square',
					'modern_single_curve' => 'Curve',
					'modern_single_dark' => 'Dark',
				),
				'default'  => 'modern_single_default',
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			array(
				"type" => "checkbox",
				"title" => __("Enable Date", "modern"),
				"id" => "enable_date",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Author Name", "modern"),
				"id" => "enable_author",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Comment Number", "modern"),
				"id" => "enable_comment",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Tags", "modern"),
				"id" => "enable_tags",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			
			array(
				"type" => "checkbox",
				"title" => __("Enable Categories", "modern"),
				"id" => "enable_cats",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			array(
				"type" => "color",
				"title" => __("Categories Color", "modern"),
				"id" => "cats_clr",
				'required'    => array('enable_cats','equals',true),
			),
			array(
				"type" => "color",
				"title" => __("Categories Hover Color", "modern"),
				"id" => "cats_ho_clr",
				'required'    => array('enable_cats','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("Enable Social Share Button", "modern"),
				"id" => "enable_social",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			array(
				'id'       => 'social_style',
				'type'     => 'select',
				'title'    => __('Select Style', 'modern'),
				'options'  => array(
					'with_back' => 'With Background',
					'without_back' => 'Without Background',
				),
				'required'    => array('enable_social','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("Enable Sharing", "modern"),
				"id" => "sharing_buttons",
				'options'  => array(
                    'twitter' => 'Twitter',
                    'facebook' => 'Facebook',
                    'whatsapp' => 'WhatsApp',
                    'linkedin' => 'Linkedin',
                    'pinterest' => 'Pinterest',
                ),
				'required'    => array('enable_social','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("About Author", "modern"),
				"id" => "about_author",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			array(
				"type" => "color",
				"title" => __("Author Section Background Color", "modern"),
				"id" => "auth_back_clr",
				'required'    => array('about_author','equals',true),
			),
			array(
				"type" => "color",
				"title" => __("Author Section Text Color", "modern"),
				"id" => "auth_txt_clr",
				'required'    => array('about_author','equals',true),
			),
			array(
				"type" => "checkbox",
				"title" => __("Related Posts", "modern"),
				"id" => "realted_post",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
			array(
				"type" => "color",
				"title" => __("Post Default Color", "modern"),
				"id" => "default_clr",
				'required' => array( array( 'modern_override_single_post_style', '=', true ) )
			),
		)
	);
	}
	
	//Testimonial Meta Options
	$testimonial_fields = array();
	$testimonial_fields[] = array(
		'title'         => __('Designation', 'modern'),
		'icon'          => 'dashicons dashicons-businessman',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				'id'       => 'modern_testi_desig',
				'type'     => 'text',
				'title'    => 'Designation'
			)
		),
	);
	$testimonial_fields[] = array(
		'title'         => __('Video URL', 'modern'),
		'icon'          => 'dashicons dashicons-video-alt3', // Only used with metabox position normal or advanced
		'fields'        => array(
			array(
				'id'       => 'modern_testi_video',
				'type'     => 'text',
				'title'    => 'Video URL',
				'desc' => __('You can add youtube embeded URL here. This video testimonial will only work with testimnial Style26.', 'modern'),
			),
		),
	);
	
	
	//Event Meta Options
	$event_fields = array();
	$event_fields[] = array(
		'title'         => __('Address', 'modern'),
		'icon'          => 'el el-map-marker',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				'id'       => 'modern_event_address',
				'type'     => 'text',
				'title'    => 'Contact Address'
			),
		),
	);
	$event_fields[] = array(
		'title'         => __('Date', 'modern'),
		'icon'          => 'el el-calendar',
		'desc'  => __( 'For full documentation on this field, visit: #Theme Documentation', 'modern' ),
		'fields'        => array(
			array(
				'id'       => 'modern_event_date',
				'type'     => 'date',
				'title'    => 'Event Date'
			),
			array(
				'id'       => 'modern_event_time',
				'type'     => 'text',
				'title'    => 'Event Time',
				'desc'  => __('Pelase add start and end time here. For Example: 08:00 am to 02:00 pm.')
			),
		),
	);

	// Declare your metaboxes
	$metaboxes = array();
	$metaboxes[] = array(
		'id'            => 'modern_meta_options',
		'title'         => __( 'Meta Options', 'modern' ),
		'post_types'    => array( 'page', 'post', 'modern_portfolio' ),
		//'page_template' => array('page-test.php'), // Visibility of box based on page template selector
		//'post_format' => array('image'), // Visibility of box based on post format
		'position'      => 'normal', // normal, advanced, side
		'priority'      => 'high', // high, core, default, low - Priorities of placement
		'sections'      => $boxSections,
	);
	$metaboxes[] = array(
		'id'            => 'modern_event_options',
		'title'         => __( 'Event Additional Options', 'modern' ),
		'post_types'    => array( 'modern_event' ),
		'position'      => 'normal', // normal, advanced, side
		'priority'      => 'high', // high, core, default, low - Priorities of placement
		'sections'      => $event_fields,
	);
	$metaboxes[] = array(
		'id'            => 'modern_testimonial_fields',
		'title'         => __( 'Testimonial Additional Options', 'modern' ),
		'post_types'    => array( 'modern_testimonial' ),
		'position'      => 'normal', // normal, advanced, side
		'priority'      => 'high', // high, core, default, low - Priorities of placement
		'sections'      => $testimonial_fields,
	);

	return $metaboxes;
}