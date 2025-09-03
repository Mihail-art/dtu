<?php
/** 
 * Modern Form
*/

add_action( 'vc_before_init', 'moderns_formbuilder_map' );
function moderns_formbuilder_map(){
	global $wpdb;
	$table_name = $wpdb->prefix . 'modern_form_builder';
	$row = $wpdb->get_results ( "SELECT Name,ID FROM $table_name ORDER BY Name" );
	$forms['None'] = '0';
	if(!empty($row)){
		foreach( $row as $form ){
			$forms[$form->Name] = $form->ID;
		}
	}else{ $forms = array( '0' => 'No form' ); }
	
	//Get Custom Form From Autoresponders
	$CustomHtml = get_option('modern_custom_html_settings');
	if(!empty($CustomHtml)){
		foreach($CustomHtml as $custom_form){
			$form_name = $custom_form['form_name'];
			$forms[$form_name] = 'custom_form';
		}
	}
	
   vc_map( array(
      "name" => __( "Form", "modern" ),
      "base" => "lead_form",
	  "category" => __('Modern Theme','modern'), 
	  "icon"	 => plugin_dir_url( __FILE__ ) . 'images/Form.png',
      "params" => array(
         array(
            "type" => "dropdown",
            "holder" => "div",           
            "heading" => __( "Select Form", "modern" ),
            "param_name" => "select_form",
			'admin_label' => false,
			"value" => $forms,
			"description" => __('<a href="'.get_admin_url().'admin.php?page=modern-forms" target=_blank>Create Form.</a>',"modern")
           )
      ),
   ) );
}

/**
 * modern Form
*/
add_shortcode('lead_form','modern_form_view');
function  modern_form_view($atts,$content){
	extract( shortcode_atts(
		array(										
			'select_form'=>''
		   ),$atts ) );
	$css = '';
	$id = uniqid();
	if( isset($select_form) ){
		$render = '';
		if($select_form == 'custom_form'){
			$CustomHtml = get_option('modern_custom_html_settings');
			$render .= '<div class="modern_form_render"><div class="row">';
			foreach($CustomHtml as $custom_form){
				$render .= base64_decode($custom_form['customhtml']);
			}
			$render .= '</div></div>';
		}else{
		global $wpdb;
		$table_name = $wpdb->prefix . 'modern_form_builder';
		if( !empty($select_form) ){
			$row = $wpdb->get_results ( "SELECT * FROM  $table_name WHERE ID = $select_form" );
		}else{
			$row = $wpdb->get_results ( "SELECT * FROM  $table_name" );
		}
		if(empty($row)){
			return;
		}
		 $messages 		   = json_decode($row[0]->Messages);
		 $success 	       = !empty($messages[0]) ? $messages[0] : 'Thank you for your message. It has been sent.';
		 $error 	   	   = !empty($messages[1]) ? $messages[1] : 'There was an error trying to send your message. Please try again later.';
		 $validation 	   = !empty($messages[2]) ? $messages[2] : 'One or more fields have an error. Please check and try again.';
		 $required 	 	   = !empty($messages[3]) ? $messages[3] : 'The field is required.';
		 $email_validation = !empty($messages[4]) ? $messages[4] : 'Invalid email address.';
		 
		 $addi_sett = json_decode($row[0]->Additional_Settings);
		 if( !empty($addi_sett->custom_action) ){
			$btn_cls = '';
			$type = "submit";
		 }else{
			$btn_cls = ($row[0]->Render_As == 'autoresponder') ? 'modern_newsletter_submit' : ($row[0]->Render_As == 'both' ? 'modern_form_submit_both' : 'modern_form_submit' );
			$type = "button";
		 }
		 if( isset($addi_sett->form_inside) && $addi_sett->form_inside == 'yes' ){
			 $btn_cls .= ' modern_button_inside';
			 $wrap = ' modern_button_inside_wrap';
		 }else{ $wrap = ''; }
		 
		 
		 $btn_cls .= isset($addi_sett->padding_type) && $addi_sett->padding_type == 'default' ? ' modern_button_default_size' : '';
		 $big_field = isset($addi_sett->fields_size) && $addi_sett->fields_size == 'yes' ? ' modern_big_input_box' : '';
		 $render .= !empty($addi_sett->custom_action) ? '<form method="post" action="'.esc_url($addi_sett->custom_action).'">' : '';
		 $render .= '<div class="modern_form_render'.esc_attr($big_field).' modern_form_'.esc_attr($id).'"><div class="row">';
		 $render .= '<div class="modern_messages" style="display:none;">
						<input type="hidden" value="'.$success.'">
						<input type="hidden" value="'.$error.'">
						<input type="hidden" value="'.$validation.'">
						<input type="hidden" value="'.$required.'">
						<input type="hidden" value="'.$email_validation.'">
					</div>';
		 if( !empty($row) && ($row[0]->Render_As == 'autoresponder' || $row[0]->Render_As == 'both') ){
			$resp_name = json_decode($row[0]->Responder);
			$render .= '<input type="hidden" class="responder_data" data-responder="'.esc_attr($resp_name->responder).'" data-responder_listid="'.esc_attr($resp_name->list_id).'" data-responder_listname="'.esc_attr($resp_name->list_name).'" data-name_field="'.esc_attr($resp_name->name_field).'" data-email_field="'.esc_attr($resp_name->email_field).'" data-listType="'.esc_attr($resp_name->listType).'">';
			$render .= '<div class="modern_newsletter_wrapper'.esc_attr($wrap).'"><div class="row">';
		 }
		 if( !empty($row[0]->Data) ){
			 $data = json_decode(base64_decode($row[0]->Data));
			 foreach( $data as $fields ){
			 $col = $fields->column_data->columns;
				$render .= '<div class="col-xs-12 col-md-'.esc_attr($col).' col-lg-'.esc_attr($col).'">';
					foreach( $fields as $k => $v ){
						$fieldType = explode('_',$k)[0];
						if( $fieldType != 'column' ){
							switch( $fieldType ){
								case 'text':
									$required = ($v->required == 1) ? ' modern_req_field' : '';
									$render .= '<div class="form-group" data-fieldType="text">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<input type="text" class="form-control'.esc_attr($required).'" placeholder="'.esc_attr($v->placeholder).'" name="'.esc_attr($v->name).'">';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'email':
									$required = ($v->required == 1) ? ' modern_req_field' : '';
									$render .= '<div class="form-group" data-fieldType="email">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<input type="text" class="form-control'.esc_attr($required).'" placeholder="'.esc_attr($v->placeholder).'" name="'.esc_attr($v->name).'">';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'textarea':
									$required = ($v->required == 1) ? ' modern_req_field' : '';
									$render .= '<div class="form-group" data-fieldType="textarea">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<textarea class="form-control'.esc_attr($required).'" placeholder="'.esc_attr($v->placeholder).'" name="'.esc_attr($v->name).'"></textarea>';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
									
								break;
								
								case 'checkboxgroup':
									$inline = ($v->inline == 1) ? ' checkbox-inline' : '';
									$render .= '<div class="checkbox form-group" data-fieldType="checkboxgroup">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									foreach( $v->checkboxoptions as $options ){
										$render .= '<label class="'.esc_attr($inline).' check_optn"><input type="checkbox" name="'.esc_attr($v->name).'[]" value="'.esc_attr($options->value).'">'.esc_html($options->label).'</label>';
									}
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'select':
									$multiple = ($v->multiple == 1) ? 'multiple' : '';
									$render .= '<div class="form-group" data-fieldType="select">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<select class="form-control" '.esc_attr($multiple).'>';
												foreach( $v->selectoptions as $options ){
													$render .= '<option value="'.esc_attr($options->value).'">'.esc_html($options->label).'</option>';
												}
									$render .= '</select>';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'radiogroup':
									$inline = ($v->inline == 1) ? ' radio-inline' : '';
									$render .= '<div class="radio form-group" data-fieldType="radiogroup">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									foreach( $v->radiooptions as $options ){
										$render .= '<label class="'.esc_attr($inline).' radio_optn"><input type="radio" name="'.esc_attr($v->name).'" value="'.esc_attr($options->value).'">'.esc_html($options->label).'</label>';
									}
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'number':
									$required = ($v->required == 1) ? ' modern_req_field' : '';
									$render .= '<div class="form-group" data-fieldType="number">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<input type="number" class="form-control'.esc_attr($required).'" placeholder="'.esc_attr($v->placeholder).'" name="'.esc_attr($v->name).'">';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'date':
									$required = ($v->required == 1) ? ' modern_req_field' : '';
									$render .= '<div class="form-group" data-fieldType="date">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<input type="date" class="form-control'.esc_attr($required).'" name="'.esc_attr($v->name).'">';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'fileupload':
									$required = ($v->required == 1) ? ' modern_req_field' : '';
									$multiple = ($v->multifiles == 1) ? 'multiple' : '';
									$render .= '<div class="form-group" data-fieldType="fileupload">';
									$render .= !empty($v->label) ? '<label for="'.esc_attr($v->label).'" class="modern_label">'.esc_html($v->label).'</label>' : '';
									$render .= !empty($v->help) ? '<div class="modern_input_wrap">' : '';
									$render .= '<input type="file" class="form-control'.esc_attr($required).'" name="'.esc_attr($v->name).'" '.esc_attr($multiple).'>';
									$render .= !empty($v->help) ? '<div class="modern_input_info">
												<span class="modern_input_info_icon"><i class="fa fa-info-circle" aria-hidden="true"></i></span>
												<div class="modern_input_tooltip">'.esc_html($v->help).'</div>
											</div></div>' : '';
									$render .= '</div>';
								break;
								
								case 'button':
									$btn_cls .= !empty($v->className) ? ' '.$v->className : '';
									$required = (isset($v->required) && $v->required == 1) ? ' modern_req_field' : '';
									$render .= '<div class="form-group" data-fieldType="button"><button type="'.esc_attr($type).'" class="modern_btn_'.$id.' modern_btn '.esc_attr($btn_cls).'" name="'.esc_attr($v->name).'" data-form_id="'.$select_form.'">'.esc_html($v->label).'';
									$style = !empty($v->label) ? 'style=margin-left:10px;' : '';
									$render .= !empty($v->icon) ? '<span class="'.esc_attr($v->icon).'" '.esc_attr($style).'></span>' : '';
									$render .= '</button><div class="modern_loader_img"><div></div><div></div></div></div>';
								break;
							}
						}
					}
					$render .= '</div>';
				}
			}
			
			if( !empty($row) && ($row[0]->Render_As == 'autoresponder' || $row[0]->Render_As == 'both') ){
				$render .= '</div></div>';
			}
			
			$render .= '<div class="modern_form_msg" style="display:none"><p></p></div>';
			$render .= '</div></div>';
			$render .= '<div class="um_alert_wrapper"> 
							<div class="um_alert_inner">
								<p></p>
							</div>
						</div>';
			$render .= !empty($addi_sett->custom_action) ? '</form>' : '';
			
				$btn_id = isset($id) ? $id : '';
				$css .= '.modern_form_'.esc_attr($id).' .form-group .modern_btn_'.$btn_id.'{';
					if( isset($addi_sett->color_type) && $addi_sett->color_type == 'solid' ){
						$css .= (!empty($addi_sett->back_color)) ? 'background-color: '.esc_html($addi_sett->back_color).';border-color: '.esc_html($addi_sett->back_color).';' : '';
					}else{
						$grad_values = array();
						$grad_values['type']     = isset($addi_sett->gradient_type) ? $addi_sett->gradient_type : '';
						$grad_values['degree']   = isset($addi_sett->degree) ? $addi_sett->degree : '';
						$grad_values['color1']   = isset($addi_sett->color1) ? $addi_sett->color1 : '';
						$grad_values['color2']   = isset($addi_sett->color2) ? $addi_sett->color2 : '';
						$grad_values['percent1'] = isset($addi_sett->percent1) ? rtrim($addi_sett->percent1,'%').'%' : '';
						$grad_values['percent2'] = isset($addi_sett->percent2) ? rtrim($addi_sett->percent2,'%').'%' : '';
						$css .= modern_set_gradient_color($grad_values);
					}
					
					$css .= !empty($addi_sett->font_size) ? 'font-size:'.esc_attr(rtrim($addi_sett->font_size,'px')).'px;' : '';
					$css .= !empty($addi_sett->font_weight) ? 'font-weight:'.esc_attr($addi_sett->font_weight).';' : '';
					$css .= !empty($addi_sett->txt_color) ? 'color:'.esc_attr($addi_sett->txt_color).';' : '';
					if(isset($addi_sett->padding_type) && $addi_sett->padding_type == 'custom'){
					$css .= !empty($addi_sett->btn_padding) ? 'padding: '.esc_html($addi_sett->btn_padding).';' : '';
					}
					
					if(isset($addi_sett->custom_border) && $addi_sett->custom_border == 'yes'){
					$css .= !empty($addi_sett->bb_width) ? 'border: '.rtrim($addi_sett->bb_width,'px').'px solid '.$addi_sett->btn_border_color.';' : '';
					$css .= !empty($addi_sett->btn_radius) ? 'border-radius: '.esc_html($addi_sett->btn_radius).';' : '';
					}
					
				$css .= '}';
				//Button Hover
				if(isset($addi_sett->button_hover) && $addi_sett->button_hover=='yes'){
					$css .= '.modern_form_'.esc_attr($id).' .form-group .modern_btn_'.$btn_id.':hover{';
					$css .= !empty($addi_sett->hr_bck_color) ? 'background: '.esc_html($addi_sett->hr_bck_color).';' : '';
					$css .= !empty($addi_sett->hr_txt_color) ? 'color: '.esc_html($addi_sett->hr_txt_color).';' : '';
					$css .= !empty($addi_sett->hr_btn_border_color) ? 'border-color: '.esc_html($addi_sett->hr_btn_border_color).';' : '';
					$css .= '}';
				}
				$css .= '.modern_form_'.esc_attr($id).' .form-group .form-control{';
					$css .= !empty($addi_sett->inp_back_clr) ? 'background: '.esc_attr($addi_sett->inp_back_clr).';' : '';
					$css .= !empty($addi_sett->inp_border_clr) ? 'border-color: '.esc_attr($addi_sett->inp_border_clr).';' : '';
					$css .= !empty($addi_sett->inp_fnt_clr) ? 'color: '.esc_attr($addi_sett->inp_fnt_clr).';' : '';
					$css .= !empty($addi_sett->input_radius) ? 'border-radius: '.esc_html($addi_sett->input_radius).';' : '';
				$css .= '}';
				
				$css .= '.modern_form_'.esc_attr($id).' .form-group{';
					$css .= !empty($addi_sett->input_margin) ? 'margin-bottom: '.esc_html($addi_sett->input_margin).'px;' : '';
				$css .= '}';
								
				//Placeholder CSS
				if(!empty($addi_sett->input_place_color)){
					$css .= '.modern_form_'.esc_attr($id).' .form-control::-webkit-input-placeholder { 
								  color: '.esc_attr($addi_sett->input_place_color).';
								}
								.modern_form_'.esc_attr($id).' .form-control::-moz-placeholder { 
								  color: '.esc_attr($addi_sett->input_place_color).';
								}
								.modern_form_'.esc_attr($id).' .form-control:-ms-input-placeholder { 
								  color: '.esc_attr($addi_sett->input_place_color).';
								}
								.modern_form_'.esc_attr($id).' .form-control:-moz-placeholder {
								  color: '.esc_attr($addi_sett->input_place_color).';
								}';
				}
				
				$css .= '.modern_form_'.esc_attr($id).' label.modern_label,.modern_form_'.esc_attr($id).' label.check_optn{';
					$css .= !empty($addi_sett->inp_fnt_clr) ? 'color: '.esc_attr($addi_sett->inp_fnt_clr).';' : '';
				$css .= '}';
			global $modern_index_css;
			$modern_index_css[] = $css;
		}
		return $render;
	}
}