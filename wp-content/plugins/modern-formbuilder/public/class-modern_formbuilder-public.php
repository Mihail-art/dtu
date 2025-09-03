<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       #
 * @since      1.0.0
 *
 * @package    modern_formbuilder
 * @subpackage modern_formbuilder/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    modern_formbuilder
 * @subpackage modern_formbuilder/public
 * @author     Kamleshyadav <#>
 */
class modern_formbuilder_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		
		add_action( 'wp_ajax_modern_form_submit', array($this,'modern_form_submit') );
		add_action( 'wp_ajax_nopriv_modern_form_submit', array($this,'modern_form_submit') );
		
		add_action( 'wp_ajax_modern_newsletter_submit', array($this,'modern_newsletter_submit') );
		add_action( 'wp_ajax_nopriv_modern_newsletter_submit', array($this,'modern_newsletter_submit') );
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in modern_formbuilder_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The modern_formbuilder_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		if ( !is_page_template('modern-funnel-template.php') ){ 
			wp_enqueue_style( $this->plugin_name, modern_FORMBUILDER_URL . 'public/css/modern_formbuilder-public.css', array(), $this->version, 'all' );
		}	

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in modern_formbuilder_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The modern_formbuilder_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		if ( !is_page_template('modern-funnel-template.php') ){  
			wp_enqueue_script( $this->plugin_name, modern_FORMBUILDER_URL . 'public/js/modern_formbuilder-public.js', array( 'jquery' ), $this->version, true );
			wp_localize_script( $this->plugin_name, 'ajax_object',
				array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
		}		

	}
	
	public function modern_form_submit() {
		if(isset($_POST['action']) && $_POST['action'] == 'modern_form_submit'){
			global $wpdb;
			$table_name = $wpdb->prefix . 'modern_form_builder';
			$id = $_POST['form_id'];
			$row = $wpdb->get_results ( "SELECT * FROM $table_name WHERE ID = $id" );
			$mail_settings = json_decode($row[0]->Mail);
			
			$messages = json_decode($row[0]->Messages);
			$success = !empty($messages[0]) ? $messages[0] : 'Thank you for your message. It has been sent.';
			$error = !empty($messages[1]) ? $messages[1] : 'There was an error trying to send your message. Please try again later.';
			if( empty($mail_settings[0]) ){
				echo json_encode(array('error' => 'Reciver email is not set, please contact to administrator.'));
				wp_die();
				return;
			}
			$data = '<html>
					<head><title>HTML email</title></head>
					<body>
					<p>This email contains HTML Tags!</p>
					<table>';
			//Ignore first key element from the array.		
			foreach( array_slice($_POST,2) as $key => $val ){
				if( $key != 'user_email' ){
					$form_data[$key] = $val;
					$data .= '<tr>
								<th>'.esc_attr($key).'</th>
								<td>'.esc_attr($val).'</td>
							 </tr>';
				}		 
			}
		$data .= '</table></body></html>';
			$to = $mail_settings[0]; //Multiple Receiver 
			$subject = !empty($mail_settings[2]) ? $mail_settings[2] : get_option('blogname').' Informations';
			
			$headers[] = 'MIME-Version: 1.0';
			$headers[] = 'Content-type:text/html;charset=UTF-8';
			
			// More headers
			$from = !empty($mail_settings[1]) ? $mail_settings[1] : get_option('blogname').'<WordPress@'.$_SERVER['HTTP_HOST'].'>';
			$headers[] = 'From: '.$mail_settings[1].'';
			if(!empty($mail_settings[3])){
				$headers[]   = 'Reply-To: '.$mail_settings[3].'';
			}
			
			 $email = $_POST['user_email'];
			 $formName = $row[0]->Name;
			 $form_data = json_encode($form_data);
			 
			// Need to require these files
			if ( !function_exists('media_handle_upload') ) {
				require_once(ABSPATH . "wp-admin" . '/includes/image.php');
				require_once(ABSPATH . "wp-admin" . '/includes/file.php');
				require_once(ABSPATH . "wp-admin" . '/includes/media.php');
			}
			
			if( !empty($_FILES) ){
				for( $i=0; $i<count($_FILES); $i++ ){	  
					$attachment_ids[] = media_handle_sideload( $_FILES['file-'.$i], 0 );
					$attachment_url[] = get_attached_file( $attachment_ids[$i] );
				}
			}
			
			$email = $_POST['user_email'];
			$formName = $row[0]->Name;
			
			if( wp_mail($to, $subject, $data, $headers, $attachment_url ) ){
				if( !empty($attachment_ids) ){
					foreach($attachment_ids as $ids){
						wp_delete_attachment( $ids, true );
					}
				}
				echo json_encode(array('success'=>$success));
				$this->modern_form_database_create( $formName,$email,$form_data );
		    }else{
				echo json_encode(array('error'=>$error));
		    }
		}
		wp_die();
	}
	
	public function modern_newsletter_submit() {
		if(isset($_POST['action']) && $_POST['action'] == 'modern_newsletter_submit'){
			$data = get_option('modern_autoresponder_settings');
			require_once WP_PLUGIN_DIR . '/modern-formbuilder/admin/autoresponder/subscriber.php';
			$api = $data[$_POST['responder']];
			
			if($_POST['responder'] == 'Sendiio'){
				$api['listType'] = $_POST['listType'];
			}
			
			$_POST['email'] = isset($_POST['fields']['email']) ? $_POST['fields']['email'] : '';
			$_POST['name'] = isset($_POST['fields']['name']) ? $_POST['fields']['name'] : '';
			$subscriber = new modern_subscriber();
			$response = $subscriber->switch_responder($api, 'subsCribe', $_POST['responder']);
			if( isset($response['success']) ){
				echo json_encode(array('msg' => 'success' ));
			}else{
				echo json_encode(array('msg' => 'error' ));
			}
		}
		wp_die();
	}
	
	public function modern_form_database_create( $formName,$email,$form_data ){
		global $wpdb;
		$table_name = $wpdb->prefix . 'modern_form_database';
	    $date = date("Y-m-d");
		$row = $wpdb->get_results ( "SELECT * FROM $table_name WHERE User_Email = '$email'" );
		if( count($row) == 0 ){
			$email = !empty($email) ? $email : '-------';
			$form_data = !empty($form_data) ? $form_data : 'No Email';
			$wpdb->insert( $table_name, array( 'Form_Name' => $formName, 'User_Email' => $email, 'Form_Data' => $form_data, 'Date_Created' => $date ) );
		}
	}

}
