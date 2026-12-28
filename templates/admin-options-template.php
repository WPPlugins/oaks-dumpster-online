<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div class="wrap">
	<div id="o4ks_setting_logo_div">
		<?php echo '<img src="'.esc_url($this->o4ks_plugin_url).'images/logo.png'.'">'; ?>
	</div>

	<?php settings_errors(); ?>

	<form id="o4ks_setting_form" method="post" action="options.php">
		<?php
			settings_fields('o4ks_setting_group');
			do_settings_sections('oaks-dumpster-online');
		?>

		<table class="form-table">
			<tbody>
				<tr valign="top">
					<th scope="row">Page Title</th>
					<td><input type="text" name="o4ks_page_title" value="<?php echo esc_attr(get_option('o4ks_page_title')); ?>"></td>
				</tr>
				<tr valign="top">
					<th scope="row">Username</th>
					<td><input type="text" name="o4ks_username" value="<?php echo  esc_attr(get_option('o4ks_username')); ?>"></td>
				</tr>
				<tr valign="top">
					<th scope="row">Password</th>
					<td><input type="password" name="o4ks_password" value="" autocomplete="new-password" placeholder="<?php echo get_option('o4ks_password') ? esc_attr__('Saved - leave blank to keep', 'oaks-dumpster-online') : ''; ?>"></td>
				</tr>
				<tr valign="top">
					<th scope="row">Postalcode/Zipcode Label </th>
					<td><input type="text" name="o4ks_zipcode_label" value="<?php echo esc_attr(get_option('o4ks_zipcode_label')); ?>"></td>
				</tr>
				<tr valign="top">
					<th scope="row">Country</th>
					<td>
						<select name="o4ks_admin_country">
							<option value="United States" <?php selected(esc_attr(get_option('o4ks_admin_country')), 'United States'); ?>>United States</option>
							<option value="Canada" <?php selected(esc_attr(get_option('o4ks_admin_country')), 'Canada'); ?>>Canada</option>
						</select>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Google API Key</th>
					<td>
						<input type="text" name="o4ks_google_api_key" value="<?php echo esc_attr(get_option('o4ks_google_api_key')); ?>">
						<a href="https://developers.google.com/places/web-service/get-api-key" target="_blank">How to get api key?</a>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Server: Google API Key</th>
					<td>
						<input type="text" name="o4ks_google_api_key_two" value="<?php echo esc_attr(get_option('o4ks_google_api_key_two')); ?>">
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Thank You Page</th>
					<td>
						<input type="text" name="o4ks_thank_you_page" value="<?php echo esc_url(get_option('o4ks_thank_you_page')); ?>">
					</td>
				</tr>
                    <tr valign="top">
                         <th scope="row">Bypass Google Validation</th>
                         <td>
                              <select name="o4ks_google_validation_bypass">
                                   <option value="On"  <?php selected(esc_attr(get_option('o4ks_google_validation_bypass')), 'On');  ?>>On</option>
                                   <option value="Off" <?php if(esc_attr(get_option('o4ks_google_validation_bypass'))) { 
                                        selected(esc_attr(get_option('o4ks_google_validation_bypass')), 'Off'); 
                                   } else { 
                                        echo 'selected="selected"'; 
                                   } ?>>Off</option>
                              </select>
                         </td>
                    </tr>
				<tr valign="top">
					<th scope="row">Payment Info</th>
					<td>
						<select name="o4ks_payment_info">
							<option value="Show" <?php selected(esc_attr(get_option('o4ks_payment_info')), 'Show'); ?>>Show</option>
							<option value="Hide" <?php selected(esc_attr(get_option('o4ks_payment_info')) ,'Hide'); ?>>Hide</option>
						</select>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Txn Class</th>
					<td>
						<select name="o4ks_txn_class_mode">
							<option value="Hide" <?php selected(esc_attr(get_option('o4ks_txn_class_mode', 'Hide')), 'Hide'); ?>>Hide</option>
							<option value="Show" <?php selected(esc_attr(get_option('o4ks_txn_class_mode', 'Hide')), 'Show'); ?>>Show</option>
							<option value="Required" <?php selected(esc_attr(get_option('o4ks_txn_class_mode', 'Hide')), 'Required'); ?>>Required</option>
						</select>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Mode</th>
					<td>
						<select name="o4ks_mode">
							<option value="TEST" <?php selected(esc_attr(get_option('o4ks_mode')), 'TEST'); ?>>Test</option>
							<option value="LIVE" <?php selected(esc_attr(get_option('o4ks_mode')), 'LIVE'); ?>>Live</option>
						</select>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">Debug</th>
					<td>
						<select name="o4ks_admin_debug">
							<option value="On" <?php selected(esc_attr(get_option('o4ks_admin_debug')), 'On'); ?>>On</option>
							<option value="Off" <?php selected(esc_attr(get_option('o4ks_admin_debug')), 'Off'); ?>>Off</option>
						</select>
					</td>
				</tr>
				<tr valign="top">
					<th scope="row">IP Address</th>
					<td>
						<input type="text" name="o4ks_ip_address" id="o4ks_ip_address" value="" disabled>
						<input type="button" id="o4ks_check_details_ip" class="button-primary" value="Check Details" disabled/>
					</td>
				</tr>
			</tbody>
		</table>

		<?php submit_button(); ?>
	</form>
</div>
