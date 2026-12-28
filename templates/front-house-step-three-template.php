<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div id="o4ks-third-step"  style="display:none;" class="o4ks_panel-block">
    <div class="o4ks_progress">
        <div class="o4ks_progress-label">Step 3 of 5 &middot; <strong>Payment</strong></div>
        <div class="o4ks_progress-track" role="progressbar" aria-label="Order progress" aria-valuemin="1" aria-valuemax="5" aria-valuenow="3">
            <div class="o4ks_progress-fill o4ks_progress-fill-3"></div>
        </div>
    </div>
    <div class="o4ks_label-field" style="padding-bottom: 25px;"><b>Place your Order:</b></div>
    <div class="o4ks_row-column">
        <div class="o4ks_column-33">
            <div class="o4ks_field-row">
                <label><b>Order Details : </b></label>
                <table class="o4ks_order-summary">
                    <tbody>
                        <tr>
                            <td>Sub Total:</td>
                            <td>$<o4ks_price_sheets_sub_total></o4ks_price_sheets_sub_total></td>
                        </tr>
                        <tr class="o4ks_order-summary-tax">
                            <td>Taxes:</td>
                            <td>$<o4ks_price_sheets_taxes></o4ks_price_sheets_taxes></td>
                        </tr>
                        <tr class="o4ks_order-summary-total">
                            <th scope="row">Total:</th>
                            <td>$<o4ks_total_amount></o4ks_total_amount></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="o4ks_column-33">
            <div class="o4ks_field-row">
                <label><b>Included : </b></label>
                <p>
                    <b>Days Included: <o4ks_price_sheets_days></o4ks_price_sheets_days> </b>, <b>Extra Days: $<o4ks_price_sheets_days_price></o4ks_price_sheets_days_price>/day</b><br>
                    <b>Included: <o4ks_price_sheets_units_included></o4ks_price_sheets_units_included> <o4ks_price_sheets_unit></o4ks_price_sheets_unit></b>, <b>Extra Unit: $<o4ks_price_sheets_excess_units></o4ks_price_sheets_excess_units> per <o4ks_price_sheets_unit></o4ks_price_sheets_unit>.</b>
                </p>
            </div>
        </div>
    </div>
    <div class="o4ks_row-column">
        <div class="o4ks_column-50">
            <div class="o4ks_field-row">
                <label><input id="o4ks_billing_details_sameadd" name="o4ks_billing_details_sameadd" type="checkbox" value="o4ks_billing_details_sameadd" /> Check if Billing Details are same as Job Address</label>
                <div><span id="o4ks_step_three_billing_details_error" name="o4ks_step_three_billing_details_error"></span></div>
            </div>
        </div>
    </div>
    <div class="o4ks_label-field">Billing Details:</div>
    <form  method="post"  action="<?php echo esc_url(get_permalink()); ?>" id="o4ks_place_order_form">
        <input type="hidden" class="o4ks_form-input " name="o4ks_step" value="3"/>
        <div class="o4ks_form-block" style="margin-bottom: 5px;">
            <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_user_name">Name:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_user_name" autocomplete="name" class="o4ks_form-input " name="o4ks_user_name" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_address">Billing Address:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_billing_address" autocomplete="address-line1" class="o4ks_form-input " name="o4ks_billing_address" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_address_2">Billing Address 2:</label>
                        <input type="text" id="o4ks_billing_address_2" autocomplete="address-line2" class="o4ks_form-input " name="o4ks_billing_address_2" value=""/>
                    </div>
                </div>
            </div>
            <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_city">Billing City:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_billing_city" autocomplete="address-level2" class="o4ks_form-input " name="o4ks_billing_city" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_state">Billing State:<span class="o4ks_required">*</span></label>
                        <select name="o4ks_billing_state"  id="o4ks_billing_state" autocomplete="address-level1" class="o4ks_form-input "></select>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_zipcode">Billing <?php echo(esc_attr(get_option('o4ks_zipcode_label')) == "") ? 'Zipcode' : esc_attr(get_option('o4ks_zipcode_label')); ?>:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_billing_zipcode" autocomplete="postal-code" class="o4ks_form-input " name="o4ks_billing_zipcode" value=""/>
                    </div>
                </div>
            </div>
            <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_phone">Billing Phone:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_billing_phone" autocomplete="tel" inputmode="tel" class="o4ks_form-input " name="o4ks_billing_phone" value="" placeholder="603 555 1212" />
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_billing_email">Billing Email:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_billing_email" autocomplete="email" inputmode="email" class="o4ks_form-input " name="o4ks_billing_email" value=""/>
                    </div>
                </div>
            </div>
        </div>
        <div class="o4ks_form-block">
            <?php if(esc_attr(get_option('o4ks_payment_info')) === "Show") { ?>
            <div class="o4ks_row-column">
                <div class="o4ks_column-50">
                    <div class="o4ks_field-row">
                        <label><input id="o4ks_sameadd" name="o4ks_sameadd" type="checkbox" value="o4ks_sameadd" /> Check if Payment Details are same as Billing Details</label>
                    </div>
                </div>
            </div>
            <div class="o4ks_label-field" style="margin-top: 8px;">Payment Details:</div>
            <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_payment_first_name">First Name:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_payment_first_name" autocomplete="cc-given-name" class="o4ks_form-input " name="o4ks_payment_first_name" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_payment_last_name">Last Name:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_payment_last_name" autocomplete="cc-family-name" class="o4ks_form-input " name="o4ks_payment_last_name" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_payment_address">Payment Address:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_payment_address" autocomplete="section-payment address-line1" class="o4ks_form-input " name="o4ks_payment_address" value=""/>
                    </div>
                </div>
            </div>
            <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_payment_address_2">Payment Address 2:</label>
                        <input type="text" id="o4ks_payment_address_2" autocomplete="section-payment address-line2" class="o4ks_form-input " name="o4ks_payment_address_2" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_payment_city">Payment City:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_payment_city" autocomplete="section-payment address-level2" class="o4ks_form-input " name="o4ks_payment_city" value=""/>
                    </div>
                </div>
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row">
                        <label for="o4ks_payment_state">Payment State:<span class="o4ks_required">*</span></label>
                        <select name="o4ks_payment_state"  id="o4ks_payment_state" autocomplete="section-payment address-level1" class="o4ks_form-input "></select>
                    </div>
                </div>
            </div>
            <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                    <div class="o4ks_field-row"> 
                        <label for="o4ks_payment_zipcode">Payment <?php echo(esc_attr(get_option('o4ks_zipcode_label')) == "") ? 'Zipcode' : esc_attr(get_option('o4ks_zipcode_label')); ?>:<span class="o4ks_required">*</span></label>
                        <input type="text" id="o4ks_payment_zipcode" autocomplete="section-payment postal-code" class="o4ks_form-input " name="o4ks_payment_zipcode" value="" />
                    </div>
                </div>
            </div>
            <?php } ?>
            <div class="o4ks_row-column">
                <div class="o4ks_column-50">
                    <div class="o4ks_field-row">
                        <label for="o4ks_order_note">Where should we put the dumpster?</label>
                        <textarea  id="o4ks_order_note" class="o4ks_form-input " name="o4ks_order_note" ></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="o4ks_form-block" style="margin-bottom: 6px;">
            <?php if(esc_attr(get_option('o4ks_payment_info')) === "Show") { ?>
            <div class="o4ks_label-field">Payment Method:</div>

            <div class="column-11">
                <div class="o4ks_field-row">
                    <strong><label>Amount to be charged: <strong>$<o4ks_total_amount></o4ks_total_amount></strong></label> </strong>
                </div>
                </div>

                <div class="o4ks_row-column">
                <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <label for="o4ks_card_number">Card Number:<span class="o4ks_required">*</span></label>
                    <input type="text" id="o4ks_card_number" autocomplete="cc-number" inputmode="numeric" class="o4ks_form-input " name="o4ks_card_number" maxlength="16" />
                </div>
                </div>

                <div class="o4ks_column-22">
                <div class="o4ks_field-row">
                    <label for="o4ks_card_expiry_month">Expiry Month:<span class="o4ks_required">*</span></label>
                    <select name="o4ks_card_expiry_month"  id="o4ks_card_expiry_month" autocomplete="cc-exp-month" class="o4ks_form-input ">
                        <option value="">--Select Month--</option>
                        <?php
                        for ($o4ks_month = 1; $o4ks_month <= 12; $o4ks_month++) {
                            echo '<option value="'.esc_attr(sprintf("%02d",$o4ks_month)).'">'.esc_html(sprintf("%02d",$o4ks_month)).'</option>';
                        } ?>
                    </select>
                </div>
                </div>

                <div class="o4ks_column-22">
                <div class="o4ks_field-row">
                    <label for="o4ks_card_expiry_year">Expiry Year:<span class="o4ks_required">*</span></label>
                    <select name="o4ks_card_expiry_year"  id="o4ks_card_expiry_year" autocomplete="cc-exp-year" class="o4ks_form-input ">
                        <option value="">--Select Year--</option>
                        <?php
                        $o4ks_year_now = (int) wp_date('y');
                        for ($o4ks_year = $o4ks_year_now; $o4ks_year <= $o4ks_year_now + 20; $o4ks_year++) {
                            echo '<option value="'.esc_attr($o4ks_year).'">'.esc_html($o4ks_year).'</option>';
                        } ?>
                    </select>
                </div>
                </div>
                <div class="o4ks_column-22">
                    <div class="o4ks_field-row">
                        <label for="o4ks_card_cvv">CVV:<span class="o4ks_required">*</span> <a o4ks_data-pop="1" style="font-size: 12px">What is my CVV code?</a></label>
                        <input type="text" id="o4ks_card_cvv" autocomplete="cc-csc" inputmode="numeric" class="o4ks_form-input " name="o4ks_card_cvv" />
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="o4ks_row-column">
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <span id="o4ks_step_three_error" name="o4ks_step_three_error"></span>
                </div>
            </div>
        </div>
        <div id="o4ks_terms_cond_wrapper" style="display: none; margin-bottom: 30px;">
            <div class="o4ks_verify_error" style="margin-bottom: 10px;">
               * Please read and acknowledge our terms and conditions. 
            </div>
            <div>
                <input type="checkbox" id="o4ks_terms_cond_check_box" />
                <label><a id="o4ks_terms_cond_check_box_link" target="_blank">Click to view terms and conditions.</a></label>
            </div>
        </div>
        <button type="submit" disabled style="display: none" aria-hidden="true"></button>
        <button name="o4ks_place_order_back" id="o4ks_place_order_back"    class="o4ks_form-button o4ks_back-btn" value="Back">Back</button>
        <button name="o4ks_place_order_submit" id="o4ks_place_order_submit" class="o4ks_form-button o4ks_form-disabled" value="Next" disabled>Next</button>
        <label><img class="o4ks_loader" src="<?php echo esc_url($this->o4ks_plugin_url); ?>images/fading_squares.gif" style=" padding-top: 5px;" /></label>
    </form>
</div>
<div o4ks_data-popup="1">
    <div>
        <div>
            <button type="button" o4ks_data-pop class="o4ks_popup-close" aria-label="Close">&times;</button>
        </div>
        <div>
            <img src="<?php echo esc_url($this->o4ks_plugin_url); ?>images/cvv.png" alt="Where to find the security code on your card">
        </div>
    </div>
</div>
