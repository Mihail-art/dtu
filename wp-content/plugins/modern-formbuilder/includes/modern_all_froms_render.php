<?php
global $wpdb;
$table_name = $wpdb->prefix . 'modern_form_builder';
$results = $wpdb->get_results ( "SELECT * FROM  $table_name ORDER BY Name" );
?>
<div class="ul_main_wrapper">
	<div class="ul_content_wrapper ul_form_builder_wrapper">
	
		
		<?php if( !isset($_GET['action']) ){ ?>
			<h3 class="modern_page_header"><?php echo esc_html__('Modern Form Builder','modern');?></h3>
			<div class="modern_add_new_btn">
				<a class="modern_btn ul_popup_link" data-popup="create_form_popup"><?php echo esc_html__('Create New','modern');?></a>
				<a href="javascript:;"  class="modern_btn mt4_form_export"><?php echo esc_html__('Export','modern');?></a>
				<a href="javascript:;" class="modern_btn mt4_import_poup"><?php echo esc_html__('Import','modern');?></a>
			</div>
		<?php }else{
			echo '<h3 class="modern_page_header">Edit Form <span>- Powered by Modern (1.0.0)</span></h3>';
		} ?>
	<?php admin_url('admin.php?page=modern-forms&action=edit&id=0'); 
		if( !isset($_GET['action']) ){ ?>
		 <div class="modern_tabledata">
			 <table class="table table-striped">
				<thead>
				  <tr>
					<th>#</th>
					<th><?php echo esc_html__('Form Name','modern');?></th>
					<th><?php echo esc_html__('Shortcode','modern');?></th>
					<th><?php echo esc_html__('Date','modern');?></th>
					<th><?php echo esc_html__('Action','modern');?></th>
				  </tr>
				</thead>
				<tbody>
				<?php if( !empty($results) ){
							$count = 1;
							foreach( $results as $row ){
							$edit_url = admin_url( 'admin.php?page=modern-forms&action=edit&id='.$row->ID.'' );
							$shortcode = '[lead_form select_form="'.$row->ID.'"]';
							?>
								  <tr>
									<td><?php echo esc_html($count);?></td>
									<td>
										<a href="<?php echo esc_url($edit_url);?>"><?php echo esc_html($row->Name);?></a>
									</td>
									<td><?php echo esc_html($shortcode);?></td>
									<td><?php echo esc_html($row->Date_Created);?></td>
									<td>
										<div class="modern_tabledata_btn_list">
											<a href="<?php echo esc_url($edit_url);?>" title="Edit"><i class="fa fa-pencil"></i></a>
											<a href="javascript:;" class="modern_form_copy" data-formID="<?php echo esc_attr($row->ID);?>" title="Copy"><i class="fa fa-files-o"></i></a>
											<a href="javascript:;" class="modern_form_download" data-formID="<?php echo esc_attr($row->ID);?>" title="Download"><i class="fa fa-download"></i></a>
											<a href="javascript:;" class="modern_form_remove" data-formID="<?php echo esc_attr($row->ID);?>" title="Delete"><i class="fa fa-trash-o"></i></a>
										</div>
									</td>
								  </tr>
							<?php
							$count++;
							}
					}else{ ?>
					<tr class="no-items"><td class="colspanchange" colspan="5"><?php echo esc_html__('No forms found.','modern');?></td></tr>
				<?php	
				} ?>
				</tbody>
			</table>
		</div>
		<?php }else{
			//require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/modern_form_edit.php';
			$formID = isset($_GET['id']) ? $_GET['id'] : '';
			echo '<input type="hidden" class="modern_form_id" value="'.esc_attr($formID).'">';
			$this->modern_form_main_page();
		} ?>
	</div>
</div>


<!-- create form popup start -->
<div id="create_form_popup" class="ul_popup_wrapper">
	<div class="ul_popup_inner">
		<div class="ul_popup_close" title="Close"></div>
		<div class="ul_popup_heading">
			<h3><?php echo esc_html__('Create New','modern');?></h3>
		</div>
		<div class="ul_popup_body">
			<form class="ul_validation_form">
				<div class="ul_create_form">
					<input type="hidden" class="modern_home_url" value="<?php echo home_url();?>">
					<input type="text" placeholder="Enter Form Name">
					<input type="button" value="Create" class="modern_btn modern_create_new_form">
					<div class="modern_loader_img modern_form_loader"><div></div><div></div></div>
				</div>
			</form>
		</div>
	</div>
</div>
<div id="import_form_popup" class="ul_popup_wrapper">
	<div class="ul_popup_inner">
		<div class="ul_popup_close" title="Close"></div>
		<div class="ul_popup_body">
			<p><?php echo esc_html__('Input your backup file below and hit Import to restore your Forms from a backup.', 'modern')?></p>
			<textarea rows="4" cols="50" class="mt4_input_backup"></textarea>
			<input type="button" value="Import" class="modern_btn modern_import_form_btn">
			<div class="modern_loader_img modern_form_loader"><div></div><div></div></div>
		</div>
	</div>
</div>
<!-- create form popup end -->

<!-- open class 'alert_open' || success class 'um_success' || error class 'um_error' -->
<div class="um_alert_wrapper"> 
	<div class="um_alert_inner">
		<p></p>
	</div>
</div>