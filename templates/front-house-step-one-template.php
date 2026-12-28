<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<h1 class="entry-title"><?php echo  esc_attr(get_option('o4ks_page_title')); ?></h1>
<div id="o4ks-first-step" class="o4ks_panel-block">
    <div class="o4ks_progress">
        <div class="o4ks_progress-label">Step 1 of 5 &middot; <strong>Address</strong></div>
        <div class="o4ks_progress-track" role="progressbar" aria-label="Order progress" aria-valuemin="1" aria-valuemax="5" aria-valuenow="1">
            <div class="o4ks_progress-fill o4ks_progress-fill-1"></div>
        </div>
    </div>
    <input type="hidden" id="o4ks_google_status_bypass" value="<?php if(esc_attr(get_option('o4ks_google_validation_bypass'))) {
        echo esc_attr(get_option('o4ks_google_validation_bypass')); 
    } else {
        echo "Off"; 
    } ?>"/>

	<div class="o4ks_label-field">Enter address to begin:</div>
	<form  method="post"  action="<?php echo esc_url(get_permalink()); ?>" id="o4ks_address_form">
	    <input type="hidden" class="o4ks_form-input" name="o4ks_step" value="1"/>
		<div class="o4ks_row-column">
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <label for="o4ks_job_address">Job Address:<span class="o4ks_required">*</span></label>
                    <div>
                        <input type="text" id="o4ks_job_address" class="o4ks_form-input " name="o4ks_job_address" value="" placeholder="Search Address" />
                    </div>
                    <div style="padding-top: 5px; font-size: 90%;">
                        <strong>
                            <em>GOOGLE STATUS: <span name="o4ks_google_status" class="o4ks_verify_error">NOT VERIFIED</span></em>
                        </strong>
                    </div>
                    <div id="o4ks_google_search_error_shield" class="o4ks_dialog_box_shield"></div>
                    <div id="o4ks_google_search_error_dialog" class="o4ks_dialog_box_div"></div>
                </div>
            </div>
            <div class="o4ks_column-22">
                <div class="o4ks_field-row">
                    <label for="o4ks_job_city">Job City:<span class="o4ks_required">*</span></label>
                    <input type="text" id="o4ks_job_city" class="o4ks_form-input " name="o4ks_job_city" value=""/>
                </div>
            </div>
            <div class="o4ks_column-22">
                <div class="o4ks_field-row">
                    <label for="o4ks_job_state">Job State:<span class="o4ks_required">*</span></label>
                    <select name="o4ks_job_state"  id="o4ks_job_state" class="o4ks_form-input "></select>
                </div>
            </div>
	        <div class="o4ks_column-22">
	            <div class="o4ks_field-row">
	                <label for="o4ks_user_zipcode"><?php echo(esc_attr(get_option('o4ks_zipcode_label')) == "") ? 'Zipcode' : esc_attr(get_option('o4ks_zipcode_label')); ?>:<span class="o4ks_required">*</span></label>
	                <input type="text" id="o4ks_user_zipcode" class="o4ks_form-input" name="o4ks_user_zipcode" value=""/>
	            </div>  
	        </div>
	 	</div>
		<?php $o4ks_txn_mode = esc_attr(get_option('o4ks_txn_class_mode')); if ($o4ks_txn_mode == 'Show' || $o4ks_txn_mode == 'Required') { ?>
		<div class="o4ks_row-column" id="o4ks_txn_class_row">
		    <div class="o4ks_column-22">
		        <div class="o4ks_field-row">
		            <label for="o4ks_txn_class">Txn Class:<?php if ($o4ks_txn_mode == 'Required') { ?><span class="o4ks_required">*</span><?php } ?></label>
		            <select name="o4ks_txn_class" id="o4ks_txn_class" class="o4ks_form-input"><option value="">--Txn Class--</option></select>
		        </div>
		    </div>
		</div>
		<?php } ?>
		<div class="o4ks_row-column">
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <span id="o4ks_step_one_error" name="o4ks_step_one_error"></span>
                </div>
            </div>
        </div>
        <button type="submit" disabled style="display: none" aria-hidden="true"></button>
        <button name="o4ks_address_submit" id="o4ks_address_submit" class="o4ks_form-button" value="Next">Next</button>
        <label><img class="o4ks_loader" src="<?php echo esc_url($this->o4ks_plugin_url); ?>images/fading_squares.gif" style="z-index: 9999; padding-top: 25px; " /></label>
	</form>
</div>
