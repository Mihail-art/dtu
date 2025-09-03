<div class="modern_content_wrapper autoresponder">		
	<h3 class="modern_page_header"><?php esc_html_e("Connect Your Autoresponder ","modern");?></h3>
	<div class="modern_autoresponder_wrapper">		
		<div class="modern_autoresponder_list">
			<ul>
				<li <?php echo isset($autoresponder['Aweber']) && !empty($autoresponder['Aweber']) ? 'class="active"' : ''; ?>><a href="#Aweber"><span class="icon"></span><?php esc_html_e(" Aweber","modern");?></a></li>
				<li <?php echo isset($autoresponder['ActiveCampaign']) && !empty($autoresponder['ActiveCampaign']) ? 'class="active"' : ''; ?>><a href="#ActiveCampaign"><span class="icon"></span><?php esc_html_e(" ActiveCampaign","modern");?></a></li>
				<li <?php echo isset($autoresponder['Benchmark']) && !empty($autoresponder['Benchmark']) ? 'class="active"' : ''; ?>><a href="#Benchmark"><span class="icon"></span><?php esc_html_e(" Benchmark","modern");?></a></li>
				<li <?php echo isset($autoresponder['ConstantContact']) && !empty($autoresponder['ConstantContact']) ? 'class="active"' : ''; ?>><a href="#ConstantContact"><span class="icon"></span><?php esc_html_e(" Constant Contact","modern");?></a></li>
				<li <?php echo isset($autoresponder['ConvertKit']) && !empty($autoresponder['ConvertKit']) ? 'class="active"' : ''; ?>><a href="#ConvertKit"><span class="icon"></span><?php esc_html_e(" ConvertKit","modern");?></a></li>	
				<li <?php echo isset($autoresponder['CampaignMonitor']) && !empty($autoresponder['CampaignMonitor']) ? 'class="active"' : ''; ?>><a href="#CampaignMonitor"><span class="icon"></span><?php esc_html_e(" Campaign Monitor","modern");?></a></li>
				<li <?php echo isset($autoresponder['Drip']) && !empty($autoresponder['Drip']) ? 'class="active"' : ''; ?>><a href="#Drip"><span class="icon"></span><?php esc_html_e(" Drip","modern");?></a></li>		
				<li <?php echo isset($autoresponder['GetResponse']) && !empty($autoresponder['GetResponse']) ? 'class="active"' : ''; ?>><a href="#GetResponse"><span class="icon"></span><?php esc_html_e(" GetResponse","modern");?></a></li>
				<li <?php echo isset($autoresponder['Hubspot']) && !empty($autoresponder['Hubspot']) ? 'class="active"' : ''; ?>><a href="#Hubspot"><span class="icon"></span><?php esc_html_e(" Hubspot","modern");?></a></li>	
				<li <?php echo isset($autoresponder['iContact']) && !empty($autoresponder['iContact']) ? 'class="active"' : ''; ?>><a href="#iContact"><span class="icon"></span><?php esc_html_e(" iContact","modern");?></a></li>	
				<li <?php echo isset($autoresponder['Infusionsoft']) && !empty($autoresponder['Infusionsoft']) ? 'class="active"' : ''; ?>><a href="#Infusionsoft"><span class="icon"></span><?php esc_html_e(" Infusion Soft","modern");?></a></li>	
				<li <?php echo isset($autoresponder['Mailchimp']) && !empty($autoresponder['Mailchimp']) ? 'class="active"' : ''; ?>><a href="#Mailchimp"><span class="icon"></span><?php esc_html_e(" Mailchimp","modern");?></a></li>	
				<li <?php echo isset($autoresponder['MailerLite']) && !empty($autoresponder['MailerLite']) ? 'class="active"' : ''; ?>><a href="#MailerLite"><span class="icon"></span><?php esc_html_e(" MailerLite","modern");?></a></li>	
				<li <?php echo isset($autoresponder['MarketHero']) && !empty($autoresponder['MarketHero']) ? 'class="active"' : ''; ?>><a href="#MarketHero"><span class="icon"></span><?php esc_html_e(" MarketHero","modern");?></a></li>			
				<li <?php echo isset($autoresponder['Sendloop']) && !empty($autoresponder['Sendloop']) ? 'class="active"' : ''; ?>><a href="#Sendloop"><span class="icon"></span><?php esc_html_e(" Sendloop","modern");?></a></li>
				<li <?php echo isset($autoresponder['SendReach']) && !empty($autoresponder['SendReach']) ? 'class="active"' : ''; ?>><a href="#SendReach"><span class="icon"></span><?php esc_html_e(" Send Reach","modern");?></a></li>
				<li <?php echo isset($autoresponder['Sendlane']) && !empty($autoresponder['Sendlane']) ? 'class="active"' : ''; ?>><a href="#Sendlane"><span class="icon"></span><?php esc_html_e(" Sendlane","modern");?></a></li>
				<li <?php echo isset($autoresponder['Sendinblue']) && !empty($autoresponder['Sendinblue']) ? 'class="active"' : ''; ?>><a href="#Sendinblue"><span class="icon"></span><?php esc_html_e(" Sendinblue","modern");?></a></li>
				<li <?php echo isset($autoresponder['Sendy']) && !empty($autoresponder['Sendy']) ? 'class="active"' : ''; ?>><a href="#Sendy"><span class="icon"></span><?php esc_html_e(" Sendy","modern");?></a></li>			
				<li <?php echo isset($autoresponder['Verticalresponse']) && !empty($autoresponder['Verticalresponse']) ? 'class="active"' : ''; ?>><a href="#Verticalresponse"><span class="icon"></span><?php esc_html_e(" Vertical Response","modern");?></a></li>
				<li <?php echo isset($autoresponder['Cleverreach']) && !empty($autoresponder['Cleverreach']) ? 'class="active"' : ''; ?>><a href="#Cleverreach"><span class="icon"></span><?php esc_html_e(" Cleverreach","modern");?></a></li>
				<li <?php echo isset($autoresponder['Sendiio']) && !empty($autoresponder['Sendiio']) ? 'class="active"' : ''; ?>><a href="#Sendiio"><span class="icon"></span><?php esc_html_e(" Sendiio","modern");?></a></li>
				<li <?php echo isset($autoresponder['CustomHtml']) && !empty($autoresponder['CustomHtml']) ? 'class="active"' : ''; ?>><a href="#CustomHtml"><span class="icon"></span><?php esc_html_e(" Custom Html","modern");?></a></li>
			</ul>
		</div>
	</div>
</div>


<div class="modern_autoresponder_popup_wrapper">  <!-- Add this class here "modern_popup_open" for open popup -->
	<div class="modern_autoresponder_popup_inner">
		<h3><?php esc_html_e("Constant Contact","modern");?></h3>
		<span class="modern_close_popup" title="Close" data-connect=""></span>
		<div class="modern_popup_body">
			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="ConstantContact" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Username:","modern");?></label>
							<input type="text" value="<?php echo isset($data['ConstantContact']['username']) ? $data['ConstantContact']['username'] : ''; ?>" placeholder="Enter Username" class="username form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Password:","modern");?></label>
							<input type="text" value="<?php echo isset($data['ConstantContact']['password']) ? $data['ConstantContact']['password'] : ''; ?>" placeholder="Enter Password" class="password form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="ConstantContact">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://www.constantcontact.com/signup.jsp" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="SendReach" > 
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Public Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['SendReach']['public_key']) ? $data['SendReach']['public_key'] : ''; ?>" placeholder="Enter Public Key" class="public_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Private Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['SendReach']['private_key']) ? $data['SendReach']['private_key'] : ''; ?>" placeholder="Enter Private Key" class="private_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="SendReach">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="http://setup.sendreach.com/setup/api-key-secret/" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="iContact" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Login Email:","modern");?></label>
							<input type="text" value="<?php echo isset($data['iContact']['login_email']) ? $data['iContact']['login_email'] : ''; ?>" placeholder="Enter Login Email" class="login_email form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("APP Id:","modern");?></label>
							<input type="text" value="<?php echo isset($data['iContact']['app_id']) ? $data['iContact']['app_id'] : ''; ?>" placeholder="Enter APP ID" class="app_id form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("APP Password:","modern");?></label>
							<input type="text" value="<?php echo isset($data['iContact']['app_password']) ? $data['iContact']['app_password'] : ''; ?>" placeholder="Enter APP Password" class="app_password form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="iContact">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="http://help.limelightcrm.com/entries/315841-Configuring-iContact-API-2-0" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Verticalresponse" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Accesstoken:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Verticalresponse']['accesstoken']) ? $data['Verticalresponse']['accesstoken'] : ''; ?>" placeholder="Enter Login Email" class="accesstoken form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Verticalresponse">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>				
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Infusionsoft" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Host:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Infusionsoft']['host_url']) ? $data['Infusionsoft']['host_url'] : ''; ?>" placeholder="Enter Host URL" class="host_url form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Infusionsoft']['api_key']) ? $data['Infusionsoft']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Infusionsoft">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://classic-infusionsoft.knowledgeowl.com/help/api-key" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Hubspot" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Hubspot']['api_key']) ? $data['Hubspot']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Hubspot">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://knowledge.hubspot.com/articles/kcs_article/integrations/how-do-i-get-my-hubspot-api-key" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Aweber" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Aweber Code","modern");?></label>
							<input type="text" value="<?php echo isset($data['Aweber']['aweber_code']) ? $data['Aweber']['aweber_code'] : ''; ?>" placeholder="Enter aweber code" class="aweber_code form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Aweber">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://auth.aweber.com/1.0/oauth/authorize_app/19930a9b" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Sendlane" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("User URL:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendlane']['user_url']) ? $data['Sendlane']['user_url'] : ''; ?>" placeholder="Enter user URL" class="user_url form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendlane']['api_key']) ? $data['Sendlane']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("HASH Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendlane']['hash_key']) ? $data['Sendlane']['hash_key'] : ''; ?>" placeholder="Enter HASH Key" class="hash_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Sendlane">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://help.convertri.com/article/90-how-to-connect-sendlane-via-api" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Mailpoet" >
					<div>
						<?php if(class_exists('WYSIJA')){ ?>
							<p><?php esc_html_e("There is no special requirement.","modern");?></p>
						<?php }else{ ?>
							<a href="https://wordpress.org/plugins/wysija-newsletters/" target="_blank"><?php esc_html_e("Active Mailpoet plugin here","modern");?></a>
						<?php } ?>
					</div>
					<div class="form-group">
						<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Mailpoet">
					</div>
					<p><a href="https://wordpress.org/plugins/wysija-newsletters/" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Benchmark" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Username:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Benchmark']['username']) ? $data['Benchmark']['username'] : ''; ?>" placeholder="Enter username" class="username form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Password:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Benchmark']['password']) ? $data['Benchmark']['password'] : ''; ?>" placeholder="Enter password" class="password form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Benchmark">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Sendy" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendy']['api_key']) ? $data['Sendy']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("List Name:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendy']['list_nm']) ? $data['Sendy']['list_nm'] : ''; ?>" placeholder="Enter List Name" class="list_nm form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("List ID:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendy']['list_id']) ? $data['Sendy']['list_id'] : ''; ?>" placeholder="Enter List ID" class="list_id form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Sendy">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Madmimi" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Madmimi']['api_key']) ? $data['Madmimi']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Username:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Madmimi']['username']) ? $data['Madmimi']['username'] : ''; ?>" placeholder="Enter Username" class="username form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Madmimi">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Mailchimp" >
					<fieldset>
						<div class="hs_right_section">
							<div class="form-group">
								<label><?php esc_html_e("API Key","modern");?></label>
								<input type="text" value="<?php echo isset($data['Mailchimp']['api_key']) ? $data['Mailchimp']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
								<span class="modern_error_msg"></span>
							</div>					
							<div class="form-group">
								<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Mailchimp">
								<div class="modern_loader_img"><div></div><div></div></div>
								<span class="modern_error_msg"></span>
							</div>
							<p><a href="http://admin.mailchimp.com/account/api" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
						</div>
					</fieldset>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="CampaignMonitor" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['CampaignMonitor']['api_key']) ? $data['CampaignMonitor']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>	
						<div class="form-group">
							<label><?php esc_html_e("Client Id:","modern");?></label>
							<input type="text" value="<?php echo isset($data['CampaignMonitor']['client_id']) ? $data['CampaignMonitor']['client_id'] : ''; ?>" placeholder="Enter Client Id" class="client_id form-control"> 
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="CampaignMonitor">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Sendinblue" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Sendinblue']['api_key']) ? $data['Sendinblue']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Sendinblue">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="GetResponse" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['GetResponse']['api_key']) ? $data['GetResponse']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="GetResponse">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://support.getresponse.com/faq/where-i-find-api-key" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="ActiveCampaign" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API URL:","modern");?></label>
							<input type="text" value="<?php echo isset($data['ActiveCampaign']['api_url']) ? $data['ActiveCampaign']['api_url'] : ''; ?>" placeholder="Enter API URL" class="api_url form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['ActiveCampaign']['api_key']) ? $data['ActiveCampaign']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="ActiveCampaign">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="http://www.activecampaign.com/help/using-the-api/" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="GoToWebinar" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Consumer Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['GoToWebinar']['consumer_key']) ? $data['GoToWebinar']['consumer_key'] : ''; ?>" placeholder="Enter API URL" class="consumer_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Consumer Secret:","modern");?></label>
							<input type="text" value="<?php echo isset($data['GoToWebinar']['consumer_secret']) ? $data['GoToWebinar']['consumer_secret'] : ''; ?>" placeholder="Enter API Key" class="consumer_secret form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("User Id:","modern");?></label>
							<input type="text" value="<?php echo isset($data['GoToWebinar']['user_id']) ? $data['GoToWebinar']['user_id'] : ''; ?>" placeholder="Enter API URL" class="user_id form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Password:","modern");?></label>
							<input type="text" value="<?php echo isset($data['GoToWebinar']['password']) ? $data['GoToWebinar']['password'] : ''; ?>" placeholder="Enter API Key" class="password form-control">
							<span class="modern_error_msg"></span>
						</div>	
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="GoToWebinar">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="ConvertKit" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['ConvertKit']['api_key']) ? $data['ConvertKit']['api_key'] : ''; ?>" placeholder="Enter API URL" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("API Secret:","modern");?></label>
							<input type="text" value="<?php echo isset($data['ConvertKit']['api_secret']) ? $data['ConvertKit']['api_secret'] : ''; ?>" placeholder="Enter API Key" class="api_secret form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="ConvertKit">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://app.convertkit.com/account/edit" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="MailerLite" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['MailerLite']['api_key']) ? $data['MailerLite']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="MailerLite">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://app.mailerlite.com/integrations/api/" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="MarketHero" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("API Key:","modern");?></label>
							<input type="text" value="<?php echo isset($data['MarketHero']['api_key']) ? $data['MarketHero']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
							<span class="modern_error_msg"></span>
							<p><?php esc_html_e("Your API key is generated from the 'Settings' page inside your MarketHero account.","modern");?></p>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="MarketHero">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
					</div>
				</form>
			</div>
			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Sendloop" >
					<div class="hs_right_section">
						<div class="form-group">
						<label><?php esc_html_e("API Key:","modern");?></label>
						<input type="text" value="<?php echo isset($data['Sendloop']['api_key']) ? $data['Sendloop']['api_key'] : ''; ?>" placeholder="Enter API Key" class="api_key form-control">
						<span class="modern_error_msg"></span>
						<p><?php esc_html_e("Your API key is generated from the 'Settings' page inside your Sendloop account.","modern");?></p>
						</div>
						<div class="form-group">
						<label><?php esc_html_e("Subdomain:","modern");?></label>
						<input type="text" value="<?php echo isset($data['Sendloop']['subdomain']) ? $data['Sendloop']['subdomain'] : ''; ?>" placeholder="Enter Subdomain" class="subdomain form-control">
						<span class="modern_error_msg"></span>
						<p><?php esc_html_e("Your Subdomain is generated from the 'Settings' page inside your Sendloop account.","modern");?></p>
						</div>
						<div class="form-group">
						<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Sendloop">
						<div class="modern_loader_img"><div></div><div></div></div>
						<span class="modern_error_msg"></span>
						</div>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Drip" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Account Id:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Drip']['account_id']) ? $data['Drip']['account_id'] : ''; ?>" placeholder="Enter Account Id" class="account_id form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("API Token:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Drip']['api_token']) ? $data['Drip']['api_token'] : ''; ?>" placeholder="Enter API Token" class="api_token form-control">
							<span class="modern_error_msg"></span>
						</div>					
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Drip">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://www.getdrip.com/user/edit" target="_blank"><?php esc_html_e("How do I find this information?","modern");?></a></p>
					</div>
				</form>
			</div>
			
			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Cleverreach" >
					<div class="hs_right_section">
						<div class="form-group">
							<label><?php esc_html_e("Client ID:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Cleverreach']['client_id']) ? $data['Cleverreach']['client_id'] : ''; ?>" placeholder="Client ID" class="client_id form-control">
							<span class="modern_error_msg"></span>
						</div>
						<div class="form-group">
							<label><?php esc_html_e("Login Email:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Cleverreach']['login']) ? $data['Cleverreach']['login'] : ''; ?>" placeholder="Login Email" class="user_login form-control">
							<span class="modern_error_msg"></span>
						</div>	
						<div class="form-group">
							<label><?php esc_html_e("Password:","modern");?></label>
							<input type="text" value="<?php echo isset($data['Cleverreach']['password']) ? $data['Cleverreach']['password'] : ''; ?>" placeholder="Password" class="user_pass form-control">
							<span class="modern_error_msg"></span>
						</div>						
						<div class="form-group">
							<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Cleverreach">
							<div class="modern_loader_img"><div></div><div></div></div>
							<span class="modern_error_msg"></span>
						</div>
						<p><a href="https://eu2.cleverreach.com/admin/account_index.php" target="_blank"><?php esc_html_e("How do I find Client ID?","modern");?></a></p>
					</div>
				</form>
			</div>
			
			<div class="modern_autoresponder_form">
				<form class="d-none" action="" id="Sendiio" >
					<div class="hs_right_section">
						<div class="form-group">
						<label><?php esc_html_e("API Token:","modern");?></label>
						<input type="text" value="<?php echo isset($data['Sendiio']['api_token']) ? $data['Sendiio']['api_token'] : ''; ?>" placeholder="Enter API Token" class="api_token form-control">
						<span class="modern_error_msg"></span>
						<p><a href="https://sendiio.com/account/edit" target="_blank"><?php esc_html_e("Get your API Token.","modern");?></a></p>
						</div>
						<div class="form-group">
						<label><?php esc_html_e("API Secret:","modern");?></label>
						<input type="text" value="<?php echo isset($data['Sendiio']['api_secret']) ? $data['Sendiio']['api_secret'] : ''; ?>" placeholder="Enter API Secret" class="api_secret form-control">
						<span class="modern_error_msg"></span>
						<p><a href="https://sendiio.com/account/edit" target="_blank"><?php esc_html_e("Get your API Secret.","modern");?></a></p>
						</div>
						<div class="form-group">
						<input class="modern_autoResponder_connect form-control" type="submit" data-responder="Sendiio">
						<div class="modern_loader_img"><div></div><div></div></div>
						<span class="modern_error_msg"></span>
						</div>
					</div>
				</form>
			</div>

			<div class="modern_autoresponder_form">
				<div class="modern_append_customHtml d-none" id="CustomHtml">
					<a class="btn btn-primary ml_add_customHtml_form" href="#"><?php esc_html_e("Add Form","modern");?></a>
					<div class="modern_custom_html_appended">
						<?php if(!empty($CustomHtml)){ ?>
						<?php foreach($CustomHtml as $k=>$v){ ?>
						<div class="modern_custom_html" data-form_id="<?php echo esc_attr($k); ?>">
							<a class="modern_remove_customHTML modern_close_custom_html_form" href="#" title="Remove Form"><i class="fas fa-window-close"></i></a>
							<form action="" id="CustomHTML_<?php echo esc_attr($k); ?>" >
								<div class="hs_right_section">
									<div class="form-group">
										<label><?php esc_html_e("Form Name ","modern");?></label>
										<input type="text" value="<?php echo isset($v['form_name']) ? $v['form_name'] : ''; ?>" placeholder="Enter Form Name" class="form_name form-control">
										<span class="modern_error_msg"></span>
									</div>
									<div class="form-group">
										<label><?php esc_html_e("Enter your custom HTML form below and click on submit.","modern");?></label>
										<textarea class="customhtml_code form-control"><?php echo isset($v['customhtml']) ? base64_decode($v['customhtml']) : ''; ?></textarea>
										<span class="modern_error_msg"></span>
									</div>
									<div class="form-group">
										<input class="modern_store_customhtml form-control" type="submit" data-responder="CustomHTML_<?php echo esc_attr($k); ?>">
										<div class="modern_loader_img"><div></div><div></div></div>
										<span class="modern_error_msg"></span>
									</div>
								</div>
							</form>
						</div>
						<?php } ?>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>