<?php
global $wpdb;
$table_name = $wpdb->prefix . 'modern_form_database';
$results = $wpdb->get_results ( "SELECT * FROM  $table_name" );

?>
<div class="ul_main_wrapper">
	<div class="ul_content_wrapper ul_form_builder_wrapper">
		<h3 class="modern_page_header">Form Database <span>- Powered by Modern (1.0.0)</span></h3>
		 <div class="modern_tabledata">
			 <table id="modern_database_table" class="table table-striped">
				<thead>
				  <tr>
					<th><input type="checkbox" id="master_check"></th>
					<th>#</th>
					<th>Form Name</th>
					<th>User Email</th>
					<th>Form Data</th>
					<th>Date</th>
					<th>Action</th>
				  </tr>
				</thead>
				<tbody>
					
					<?php
					$rowNumber = 1;
						foreach( $results as $data ){
							echo '<tr data-rowID="'.$data->ID.'">';
							echo '<td><input type="checkbox" class="sub_chk" data-rowID="'.$data->ID.'"></td>';
							echo '<td>'.$rowNumber.'</td>';
							echo '<td>'.$data->Form_Name.'</td>';
							echo '<td>'.$data->User_Email.'</td>';
							
							echo '<td>';
								foreach( json_decode($data->Form_Data) as $key => $fields ){
									echo $key . ': ' . $fields . '<br>';
								}
							echo '</td>';
							
							echo '<td>'.$data->Date_Created.'</td>';
							echo '<td><a href="javascript:;" class="modern_form_data_remove" title="delete" data-rowID="'.$data->ID.'"><span class="fa fa-trash-o"></span></a></td>';
							echo '</tr>';
							$rowNumber++;
						}
					?>
					
				</tbody>
			</table>
		</div>
		<button class="modern_btn" type="button" id="delete_all_form_data">Delete Selected</button>
	</div>
</div>