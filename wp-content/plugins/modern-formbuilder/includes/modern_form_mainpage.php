<?php
	if( isset($_GET['id'])){
		$id = $_GET['id'];
		global $wpdb;
		$table_name = $wpdb->prefix . 'modern_form_builder';
		$row = $wpdb->get_results ( "SELECT * FROM  $table_name WHERE ID = $id" );
		$formName = $row[0]->Name;
		$formID = $row[0]->ID;
	}else{ $formName = $formID = ''; $row = array(); }
	$result = '';
	$result .= '<div class="modern_tab_wrapper">';
		$result .= '<div class="modern_tab_link">
						<ul>
							<li><a class="active" href="#form_tab">'.esc_html__('Form','modern').'</a></li>
							<li><a href="#mail_tab">'.esc_html__('Mail','modern').'</a></li>
							<li><a href="#messages_tab">'.esc_html__('Messages','modern').'</a></li>
							<li><a href="#additional_settings_tab">'.esc_html__('Additional Settings','modern').'</a></li>
						</ul>
					</div>';
		
			/* design tab start */
	$result .= '<div id="form_tab" class="modern_tab_content">';
		$result .= '<div class="modern_builder_section">';
			$result .= '<input type="text" id="modern_formbuilder_formname" value="'.esc_attr($formName).'" data-formID='.esc_attr($formID).'>
						<a class="modern_btn ul_popup_link" data-popup="create_form_popup">Create New</a>';
		$result .= '</div>';

	$result .= '<div class="modern_builder_section">';
		$result .= '<div class="modern_form_builder">
						<div class="modern_builder_left_part">
							<p>'.esc_html__('Click on plus(+) button to add new section, It will be container for fields.','modern').'</p>
							<div id="droppable" class="ui-widget-header"></div>
						</div>
						<div class="modern_builder_right_part">
							<p>'.esc_html__('Please drag these fields and drop into the sctions.','modern').'</p>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="button">'.esc_html__('Button','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="text">'.esc_html__('Text','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="textarea">'.esc_html__('Textarea','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="email">'.esc_html__('Email','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="checkboxgroup">'.esc_html__('Checkbox Group','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="select">'.esc_html__('Select','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="radiogroup">'.esc_html__('Radio Group','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="number">'.esc_html__('Number','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="fileupload">'.esc_html__('File Upload','modern').'</div>
							</div>
							<div class="modern_dragfield">
								<div class="dragField_child" data-type="date">'.esc_html__('Date','modern').'</div>
							</div>
						</div>';
						
						$result .= '<button class="modern_add_new_row" type="button" id="modern_addColumn" title="Add New Row"><i class="fa fa-plus"></i></button>
					</div>';
		$result .= '</div>';
		
		$result .= '<div class="modern_builder_section render_section">';
			$result .= '<div class="modern_section_heading">
							<h3>'.esc_html__('Form Render As','modern').'</h3>
							<p>'.esc_html__('Select Appropriate type. If you Select type as Contact Form then you can only use this form to send Email. If you select type as Autoresponders then you can capture lead information and store them to any of the autoresponders.','modern').'</p>	
						</div>';
			
			$resp_status = !empty($row[0]->Render_As) ? $row[0]->Render_As : '';
			$display = ( empty($resp_status) || $resp_status == 'contact_form' ) ? 'display:none' : 'display:block';
			
			$result .= '<div class="modern_select_autoresponder">
							<select class="modern_form_render_as">
								<option value="contact_form"'.($resp_status == 'contact_form'?' selected' : '').'>'.esc_html__('Contact Form','modern').'</option>
								<option value="autoresponder"'.($resp_status == 'autoresponder'?' selected' : '').'>'.esc_html__('Autoresponder','modern').'</option>
								<option value="both"'.($resp_status == 'both'?' selected' : '').'>'.esc_html__('Both','modern').'</option>
							</select>
						</div>';
		$result .= '</div>';
		
		if(!empty($row[0]->Responder)){
			$autoresponder = json_decode($row[0]->Responder);
			$responder = $autoresponder->responder;
			$listType = $autoresponder->listType;
			$list_name = $autoresponder->list_name;
			$list_id = $autoresponder->list_id;
			$name_field = $autoresponder->name_field;
			$email_field = $autoresponder->email_field;
		}else{$responder = $list_name = $list_id = $name_field = $email_field = $listType = '';}
		
		$result .= '<div class="modern_builder_section responder_section" style="'.esc_attr($display).'">';
			$result .= '<input type="hidden" class="saved_autoresponder" data-list-name="'.esc_attr($list_name).'" data-list-id="'.esc_attr($list_id).'" data-listType="'.esc_attr($listType).'" value="'.esc_attr($responder).'">';
			$result .= '<div class="modern_section_heading">
							<h3>'.esc_html__('Autoresponder Settings','modern').'</h3>
							<p></p>	
						</div>';
			$result .= '<div class="modern_select_autoresponder">
							<label>'.esc_html__('Autoresponders','modern').'</label>
							<select class="modern_autoresponders">
								<option value="none">'.esc_html__('Select','modern').'</option>
							</select>
							
							<label>Lists</label>
							<select class="modern_autoresponders_lists">
								<option value="0">'.esc_html__('Select List','modern').'</option>
							</select>';
							
				$getData = !empty($row[0]) ? json_decode(base64_decode($row[0]->Data)) : array();

				//Select Name Field	
				$result .= '<label>'.esc_html__('Name Field','modern').'</label>
							<select class="modern_name_fields">
							<option value="none">'.esc_html__('Select','modern').'</option>';
							if(!empty($getData)){
								foreach( $getData as $data ){
									foreach( $data as $key => $obj ){
										$text = explode('_', $key);
										if( $text[0] == 'text' )
											$result .= '<option value="'.$obj->name.'" '.($obj->name==$name_field ? 'selected': '').'>'.$obj->name.'</option>';
									}
								}
							}
				$result .= '</select>';
				
				//Select Email Field	
				$result .= '<label>'.esc_html__('Email Field','modern').'</label>
							<select class="modern_email_fields">
							<option value="none">'.esc_html__('Select','modern').'</option>';
							if(!empty($getData)){
								foreach( $getData as $data ){
									foreach( $data as $key => $obj ){
										$text = explode('_', $key);
										if( $text[0] == 'email' )
											$result .= '<option value="'.$obj->name.'" '.($obj->name==$email_field ? 'selected': '').'>'.$obj->name.'</option>';
									}
								}
							}
				$result .= '</select>';
				
				$result .= '<!---- This is for sendiio autoresponder--->
							<div class="sendiio_visibility">
								<label>List Type</label>
								<select class="modern_sendiio_list_type">
									<option value="none">'.esc_html__('----','modern').'</option>
									<option value="email" '.($listType == 'email' ? 'selected' : '').'>'.esc_html__('Email','modern').'</option>
									<option value="phone" '.($listType == 'phone' ? 'selected' : '').'>'.esc_html__('Phone','modern').'</option>
								</select>
							</div>';
			$result .= '<p>If you do not have connected any of the autoresponders for the list then <a href="'.esc_url(get_admin_url()).'admin.php?page=modern-autoresponder" target="_blank">click here</a>.</p>';
			$result .= '</div>';
		$result .= '</div>';

		if( isset($_GET['action']) && $_GET['action'] == 'edit' ){
			$result .= '<button class="modern_btn modern_preview_form" type="button">'.esc_html__('Preview','modern').'</button>';	
			$result .= '<button class="modern_btn" type="button" id="modern_updateForm">'.esc_html__('Update Form','modern').'</button>
						<div class="modern_loader_img modern_form_loader"><div></div><div></div></div>';
		}else{
			$result .= '<button class="modern_btn" type="button" id="modern_saveForm">'.esc_html__('Save Form','modern').'</button>
						<div class="modern_loader_img modern_form_loader"><div></div><div></div></div>';
		}
		$result .= '</div>';
	/* design tab end */
		
		/* Mail tab start */
		$mail_settings = !empty($row[0]) ? json_decode($row[0]->Mail) : array();
		$receiver_email = !empty($mail_settings[0]) ? $mail_settings[0] : get_option('admin_email');
		$from = !empty($mail_settings[1]) ? $mail_settings[1] : '';
		$subject = !empty($mail_settings[2]) ? $mail_settings[2] : get_option('blogname').' Informations';
		$addi_headers = !empty($mail_settings[3]) ? $mail_settings[3] : '';
			$result .= '<div id="mail_tab" class="modern_tab_content">';
				$result .= '<div class="modern_builder_section">
					<div class="modern_section_heading">
						<h3>'.esc_html__('Mail Settings','modern').'</h3>
						<p>'.esc_html__('You can edit the mail template here.','modern').'</p>	
					</div>
					
					<div class="modern_admin_input modern_inline_input">
						<label class="modern_label">'.esc_html__('To','modern').'</label>
						<div class="modern_input_inner">
							<input type="text" class="modern_inputbox mail_to" value="'.$receiver_email.'">
							<p class="modern_input_help">'.esc_html__('Please enter the receiver email. You can add multiple receivers emails which will be separated by comma(,).','modern').'</p>
						</div>
					</div>
					<div class="modern_admin_input modern_inline_input">
						<label class="modern_label">'.esc_html__('From','modern').'</label>
						<div class="modern_input_inner">
							<input type="text" class="modern_inputbox mail_subject" placeholder="'.get_option('blogname').' <test@gmail.com>" value="'.$from.'">
							<p class="modern_input_help">'.esc_html__('Format must be: yourname &lt;email@yourdomain.com&gt;','modern').'</p>
						</div>
					</div>
					<div class="modern_admin_input modern_inline_input">
						<label class="modern_label">'.esc_html__('Subject','modern').'</label>
						<div class="modern_input_inner">
							<input type="text" class="modern_inputbox mail_subject" value="'.$subject.'">
							<p class="modern_input_help">'.esc_html__('Please enter the subject here.','modern').'</p>
						</div>
					</div>
					<div class="modern_admin_input modern_inline_input">
						<label class="modern_label">'.esc_html__('Additional Headers','modern').'</label>
						<div class="modern_input_inner">
							<input type="text" class="modern_inputbox mail_additional" placeholder="Reply-To:" value="'.$addi_headers.'">
							<p class="modern_input_help">'.esc_html__('You can enter more than one email by adding comma(,).Format must be &lt;user1@gmail.com&gt;,&lt;user2@gmail.com&gt;','modern').'</p>
						</div>
					</div>
				</div>';
				$result .= '<a class="modern_btn" id="mail_tab_update">'.esc_html__('Update','modern').'</a>
							<div class="modern_loader_img"><div></div><div></div></div>';
				
			$result .= '</div>';
		/* setting tab end */
		
		/** Messages Settings **/
		$messages = !empty($row[0]) ? json_decode($row[0]->Messages) : array();
		$success = !empty($messages[0]) ? $messages[0] : 'Thank you for your message. It has been sent.';
		$error = !empty($messages[1]) ? $messages[1] : 'There was an error trying to send your message. Please try again later.';
		$validation = !empty($messages[2]) ? $messages[2] : 'One or more fields have an error. Please check and try again.';
		$required = !empty($messages[3]) ? $messages[3] : 'The field is required.';
		$email_validation = !empty($messages[4]) ? $messages[4] : 'Email: Invalid email address.';
		
		$result .= '<div id="messages_tab" class="modern_tab_content">';
			$result .= '<div class="modern_builder_section">
							<div class="modern_section_heading">
								<h3>'.esc_html__('Messages','modern').'</h3>
								<p>'.esc_html__('You can edit the Error and Success message.','modern').'</p>	
							</div>
					
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Success','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox" value="'.esc_attr($success).'">
									<p class="modern_input_help">'.esc_html__('Sender\'s message was sent successfully','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Error','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox" value="'.esc_attr($error).'">
									<p class="modern_input_help">'.esc_html__('Sender\'s message failed to send','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Validation','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox" value="'.esc_attr($validation).'">
									<p class="modern_input_help">'.esc_html__('Validation errors occurred','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Required','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox" value="'.esc_attr($required).'">
									<p class="modern_input_help">'.esc_html__('There is a field that the sender must fill in','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Email Validation','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox" value="'.esc_attr($email_validation).'">
									<p class="modern_input_help">'.esc_html__('Email Validation','modern').'</p>
								</div>
							</div>
						</div>';
				$result .= '<a class="modern_btn" id="messages_tab_update">'.esc_html__('Update','modern').'</a>
							<div class="modern_loader_img"><div></div><div></div></div>';
		$result .= '</div>';
		
		/** Additional Settings **/
		$result .= '<div id="additional_settings_tab" class="modern_tab_content">';
			$result .= '<div class="modern_builder_section">
							<div class="modern_section_heading">
								<h3>'.esc_html__('Additional Settings','modern').'</h3>
								<p>'.esc_html__('Form additional settings.','modern').'</p>	
							</div>';			
							if(!empty($row[0]) && isset($row[0]->Additional_Settings) ){
								$additional_settings = json_decode($row[0]->Additional_Settings);
								$color_type = isset($additional_settings->color_type) ? $additional_settings->color_type : '';
								$back_color = $color1 = $color2 = $percent1 = $percent2 = $degree = $gradientType = $ver = $hori = $dia = $custom_border = $bb_width = '';
								if($color_type == 'solid'){
									$back_color = $additional_settings->back_color;
								}else{
									$color1 = isset($additional_settings->color1) ? $additional_settings->color1 : '';
									$color2 = isset($additional_settings->color2) ? $additional_settings->color2 : '';
									$percent1 = isset($additional_settings->percent1) ? $additional_settings->percent1 : '';
									$percent2 = isset($additional_settings->percent2) ? $additional_settings->percent2 : '';
									$gradientType = isset($additional_settings->gradient_type) ? $additional_settings->gradient_type : '';
									$ver = ($gradientType == 'vertical') ? "selected" : '';
									$hori = ($gradientType == 'horizontal') ? "selected" : '';
									$dia = ($gradientType == 'diagonal') ? "selected" : '';
									$degree = isset($additional_settings->degree) ? $additional_settings->degree : '';
								}
								$font_size = isset($additional_settings->font_size) ? $additional_settings->font_size : '';
								$font_weight = isset($additional_settings->font_weight) ? $additional_settings->font_weight : '';
								$text_color = isset($additional_settings->txt_color) ? $additional_settings->txt_color : '';
								
								$custom_border = isset($additional_settings->custom_border) ? $additional_settings->custom_border : '';
								$bb_width = isset($additional_settings->bb_width) ? $additional_settings->bb_width : '';
								$btn_border_color = isset($additional_settings->btn_border_color) ? $additional_settings->btn_border_color : '';
								$btn_radius = isset($additional_settings->btn_radius) ? $additional_settings->btn_radius : '0px 0px 0px 0px';
					
								$hr_btn_border_color = isset($additional_settings->hr_btn_border_color) ? $additional_settings->hr_btn_border_color : '';
								$button_inside = isset($additional_settings->form_inside) ? $additional_settings->form_inside : '';
								$button_hover = isset($additional_settings->button_hover) ? $additional_settings->button_hover : '';
								$hr_bck_color = isset($additional_settings->hr_bck_color) ? $additional_settings->hr_bck_color : '';
								$hr_txt_color = isset($additional_settings->hr_txt_color) ? $additional_settings->hr_txt_color : '';
								$custom_action = isset($additional_settings->custom_action) ? $additional_settings->custom_action : '';
								
								
								$padding_type = isset($additional_settings->padding_type) ? $additional_settings->padding_type : '';
								$btn_padding = isset($additional_settings->btn_padding) ? $additional_settings->btn_padding : '';
								
								
								$input_radius = isset($additional_settings->input_radius) ? $additional_settings->input_radius : '0px 0px 0px 0px';			
								$fields_size = isset($additional_settings->fields_size) ? $additional_settings->fields_size : '';
								$input_back_color = isset($additional_settings->inp_back_clr) ? $additional_settings->inp_back_clr : '';
								$input_border_color = isset($additional_settings->inp_border_clr) ? $additional_settings->inp_border_clr : '';
								$input_font_color = isset($additional_settings->inp_fnt_clr) ? $additional_settings->inp_fnt_clr : '';
								$input_place_color = isset($additional_settings->input_place_color) ? $additional_settings->input_place_color : '';
								$input_margin = isset($additional_settings->input_margin) ? $additional_settings->input_margin : '';
							}else{
								/*$font_size = $font_weight = $color_type = $back_color = $color1 = $color2 = $percent1 =$percent2 = $degree = $ver = $hori = $dia = $text_color = $button_inside = $custom_action = $input_back_color = $input_border_color = $input_font_color = $btn_radius = $btn_padding = $input_radius = $fields_size = $hr_bck_color = $hr_txt_color = $button_hover = $btn_border_color = $hr_btn_border_color = '';*/
							}
							
							$result .= '<h3>'.esc_html__('Button Settings','modern').'</h3>
							<div class="modern_button_settings">
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Font Size','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_btn_fnt_siz" value="'.esc_attr($font_size).'">
									<p class="modern_input_help">'.esc_html__('Enter font size in number.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Font Weight','modern').'</label>
								<div class="modern_input_inner">
									<select id="btn_font_weight">
										<option value="100" '.($font_weight == '100' ? 'selected' : '').'>100</option>
										<option value="200" '.($font_weight == '200' ? 'selected' : '').'>200</option>
										<option value="300" '.($font_weight == '300' ? 'selected' : '').'>300</option>
										<option value="400" '.($font_weight == '400' ? 'selected' : '').'>400</option>
										<option value="500" '.($font_weight == '500' ? 'selected' : '').'>500</option>
										<option value="600" '.($font_weight == '600' ? 'selected' : '').'>600</option>
										<option value="700" '.($font_weight == '700' ? 'selected' : '').'>700</option>
										<option value="800" '.($font_weight == '800' ? 'selected' : '').'>800</option>
										<option value="900" '.($font_weight == '900' ? 'selected' : '').'>900</option>
									</select>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Padding','modern').'</label>
								<div class="modern_input_inner">
									<select id="btn_padding_type">
										<option value="default" '.($padding_type == 'default' ? 'selected' : '').'>Default</option>
										<option value="custom" '.($padding_type == 'custom' ? 'selected' : '').'>Custom</option>
									</select>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input btn_custom_padding" style="display:none;">
								<label class="modern_label">'.esc_html__('Custom Padding','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_btn_padding" value="'.esc_attr($btn_padding).'">
									<p class="modern_input_help">'.esc_html__('You can change each of the number individually like 5px 10px 5px 10px. Please don\'t add comma(,) between the values, always keep empty space in between them. Using this you can manage your button size.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Color Style','modern').'</label>
								<div class="modern_input_inner">
									<select id="btn_color_type">
										<option value="solid" '.($color_type == 'solid' ? 'selected' : '').'>'.esc_html__('Solid','modern').'</option>
										<option value="gradient" '.($color_type == 'gradient' ? 'selected' : '').'>'.esc_html__('Gradient','modern').'</option>
									</select>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input solid_color">
								<label class="modern_label">'.esc_html__('Background Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="color-picker modern_color_picker modern_btn_back_color" value="'.esc_attr($back_color).'">
								</div>
							</div>
							<div class="gradient_color" style="display:none;">
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Gradient Color 1','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_gradient_color1" value="'.esc_attr($color1).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Gradient Color 2','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_gradient_color2" value="'.esc_attr($color2).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Percent One','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_percent1" value="'.esc_attr($percent1).'">
									<p class="modern_input_help">'.esc_html__('Enter numeric value here.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Percent Two','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_percent2" value="'.esc_attr($percent2).'">
									<p class="modern_input_help">'.esc_html__('Enter numeric value here.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Gradient Type','modern').'</label>
								<div class="modern_input_inner">
									<select id="btn_gradient_type">
										<option value="vertical" '.$ver.'>'.esc_html__('Vertical','modern').'</option>
										<option value="horizontal" '.$hori.'>'.esc_html__('Horizontal','modern').'</option>
										<option value="diagonal" '.$dia.'>'.esc_html__('Diagonal Up / Diagonal Down','modern').'</option>
									</select>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input diagonal_degree" style="display:none;">
								<label class="modern_label">'.esc_html__('Degree','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_dia_degree" value="'.esc_attr($degree).'">
									<p class="modern_input_help">'.esc_html__('Please enter the degree of angle, Ex: 20,30,45(Do not add any suffix).Both +ve and -ve numbers are acceptable here.','modern').'</p>
								</div>
							</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Text Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_btn_txt_color" value="'.esc_attr($text_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Custom Border','modern').'</label>
								<div class="modern_input_inner">
									<label class="modern_label">Yes <input type="checkbox" class="modern_custom_border" value="yes" '.($custom_border=='yes' ? 'checked' : '').'></label>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input enable_custom_border">
								<label class="modern_label">'.esc_html__('Border Width','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox bb_width" value="'.esc_attr($bb_width).'" placeholder="'.esc_html__('2px','modern').'">
									<p class="modern_input_help">'.esc_html__('Value will be in modern.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input enable_custom_border">
								<label class="modern_label">'.esc_html__('Border Radius','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_btn_radius" value="'.esc_attr($btn_radius).'">
									<p class="modern_input_help">'.esc_html__('You can change each of the number individually like 5px 10px 5px 10px. Please don\'t add comma(,) between the values, always keep empty space in between them.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input enable_custom_border">
								<label class="modern_label">'.esc_html__('Border Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_btn_border_color" value="'.esc_attr($btn_border_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Inside Form','modern').'</label>
								<div class="modern_input_inner">
									<label class="modern_label">Yes <input type="checkbox" class="button_inside" value="yes" '.($button_inside=='yes' ? 'checked' : '').'></label>
									<p class="modern_input_help">'.esc_html__('This setting will only work for newsletter forms.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Hover','modern').'</label>
								<div class="modern_input_inner">
									<label class="modern_label">Yes <input type="checkbox" class="form_button_hover" value="yes" '.($button_hover=='yes' ? 'checked' : '').'></label>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input modern_enable_hover">
								<label class="modern_label">'.esc_html__('Background Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_hover_back_color" value="'.esc_attr($hr_bck_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input modern_enable_hover">
								<label class="modern_label">'.esc_html__('Text Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_hover_txt_color" value="'.esc_attr($hr_txt_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input modern_enable_hover">
								<label class="modern_label">'.esc_html__('Hover Border Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_hr_btn_border_color" value="'.esc_attr($hr_btn_border_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Custom Action','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_custom_action" value="'.esc_attr($custom_action).'">
									<p class="modern_input_help">'.esc_html__('You can add custom action URL if you want to control this form according to your need.','modern').'</p>
								</div>
							</div>
							</div>
							<h3>'.esc_html__('Input Field Settings','modern').'</h3>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Fields Size','modern').'</label>
								<div class="modern_input_inner">
									<label class="modern_label">Large <input type="checkbox" class="fields_size" value="yes" '.($fields_size=='yes' ? 'checked' : '').'></label>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Radius','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_input_radius" value="'.esc_attr($input_radius).'">
									<p class="modern_input_help">'.esc_html__('You can change each of the number individually like 5px 10px 5px 10px. Please don\'t add comma(,) between the values, always keep empty space in between them.','modern').'</p>
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Background Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_input_back_color" value="'.esc_attr($input_back_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Border Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_input_border_color" value="'.esc_attr($input_border_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Font Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_input_font_color" value="'.esc_attr($input_font_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Placeholder Color','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_color_picker modern_input_place_color" value="'.esc_attr($input_place_color).'">
								</div>
							</div>
							<div class="modern_admin_input modern_inline_input">
								<label class="modern_label">'.esc_html__('Margin Form Bottom','modern').'</label>
								<div class="modern_input_inner">
									<input type="text" class="modern_inputbox modern_input_margin" value="'.esc_attr($input_margin).'">
									<p class="modern_input_help">'.esc_html__('Add custom margin from bottom.Enter numeric value here.','modern').'</p>
								</div>
							</div>
						</div>';
				$result .= '<button class="modern_btn modern_preview_form" type="button">'.esc_html__('Preview','modern').'</button>';		
				$result .= '<a class="modern_btn" id="addi_sett_tab_update">'.esc_html__('Update','modern').'</a>';
				$result .= '<div class="modern_loader_img modern_form_loader"><div></div><div></div></div>';
		$result .= '</div>';
		//Preview Popup
		$result .= '<div class="modern_toggle_div modern_preview_box">
					<div class="modern_form">
						<div class="modern_toggle_div_close"></div>
						<div class="modern_preview_wrapper"></div>
					</div>
				</div>';
		$result .= '</div>';
		echo $result;
?>