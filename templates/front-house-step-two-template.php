<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div  id="o4ks-second-step" style="display:none;" class="o4ks_panel-block">
    <div class="o4ks_progress">
        <div class="o4ks_progress-label">Step 2 of 5 &middot; <strong>Job details</strong></div>
        <div class="o4ks_progress-track" role="progressbar" aria-label="Order progress" aria-valuemin="1" aria-valuemax="5" aria-valuenow="2">
            <div class="o4ks_progress-fill o4ks_progress-fill-2"></div>
        </div>
    </div>
    <div class="o4ks_label-field">Tell us about your Job:</div>
    <form  method="post"  action="<?php echo esc_url(get_permalink()); ?>" id="o4ks_about_job_form">
        <input type="hidden" name="o4ks_step" value="2"/>
        <div class="o4ks_row-column">
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <label for="o4ks_date_requested">Date Requested:<span class="o4ks_required">*</span></label>
                    <input type="text" id="o4ks_date_requested" class="o4ks_form-input " name="o4ks_date_requested" value=""/>
                </div>
                <div class="o4ks_field-row" id="o4ks_pick_up_date_place_hold" style="display: none">
                    
                </div>
            </div>
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <label for="o4ks_service_type">Service Type:<span class="o4ks_required">*</span> </label>
                    <select name="o4ks_service_type"  id="o4ks_service_type" class="o4ks_form-input ">
                    </select>
                </div>
            </div>
            <div class="o4ks_column-33">
                <div class="o4ks_field-row" id="o4ks_material_field" style="display:none;">
                    <label for="o4ks_material_id">Material:<span class="o4ks_required">*</span></label>
                    <select name="o4ks_material_id" id="o4ks_material_id" class="o4ks_form-input">
                        <option value="">--Material--</option>
                    </select>
                </div>
                <div class="o4ks_field-row">
                    <label for="o4ks_container_size">Size:<span class="o4ks_required">*</span> </label>
                    <select name="o4ks_container_size"  id="o4ks_container_size" class="o4ks_form-input o4ks_container_size"></select>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column">
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <span id="o4ks_driving_distance" name="o4ks_driving_distance"></span>
                    <span id="o4ks_container_availability" name="o4ks_container_availability"></span>
                    <span id="o4ks_street_address" name="o4ks_street_address"></span>
                    <span id="o4ks_step_two_error" name="o4ks_step_two_error"></span>
                    <label  style="margin-top: 14px;"><b> Click "Next" for Pricing. </b></label>
                </div>
            </div>
        </div>
        <button type="submit" disabled style="display: none" aria-hidden="true"></button>
        <button name="o4ks_about_job_back" id="o4ks_about_job_back" class="o4ks_form-button o4ks_back-btn" value="Back">Back</button>
        <button name="o4ks_about_job_submit" id="o4ks_about_job_submit" class="o4ks_form-button" value="Next">Next</button>
        <label><img class="o4ks_loader" src="<?php echo esc_url($this->o4ks_plugin_url); ?>images/fading_squares.gif" style=" padding-top: 5px; " /></label>
        <div class="o4ks_row-column">
           <div class="column-11">
                <div class="o4ks_availability_table" id="o4ks_availability_table" style="padding-top: 50px; overflow-x: auto;">
                </div>
           </div>
        </div>
        <?php if (esc_attr(get_option('o4ks_admin_debug')) == 'On' && current_user_can('manage_options')) { ?> 
            <div class="o4ks_row-column">
                <div class="column-11">
                    <h3>Pricing Query JSON Response</h3>
                    <pre>
                        <div class="o4ks_pricingquery_response_show" id="o4ks_pricingquery_response_show"></div>
                    </pre>
                </div>
            </div>
        <?php } ?>
    </form>
</div>
      