<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div id="o4ks-fourth-step"  style="display:none;" class="o4ks_panel-block">
    <div class="o4ks_progress">
        <div class="o4ks_progress-label">Step 4 of 5 &middot; <strong>Review</strong></div>
        <div class="o4ks_progress-track" role="progressbar" aria-label="Order progress" aria-valuemin="1" aria-valuemax="5" aria-valuenow="4">
            <div class="o4ks_progress-fill o4ks_progress-fill-4"></div>
        </div>
    </div>
    <div id="o4ks_review_summary_wrapper">
        <div class="o4ks_label-field o4ks_review_summary_label">Order Summary:</div>
        <div class="o4ks_row-column o4ks_bottom-border">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Delivery Address:</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_delivery_address">
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_delivery_address_bts1" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column o4ks_bottom-border o4ks_review-spacing">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Service Date(s):</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_delivery_date">
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_delivery_date_bts2" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column o4ks_bottom-border o4ks_review-spacing">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Pricing:</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_dumpster_size">
                    
                </div>
                <div class="o4ks_field-row" id="o4ks_review_step_pricing">
                    <label><b>Order Details:</b></label> 
                    <table class="o4ks_order-summary o4ks_order-summary-review">
                        <tbody>
                            <tr>
                                <td>Sub Total:</td>
                                <td>$<o4ks_review_price_sheets_sub_total></o4ks_review_price_sheets_sub_total></td>
                            </tr>
                            <tr class="o4ks_order-summary-tax">
                                <td>Taxes:</td>
                                <td>$<o4ks_review_price_sheets_taxes></o4ks_review_price_sheets_taxes></td>
                            </tr>
                            <tr class="o4ks_order-summary-total">
                                <th scope="row">Total:</th>
                                <td>$<o4ks_review_total_amount></o4ks_review_total_amount></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="o4ks_field-row" id="o4ks_review_step_included">      
                    Days Included: <o4ks_review_price_sheets_days></o4ks_review_price_sheets_days>, Extra Days: $<o4ks_review_price_sheets_days_price></o4ks_review_price_sheets_days_price>/day<br>
                    Included: <o4ks_review_price_sheets_units_included></o4ks_review_price_sheets_units_included> <o4ks_review_price_sheets_unit></o4ks_review_price_sheets_unit>, Extra Unit: $<o4ks_review_price_sheets_excess_units></o4ks_review_price_sheets_excess_units> per <o4ks_review_price_sheets_unit></o4ks_review_price_sheets_unit>.
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_pricing_bts3" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column o4ks_bottom-border o4ks_review-spacing">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Billing Details:</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_billing_details">
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_billing_details_bts3" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column o4ks_bottom-border o4ks_review-spacing">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Payment Details:</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_payment_details">
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_payment_details_bts3" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column o4ks_bottom-border o4ks_review-spacing">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Placement:</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_placement">
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_placement_bts3" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
        <div class="o4ks_row-column o4ks_bottom-border o4ks_review-spacing">
            <div class="o4ks_column-16">
                <div class="o4ks_field-row">
                    <label><strong>Credit Card:</strong></label>
                </div>
            </div>
            <div class="o4ks_column-83">
                <div class="o4ks_field-row" id="o4ks_review_step_ccard">
                </div>
                <div class="o4ks_field-row">
                    <input type="button" id="o4ks_review_step_ccard_bts3" class="o4ks_form-button2" value="EDIT"/>
                </div>
            </div>
        </div>
    </div>
    <form  method="post"  action="<?php echo esc_url(get_permalink()); ?>" id="o4ks_review_order_form">
        <input type="hidden" name="o4ks_step" value="4"/>
        <div class="o4ks_row-column">
            <div class="o4ks_column-33">
                <div class="o4ks_field-row">
                    <span id="o4ks_step_four_error" name="o4ks_step_four_error"></span>
                </div>
            </div>
        </div>
        <button type="submit" disabled style="display: none" aria-hidden="true"></button>
        <button name="o4ks_review_order_submit" id="o4ks_review_order_submit" class="o4ks_form-button" value="Order">Order</button>
        <label><img class="o4ks_loader" src="<?php echo esc_url($this->o4ks_plugin_url); ?>images/fading_squares.gif" style=" padding-top: 5px; " /></label>
    </form>
</div>