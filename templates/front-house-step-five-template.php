<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div id="o4ks-fifth-step"  style="display:none;" class="o4ks_panel-block">
    <div class="o4ks_progress">
        <div class="o4ks_progress-label">Step 5 of 5 &middot; <strong>Confirmation</strong></div>
        <div class="o4ks_progress-track" role="progressbar" aria-label="Order progress" aria-valuemin="1" aria-valuemax="5" aria-valuenow="5">
            <div class="o4ks_progress-fill o4ks_progress-fill-5"></div>
        </div>
    </div>
    <div class="o4ks_confirmation">
        <h1 id="o4ks_success_thank_you" class="o4ks_confirmation-title"></h1>
        <p id="o4ks_response_order_id" class="o4ks_confirmation-order"></p>
        <p id="o4ks_response_order_date" class="o4ks_confirmation-detail"></p>
        <p id="o4ks_response_order_address" class="o4ks_confirmation-detail"></p>
        <p id="o4ks_response_message" class="o4ks_confirmation-message"></p>
        <p id="o4ks_error_message" class="o4ks_confirmation-error"></p>
        <p id="o4ks_test_url" class="o4ks_confirmation-test"></p>
        <button type="button" id="o4ks_order_retry" class="o4ks_form-button" style="display:none;">Back to payment</button>
    </div>
</div> 