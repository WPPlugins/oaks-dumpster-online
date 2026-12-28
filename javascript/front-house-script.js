jQuery(document).ready(function($){
    var o4ks_first_step =$('#o4ks-first-step');
    var o4ks_second_step=$('#o4ks-second-step');
    var o4ks_third_step =$('#o4ks-third-step');
    var o4ks_fourth_step=$('#o4ks-fourth-step');
    var o4ks_fifth_step =$('#o4ks-fifth-step');
    var o4ks_job_address_vldtr;
    var o4ks_availability_request_seq = 0;
    var o4ks_material_sizes = null;
    var o4ks_quote_token = '';

    // Material-Based Pricing: shared Step 2 initialization.

    // Show availability only for the selected material's container sizes.
    function o4ks_sync_availability_table() {
        var $o4ks_container = $('#o4ks_availability_table');
        var $o4ks_table = $o4ks_container.find('#o4ks_availability_table_str');
        var o4ks_enabled = !$('#o4ks_material_id').prop('disabled');
        var o4ks_selected = $('#o4ks_material_id').val();

        var $o4ks_message = $('#o4ks_material_availability_message');

        if (!$o4ks_message.length) {
            $o4ks_message = $('<p>', {
                id: 'o4ks_material_availability_message'
            }).insertAfter($o4ks_container);
        }

        if (!o4ks_enabled) {
            $o4ks_container.show();
            $o4ks_table.find('tr').children().show();
            $o4ks_message.hide();
            return;
        }

        var o4ks_sizes = Object.create(null);

        if (o4ks_selected && Array.isArray(o4ks_material_sizes)) {
            $.each(o4ks_material_sizes, function(o4ks_i, o4ks_size) {
                var o4ks_key = $.trim(String(o4ks_size || '')).toLowerCase();
                if (o4ks_key) {
                    o4ks_sizes[o4ks_key] = true;
                }
            });
        }

        var o4ks_has_sizes = Object.keys(o4ks_sizes).length > 0;

        $o4ks_container.toggle(!!o4ks_selected && o4ks_has_sizes);

        if (!o4ks_selected) {
            $o4ks_message.text('Select a material to view container availability.').show();
            return;
        }

        // Eligible sizes not loaded yet (request pending or failed).
        if (o4ks_material_sizes === null) {
            $o4ks_message.hide();
            return;
        }

        if (!o4ks_has_sizes) {
            $o4ks_message.text('No eligible containers are currently available for this selection.').show();
            return;
        }

        $o4ks_message.hide();

        $o4ks_table.find('thead th').each(function(o4ks_index) {
            var o4ks_header = $.trim($(this).text()).toLowerCase();
            var o4ks_visible = o4ks_index === 0 || !!o4ks_sizes[o4ks_header];

            $o4ks_table.find('tr').each(function() {
                $(this).children().eq(o4ks_index).toggle(o4ks_visible);
            });
        });
    }

    function o4ks_render_materials(o4ks_data) {
        o4ks_availability_request_seq++;
        o4ks_availability_field_seq = {}; // drop answers to requests made before this reload
        o4ks_material_sizes = null;
        var o4ks_enabled = Number(o4ks_data.o4ks_material_pricing_enabled) === 1;
        var o4ks_material_list = Array.isArray(o4ks_data.o4ks_materials) ? o4ks_data.o4ks_materials : [];
        var $o4ks_material = $('#o4ks_material_id');
        var $o4ks_size = $('#o4ks_container_size');

        $o4ks_material.empty().append(
            $('<option>', { value: '', text: '--Material--' })
        );

        if (o4ks_enabled) {
            $.each(o4ks_material_list, function(o4ks_index, o4ks_item) {
                if (!o4ks_item) return;

                var o4ks_id = String(o4ks_item.ID || '');
                var o4ks_name = String(o4ks_item.Material || '');

                if (!/^[1-9][0-9]*$/.test(o4ks_id) || !o4ks_name.trim()) return;

                $o4ks_material.append(
                    $('<option>', { value: o4ks_id, text: o4ks_name })
                );
            });
        }

        $('#o4ks_material_field').toggle(o4ks_enabled);
        $o4ks_material.val('').prop('disabled', !o4ks_enabled).prop('required', o4ks_enabled);

        if (o4ks_enabled) {
            // Wait for material-specific container filtering.
            $o4ks_size.html('<option value="">--Select Material First--</option>');
            $o4ks_size.prop('disabled', true);
        } else {
            $o4ks_size.prop('disabled', false);
        }

        o4ks_sync_availability_table();
    }


    // Container size to put back after the sizes are reloaded (Review EDIT, Back).
    var o4ks_pending_container_size = '';

    $('form').each(function() { this.reset() });

    $("#o4ks_address_submit").click(function(o4ks_E) {
        o4ks_address_submit_ajax_call(o4ks_E, 2, 1);
    });

    function o4ks_address_submit_ajax_call(o4ks_E, o4ks_show_this, o4ks_current_step) {
        $('.o4ks-error-msg').remove();
        if($('span[name="o4ks_google_status"]').attr('class') == "o4ks_verify_error") {
            $('#o4ks_step_one_error').after('<p class="o4ks-error-msg">Please provide a google validated address.</p>');
            return false;
        }

        if(o4ks_E) {
            o4ks_E.preventDefault(); 
        }  

        var formData = {
            'action': 'o4ks_get_job',
            'o4ks_job_address': $('input[name=o4ks_job_address]').val(),
            'o4ks_job_city': $('input[name=o4ks_job_city]').val(),
            'o4ks_job_state': $('select[name=o4ks_job_state]').val(),
            'o4ks_user_zipcode': $('input[name=o4ks_user_zipcode]').val(),
            'o4ks_txn_class': $('select[name=o4ks_txn_class]').val(),
            'o4ks_nonce': o4ks_config.ajax_nonce, 
            'o4ks_step': o4ks_current_step
        };

        $(".o4ks_loader").show();
        
        $.ajax({
            url : o4ks_config.ajax_url,
            type : 'post',
            data : formData,
            success : function( data ) {
                $(".o4ks_loader").hide();
                var response= JSON.parse(data);
                if(response.status=='validation_error'){
                    $.each(response.message, function (field, field_message) {
                        $('#'+field).after('<p class="o4ks-error-msg">'+field_message+'</p>');
                    });
                } else if(response.status=='success'){
                    var o4ks_service_types_pre_value = $('#o4ks_service_type').val();
                    $('#o4ks_service_type').html(response.data.o4ks_service_types);
                    if(o4ks_service_types_pre_value) { $('#o4ks_service_type').val(o4ks_service_types_pre_value); }

                    var o4ks_container_size_pre_value = $('#o4ks_container_size').val();
                    var o4ks_material_pre_value = $('#o4ks_material_id').val();
                    $('#o4ks_container_size').html(response.data.o4ks_container_sizes);
                    if(o4ks_container_size_pre_value) { $('#o4ks_container_size').val(o4ks_container_size_pre_value); }

                    o4ks_render_materials(response.data);

                    var o4ks_date_requested_pre_value = $('#o4ks_date_requested').val();
                    $('#o4ks_date_requested').val(response.data.o4ks_date_requested);
                    if(o4ks_date_requested_pre_value) { $('#o4ks_date_requested').val(o4ks_date_requested_pre_value); };

                    $('#o4ks_date_diff').val(response.data.o4ks_date_diff);
                    $('#o4ks_availability_table').html(response.data.o4ks_availability_table_show_view);
                    if (response.data.o4ks_pricingquery_response) {
                        $('#o4ks_pricingquery_response_show').text(JSON.stringify(response.data.o4ks_pricingquery_response, null, 2));
                    }
                    o4ks_sync_availability_table();
                    $("#o4ks_date_requested").datepicker({ dateFormat: 'M dd,yy', minDate: response.data.o4ks_date_diff, maxDate : response.data.o4ks_date_last});

                    var o4ks_display_pick_date = function(o4ks_argDisplay) {
                        $("#o4ks_pick_up_date_place_hold").css('display', o4ks_argDisplay);
                    };

                    if((response.data.o4ks_use_pick_up_date * 1) == 1) {
                        if($("#o4ks_pick_up_date").length > 0) {
                            //Do nothing if exist already!!
                        } else {
                            $("#o4ks_pick_up_date_place_hold").html('<label>Pick Up Date:<span style="color: red">*</span></label><input type="text" id="o4ks_pick_up_date" class="o4ks_form-input " name="o4ks_pick_up_date" value=""/>');

                            $("#o4ks_pick_up_date" ).change(function(o4ks_E) {
                                $('.o4ks-error-msg').remove();
                                o4ks_E.preventDefault();
                                o4ks_availability_search_ajax_call('o4ks_pick_up_date');

                                if($("#o4ks_date_requested" ).length > 0) { //validate both
                                    o4ks_availability_search_ajax_call('o4ks_date_requested');
                                }    
                            });
                        }

                        o4ks_display_pick_date('block');
                        var o4ks_pick_up_date_pre_value = $('#o4ks_pick_up_date').val();
                        $('#o4ks_pick_up_date').val(response.data.o4ks_date_requested);
                        if(o4ks_pick_up_date_pre_value) { $('#o4ks_pick_up_date').val(o4ks_pick_up_date_pre_value); };
                        $("#o4ks_pick_up_date").datepicker({ dateFormat: 'M dd,yy', minDate: response.data.o4ks_date_diff, maxDate : response.data.o4ks_date_last});
                    } else {
                        $("#o4ks_pick_up_date_place_hold").empty();
                        o4ks_display_pick_date('none');
                    }

                    // Material-Based Pricing: put the material back (Back, Review EDIT) and
                    // reload its sizes; the size picked before is restored when they arrive.
                    if (!$('#o4ks_material_id').prop('disabled') && o4ks_material_pre_value &&
                        $('#o4ks_material_id option').filter(function() { return this.value === o4ks_material_pre_value; }).length) {
                        $('#o4ks_material_id').val(o4ks_material_pre_value);
                        o4ks_pending_container_size = o4ks_container_size_pre_value || '';
                        $('#o4ks_date_requested').trigger('change');
                    }

                    o4ks_show_steps(o4ks_show_this);
                    o4ks_set_terms_behaviors(response.data.o4ks_termsURL, response.data.o4ks_apiUseTerms);
                } else{
                    $('#o4ks_step_one_error').after('<p class="o4ks-error-msg">'+response.message+'</p>');
                }
            }, error: function (error) {
                $('#o4ks_step_one_error').after('<p class="o4ks-error-msg">Oops. Something went wrong. Please try again later.</p>');
            }
        });
    }

    function o4ks_show_steps(o4ks_show_this) {
        if((o4ks_show_this * 1) == 1) {
            o4ks_first_step.show();
        } else {
            o4ks_first_step.hide();
        }
        if((o4ks_show_this * 1) == 2) {
            o4ks_second_step.show();
        } else {
            o4ks_second_step.hide();
        }
        if((o4ks_show_this * 1) == 3) {
            o4ks_third_step.show();    
        } else {
            o4ks_third_step.hide();  
        }
         if((o4ks_show_this * 1) == 4) {
            o4ks_fourth_step.show();
        } else {
            o4ks_fourth_step.hide(); 
        }
        if((o4ks_show_this * 1) == 5) {
            o4ks_fifth_step.show();
        } else {
            o4ks_fifth_step.hide(); 
        }
    }

    function o4ks_set_terms_behaviors(o4ks_terms_url, o4ks_api_use_terms) {
        if((o4ks_api_use_terms * 1) == 0 || o4ks_terms_url == "") { 
            $('#o4ks_place_order_submit').attr("class",    "o4ks_form-button");
            $('#o4ks_place_order_submit').attr("disabled", false);
            return; 
        }

        $('#o4ks_terms_cond_check_box_link').attr("href", o4ks_terms_url);

        //we are going to use the check box to 
        //enable or disable the place order button
        $('#o4ks_terms_cond_check_box').change(function(e){
            if($('#o4ks_terms_cond_check_box').is(':checked')) {
                $('#o4ks_place_order_submit').attr("class",    "o4ks_form-button");
                $('#o4ks_place_order_submit').attr("disabled", false);
                return;
            }

            $('#o4ks_place_order_submit').attr("class",    "o4ks_form-button o4ks_form-disabled");
            $('#o4ks_place_order_submit').attr("disabled", true);
        });

        $('#o4ks_terms_cond_wrapper').css("display", "block");
    }

    $("#o4ks_about_job_submit" ).click(function(o4ks_E) {
        o4ks_about_job_ajax_call(o4ks_E, 3, 2);
    });

    function o4ks_about_job_ajax_call(o4ks_E, o4ks_show_this, o4ks_current_step) {
        $('.o4ks-error-msg').remove();

        if($('span[name="o4ks_google_status"]').attr('class') == "o4ks_verify_error") {
            $('#o4ks_step_two_error').after('<p class="o4ks-error-msg">Please provide a google validated address.</p>');
            return false;
        }

        if(o4ks_E) {
            o4ks_E.preventDefault();
        }

        var formData = {
            'action': 'o4ks_about_job',
            'o4ks_service_type': $('select[name=o4ks_service_type]').val(),
            'o4ks_container_size': $('select[name=o4ks_container_size]').val(),
            'o4ks_material_id': $('#o4ks_material_id').val(),
            'o4ks_date_requested': $('input[name=o4ks_date_requested]').val(),
            'o4ks_nonce': o4ks_config.ajax_nonce,
            'o4ks_step': o4ks_current_step
        };

        if($("#o4ks_pick_up_date").length > 0) {
            formData['o4ks_pick_up_date'] = $('input[name=o4ks_pick_up_date]').val();
        }

        $(".o4ks_loader").show();
        $('#o4ks_about_job_submit').prop('disabled', true);

        $.ajax({
            url : o4ks_config.ajax_url,
            type : 'post',
            data : formData,
            complete : function() {
                $('#o4ks_about_job_submit').prop('disabled', false);
            },
            success : function( data ) {
                $(".o4ks_loader").hide();
                var response= JSON.parse(data);
                if(response.status=='validation_error'){
                    $.each(response.message, function (field, field_message) {
                        $('#'+field).after('<p class="o4ks-error-msg">'+field_message+'</p>');
                    });
                } else if(response.status=='success'){
                    var o4ks_prev_billing_state = $('#o4ks_billing_state').val();
                    var o4ks_prev_payment_state = $('#o4ks_payment_state').val();
                    $('#o4ks_billing_state').html(response.data.o4ks_billing_state_list);
                    $('#o4ks_payment_state').html(response.data.o4ks_payment_state_list);
                    // Keep the customer's state selections when the lists are rebuilt.
                    if (o4ks_prev_billing_state) { $('#o4ks_billing_state').val(o4ks_prev_billing_state); }
                    if (o4ks_prev_payment_state) { $('#o4ks_payment_state').val(o4ks_prev_payment_state); }
                    $("o4ks_total_amount").text(response.data.o4ks_total_amount);
                    $("o4ks_price_sheets_sub_total").text(response.data.o4ks_price_sheets_sub_total);
                    $("o4ks_price_sheets_taxes").text(response.data.o4ks_price_sheets_taxes);
                    $("o4ks_price_sheets_days").text(response.data.o4ks_price_sheets_days);
                    $("o4ks_price_sheets_days_price").text(response.data.o4ks_price_sheets_days_price);
                    $("o4ks_price_sheets_units_included").text(response.data.o4ks_price_sheets_units_included);
                    $("o4ks_price_sheets_unit").text(response.data.o4ks_price_sheets_unit);
                    $("o4ks_price_sheets_excess_units").text(response.data.o4ks_price_sheets_excess_units);
                    o4ks_quote_token = String(response.data.o4ks_quote_token || '');

                    //already checked?
                    o4ks_billing_details_sameadd(o4ks_E, 0, function() {
                        o4ks_sameadd(o4ks_E, 0);  
                    });
                    o4ks_show_steps(o4ks_show_this);
                } else {
                    $('#o4ks_step_two_error').after('<p class="o4ks-error-msg">'+response.message+'</p>');
                }
            }, error: function (error) {
               $('#o4ks_step_two_error').after('<p class="o4ks-error-msg">Oops. Something went wrong. Please try again later.</p>');
            }
        });
    }

    $( "#o4ks_place_order_submit" ).click(function(o4ks_E) {
        o4ks_place_order_ajax_call(o4ks_E, 4, 3, 1);
    });

    // Text-only line for the Review step (customer input is never parsed as HTML).
    function o4ks_review_lines($o4ks_target, o4ks_lines) {
        $o4ks_target.empty();
        $.each(o4ks_lines, function(o4ks_i, o4ks_line) {
            if (o4ks_i > 0) { $o4ks_target.append('<br/>'); }
            $o4ks_target.append(document.createTextNode(String(o4ks_line == null ? '' : o4ks_line)));
        });
    }

    // Thank You page address, with every value URL-encoded.
    function o4ks_thank_you_url(o4ks_page, o4ks_params) {
        var o4ks_query = $.map(o4ks_params, function(o4ks_value, o4ks_key) {
            return encodeURIComponent(o4ks_key) + '=' + encodeURIComponent(String(o4ks_value == null ? '' : o4ks_value));
        }).join('&');
        return o4ks_page + (o4ks_page.indexOf('?') === -1 ? '?' : '&') + o4ks_query;
    }

    // o4ks_review_phase 1: step 3 Next, shows the Review step (nothing is charged).
    // o4ks_review_phase 0: Order on the Review step, places the order.
    function o4ks_place_order_ajax_call(o4ks_E, o4ks_show_this, o4ks_current_step, o4ks_review_phase) {
        var o4ks_step_error = (o4ks_current_step * 1) == 3 ? '#o4ks_step_three_error' : '#o4ks_step_four_error';
        var o4ks_is_order   = (o4ks_review_phase * 1) == 0;
        var $o4ks_button    = o4ks_is_order ? $('#o4ks_review_order_submit') : $('#o4ks_place_order_submit');

        $('.o4ks-error-msg').remove();

        if($('span[name="o4ks_google_status"]').attr('class') == "o4ks_verify_error") {
            $(o4ks_step_error).after('<p class="o4ks-error-msg">Please provide a google validated address.</p>');
            return false;
        }

        if(o4ks_E) {
            o4ks_E.preventDefault();
        }

        // One request at a time; the Order button must never send the order twice.
        if ($o4ks_button.prop('disabled')) {
            return false;
        }
        $o4ks_button.prop('disabled', true).addClass("o4ks_disabledButton");

        var o4ks_enable_button = function() {
            $o4ks_button.prop('disabled', false).removeClass("o4ks_disabledButton");
        };

        var formData = {
            'action': 'o4ks_place_order',
            'o4ks_user_name': $('input[name=o4ks_user_name]').val(),
            'o4ks_billing_address': $('input[name=o4ks_billing_address]').val(),
            'o4ks_billing_address_2': $('input[name=o4ks_billing_address_2]').val(),
            'o4ks_billing_city': $('input[name=o4ks_billing_city]').val(),
            'o4ks_billing_state': $('select[name=o4ks_billing_state]').val(),
            'o4ks_billing_zipcode': $('input[name=o4ks_billing_zipcode]').val(),
            'o4ks_billing_phone': $('input[name=o4ks_billing_phone]').val(),
            'o4ks_billing_email': $('input[name=o4ks_billing_email]').val(),
            'o4ks_payment_first_name': $('input[name=o4ks_payment_first_name]').val(),
            'o4ks_payment_last_name': $('input[name=o4ks_payment_last_name]').val(),
            'o4ks_payment_address': $('input[name=o4ks_payment_address]').val(),
            'o4ks_payment_address_2': $('input[name=o4ks_payment_address_2]').val(),
            'o4ks_payment_city': $('input[name=o4ks_payment_city]').val(),
            'o4ks_payment_state': $('select[name=o4ks_payment_state]').val(),
            'o4ks_payment_zipcode': $('input[name=o4ks_payment_zipcode]').val(),
            'o4ks_order_note': $('textarea[name=o4ks_order_note]').val(),
            'o4ks_card_number': $('input[name=o4ks_card_number]').val(),
            'o4ks_card_expiry_month': $('select[name=o4ks_card_expiry_month]').val(),
            'o4ks_card_expiry_year': $('select[name=o4ks_card_expiry_year]').val(),
            'o4ks_card_cvv': $('input[name=o4ks_card_cvv]').val(),
            'o4ks_customer_terms': ($('#o4ks_terms_cond_check_box').is(':checked') ? 1 : 0),
            'o4ks_review_phase': o4ks_review_phase,
            'o4ks_quote_token': o4ks_quote_token,
            'o4ks_nonce': o4ks_config.ajax_nonce,
            'o4ks_step' : o4ks_current_step
        };

        $(".o4ks_loader").show();

        $.ajax({
            url : o4ks_config.ajax_url,
            type : 'post',
            data : formData,
            success : function( data ) {
                $(".o4ks_loader").hide();
                var response= JSON.parse(data);
                if(response.status=='validation_error'){
                    $.each(response.message, function (field, field_message) {
                        $('#'+field).after('<p class="o4ks-error-msg">'+field_message+'</p>');
                    });
                    o4ks_enable_button();
                } else if(response.status == 'success'){
                    if((response.data.o4ks_review_phase * 1) == 0) {
                        var o4ks_order_fields = response.data.o4ks_order_fields || {};
                        var o4ks_order_failed = String(response.data.o4ks_error_message || '').trim() !== '';

                        // Placed order with a Thank You page: go there. A failed order stays
                        // here so the customer can go back to payment.
                        if (!o4ks_order_failed && o4ks_order_fields.ThankYouPage) {
                            var o4ks_address = "";
                            if(o4ks_order_fields.OrderAddress) {
                                o4ks_address = o4ks_order_fields.OrderAddress;
                                if(o4ks_order_fields.OrderCity) {
                                    o4ks_address += (" "+o4ks_order_fields.OrderCity);
                                }
                                if(o4ks_order_fields.OrderState) {
                                    o4ks_address += (", "+o4ks_order_fields.OrderState);
                                }
                                if(o4ks_order_fields.OrderZip) {
                                   o4ks_address += (" "+o4ks_order_fields.OrderZip);
                                }
                            }
                            window.location.replace(o4ks_thank_you_url(o4ks_order_fields.ThankYouPage, {
                                'success'   : o4ks_order_fields.Success,
                                'txnid'     : o4ks_order_fields.TxnID ? o4ks_order_fields.TxnID : 0,
                                'value'     : o4ks_order_fields.TxnID ? o4ks_order_fields.TxnValue : 0,
                                'orderid'   : o4ks_order_fields.OrderID ? o4ks_order_fields.OrderID : 0,
                                'orderdate' : o4ks_order_fields.OrderDate ? o4ks_order_fields.OrderDate : 0,
                                'address'   : o4ks_address
                            }));
                            return;
                        }

                        $('#o4ks_response_message').html(response.data.o4ks_response_message);
                        $('#o4ks_success_thank_you').html(response.data.o4ks_success_thank_you);

                        //display order details if valid
                        if(o4ks_order_fields.OrderID){
                            $('#o4ks_response_order_id').html("Order# "+o4ks_order_fields.OrderID);
                        }

                        if(o4ks_order_fields.OrderDate) {
                            $('#o4ks_response_order_date').html(o4ks_order_fields.OrderDate);
                        }

                        if(o4ks_order_fields.OrderAddress) {
                            var o4ks_full_address = o4ks_order_fields.OrderAddress;

                            //include other details if they are present.
                            if(o4ks_order_fields.OrderCity) {
                                o4ks_full_address += (" "+o4ks_order_fields.OrderCity);
                            }

                            if(o4ks_order_fields.OrderState) {
                                o4ks_full_address += (", "+o4ks_order_fields.OrderState);
                            }

                            if(o4ks_order_fields.OrderZip) {
                               o4ks_full_address += (" "+o4ks_order_fields.OrderZip);
                            }

                            $('#o4ks_response_order_address').html(o4ks_full_address);
                        }

                        $('#o4ks_error_message').html(response.data.o4ks_error_message);
                        $('#o4ks_test_url').html(response.data.o4ks_test_url);

                        // Order failed (e.g. card declined): offer a way back to the payment step.
                        $('#o4ks_order_retry').toggle(o4ks_order_failed);
                        o4ks_fifth_step.toggleClass('o4ks_order-failed', o4ks_order_failed);
                        o4ks_show_steps(o4ks_show_this);
                    } else {
                        var o4ks_d = response.data;

                        //delivery address
                        o4ks_review_lines($('#o4ks_review_step_delivery_address'), [
                            o4ks_d.o4ks_review_job_address,
                            o4ks_d.o4ks_review_job_city+" "+o4ks_d.o4ks_review_job_state+", "+o4ks_d.o4ks_review_job_zipcode
                        ]);

                        //dumpster size
                        $('#o4ks_review_step_dumpster_size').empty().append(
                            $('<label>').append($('<b>').text("Dumpster Size: "+o4ks_d.o4ks_review_container_size))
                        );

                        //delivery date, and pick up date when there is one
                        var $o4ks_dates = $('#o4ks_review_step_delivery_date').empty();
                        $o4ks_dates.append($('<div>').append($('<strong>').text('Delivery: ')).append(document.createTextNode(o4ks_d.o4ks_review_date_requested)));
                        if(o4ks_d.o4ks_review_pick_up_date) {
                            $o4ks_dates.append($('<div>').append($('<strong>').text('Pick Up: ')).append(document.createTextNode(o4ks_d.o4ks_review_pick_up_date)));
                        }

                        //pricing
                        $("o4ks_review_total_amount").text(o4ks_d.o4ks_review_total_amount);
                        $("o4ks_review_price_sheets_sub_total").text(o4ks_d.o4ks_review_price_sheets_sub_total);
                        $("o4ks_review_price_sheets_taxes").text(o4ks_d.o4ks_review_price_sheets_taxes);

                        //included
                        $("o4ks_review_price_sheets_days").text(o4ks_d.o4ks_review_price_sheets_days);
                        $("o4ks_review_price_sheets_days_price").text(o4ks_d.o4ks_review_price_sheets_days_price);
                        $("o4ks_review_price_sheets_units_included").text(o4ks_d.o4ks_review_price_sheets_units_included);
                        $("o4ks_review_price_sheets_unit").text(o4ks_d.o4ks_review_price_sheets_unit);
                        $("o4ks_review_price_sheets_excess_units").text(o4ks_d.o4ks_review_price_sheets_excess_units);

                        //billing details
                        o4ks_review_lines($('#o4ks_review_step_billing_details'), [
                            o4ks_d.o4ks_review_user_name,
                            o4ks_d.o4ks_review_billing_address,
                            o4ks_d.o4ks_review_billing_city+" "+o4ks_d.o4ks_review_billing_state+", "+o4ks_d.o4ks_review_billing_zipcode,
                            o4ks_d.o4ks_review_billing_phone,
                            o4ks_d.o4ks_review_billing_email
                        ]);

                        //payment details
                        o4ks_review_lines($('#o4ks_review_step_payment_details'), [
                            o4ks_d.o4ks_review_payment_name,
                            o4ks_d.o4ks_review_payment_address,
                            o4ks_d.o4ks_review_payment_city+" "+o4ks_d.o4ks_review_payment_state+", "+o4ks_d.o4ks_review_payment_zipcode
                        ]);

                        //placement
                        $("#o4ks_review_step_placement").text(o4ks_d.o4ks_review_placement);

                        //ccard
                        $("#o4ks_review_step_ccard").text(o4ks_d.o4ks_review_ccard);

                        o4ks_enable_button();
                        $('#o4ks_review_order_submit').prop('disabled', false).removeClass("o4ks_disabledButton");
                        o4ks_show_steps(o4ks_show_this);
                    }
                } else {
                    $(o4ks_step_error).after('<p class="o4ks-error-msg">'+response.message+'</p>');
                    // The order may have gone through: do not offer a second click.
                    if (!(response.data && response.data.o4ks_order_unconfirmed)) {
                        o4ks_enable_button();
                    }
                }
            }, error: function (error) {
               $(".o4ks_loader").hide();
               if (!o4ks_is_order) {
                   $(o4ks_step_error).after('<p class="o4ks-error-msg">Oops. Something went wrong. Please try again later.</p>');
                   o4ks_enable_button();
               } else if (error && error.status === 403) {
                   // Expired page (nonce): the order was not sent.
                   $(o4ks_step_error).after('<p class="o4ks-error-msg">This page has expired. Please reload it and request pricing again.</p>');
               } else {
                   // No answer from the server: the order may have gone through. Do not offer a second click.
                   $(o4ks_step_error).after('<p class="o4ks-error-msg">We could not confirm your order. Please do not submit it again; contact our office to check whether it went through.</p>');
               }
            }
        });
    }

    $("#o4ks_review_order_submit" ).click(function(o4ks_E) {
        o4ks_place_order_ajax_call(o4ks_E, 5, 4, 0);
    });

    // Return from a failed order to the payment step with the form still filled in.
    // From there, Next shows the Review step again and Order retries.
    $("#o4ks_order_retry").click(function(o4ks_E) {
        o4ks_E.preventDefault();
        $('.o4ks-error-msg').remove();
        $('#o4ks_error_message').empty();
        $('#o4ks_order_retry').hide();
        o4ks_fifth_step.removeClass('o4ks_order-failed');
        o4ks_show_steps(3);
        // Keep the terms rule: Next stays off until the terms box is ticked.
        if (!($('#o4ks_terms_cond_wrapper').is(':visible') && !$('#o4ks_terms_cond_check_box').is(':checked'))) {
            $('#o4ks_place_order_submit').prop('disabled', false).removeClass('o4ks_disabledButton o4ks_form-disabled');
        }
        $('#o4ks_review_order_submit').prop('disabled', false).removeClass('o4ks_disabledButton');
    });

    $("#o4ks_about_job_back" ).click(function(o4ks_E) {
        o4ks_address_submit_ajax_call(o4ks_E, 1, 2);     
    });

    $("#o4ks_place_order_back" ).click(function(o4ks_E) {
        o4ks_address_submit_ajax_call(o4ks_E, 2, 3);
    });

    $("#o4ks_date_requested" ).change(function(o4ks_E) {
        $('.o4ks-error-msg').remove();
        o4ks_E.preventDefault();
        o4ks_availability_search_ajax_call('o4ks_date_requested');

        if($("#o4ks_pick_up_date" ).length > 0) { //validate both
            o4ks_availability_search_ajax_call('o4ks_pick_up_date');
        }
    });

    // Latest request per date field; an older answer for the same field is ignored.
    var o4ks_availability_field_seq = {};

    function o4ks_availability_search_ajax_call(o4ks_date_field) {
        var o4ks_request_seq = ++o4ks_availability_request_seq;
        o4ks_availability_field_seq[o4ks_date_field] = o4ks_request_seq;

        var o4ks_selected_material = $('#o4ks_material_id').val() || '';
        var o4ks_selected_date = $('input[name=' + o4ks_date_field + ']').val();

        if ($('#o4ks_material_field').is(':visible')) {
            $('#o4ks_container_size')
                .html('<option value="">--Select Material First--</option>')
                .prop('disabled', true);

            if (!o4ks_selected_material) return;
        }

        var formData = {
            'action': 'o4ks_availability_search',
            'o4ks_date_requested': o4ks_selected_date,
            'o4ks_material_id': o4ks_selected_material,
            'o4ks_nonce': o4ks_config.ajax_nonce
        };

        $.ajax({
            url : o4ks_config.ajax_url,
            type : 'post',
            data : formData,
            success : function( data ) {
                var response= JSON.parse(data);

                // Ignore stale responses after changing material or date.
                if (o4ks_availability_field_seq[o4ks_date_field] !== o4ks_request_seq ||
                    ($('#o4ks_material_id').val() || '') !== o4ks_selected_material ||
                    $('input[name=' + o4ks_date_field + ']').val() !== o4ks_selected_date) {
                    return;
                }
                o4ks_material_sizes = (response.data && Array.isArray(response.data.o4ks_material_sizes))
                    ? response.data.o4ks_material_sizes
                    : null;
                if(response.status=='validation_error'){
                    $('#o4ks_container_availability').after('<p class="o4ks-error-msg">'+response.message.o4ks_container_availability+'</p>');
                    $('#o4ks_container_size').html(response.data.o4ks_container_size);
                    $('#o4ks_container_size').prop(
                        'disabled',
                        $('#o4ks_material_field').is(':visible')
                    );
                } else if(response.status=='success'){
                    var o4ks_size_before = $('#o4ks_container_size').val() || '';
                    $('#o4ks_container_size').html(response.data.o4ks_container_size);

                    if ($('#o4ks_material_field').is(':visible')) {
                        var o4ks_has_sizes = $('#o4ks_container_size option').filter(function() {
                            return this.value !== '';
                        }).length > 0;

                        $('#o4ks_container_size').prop('disabled', !o4ks_has_sizes);
                    } else {
                        // Preserve the original behavior when material pricing is OFF.
                        $('#o4ks_container_size').prop('disabled', false);
                    }

                    // Keep the size the customer picked (also the one picked before Back or a
                    // Review EDIT), if it is still offered. Delivery and pick-up dates are checked
                    // separately, so the list can be rebuilt twice.
                    var o4ks_keep_size = o4ks_pending_container_size || o4ks_size_before;
                    if (o4ks_keep_size && $('#o4ks_container_size option').filter(function() { return this.value === o4ks_keep_size; }).length) {
                        $('#o4ks_container_size').val(o4ks_keep_size);
                    }
                    o4ks_pending_container_size = '';
                }
                o4ks_sync_availability_table();
            }, error: function (error) {
                if (o4ks_availability_field_seq[o4ks_date_field] !== o4ks_request_seq) return;
               $('#o4ks_step_two_error').after('<p class="o4ks-error-msg">Oops. Something went wrong. Please try again later.</p>');
            }
        });
    }

    // Refresh eligible sizes when the material changes.
    $('#o4ks_material_id').on('change', function() {
        o4ks_material_sizes = null;
        $('#o4ks_container_size')
            .html('<option value="">--Select Material First--</option>')
            .prop('disabled', true);

        o4ks_sync_availability_table();

        $('#o4ks_date_requested').trigger('change');
    });

    function o4ks_clean_phone() {
        var o4ks_phone_val = String($('#o4ks_billing_phone').val());
        o4ks_phone_val = o4ks_phone_val.replace(/\D/g, '');
        return o4ks_phone_val;
    }

    function o4ks_validate_phone(o4ks_phone_val) {
        var o4ks_parent_node = $('#o4ks_billing_phone').parent();
        o4ks_parent_node.find('.o4ks-error-msg').remove();
        if(o4ks_phone_val.length != 10) {
            $('#o4ks_billing_phone').after('<p class="o4ks-error-msg">Please enter valid phone number. Must be 10 numbers.</p>');
            return 0;
        }
        return 1;
    }

    $("#o4ks_billing_phone").focus(function(o4ks_E) {
        var o4ks_phone_val = o4ks_clean_phone();
        $('#o4ks_billing_phone').val(o4ks_phone_val);
        $('#o4ks_billing_phone').attr("o4ks-original_value", o4ks_phone_val);
    });  

    $("#o4ks_billing_phone").blur(function(o4ks_E) {
        var o4ks_phone_val = o4ks_clean_phone();

        if(o4ks_validate_phone(o4ks_phone_val)) {
            var o4ks_phone_form = o4ks_phone_val.slice(0,3);
            o4ks_phone_form += (" "+o4ks_phone_val.slice(3,6));
            o4ks_phone_form += (" "+o4ks_phone_val.slice(6,10));
            $('#o4ks_billing_phone').val(o4ks_phone_form);
        }
    });

    $("#o4ks_billing_phone").keyup(function(o4ks_E) {
        var o4ks_phone_val = o4ks_clean_phone();
        $('#o4ks_billing_phone').val(o4ks_phone_val);
    });

    $("#o4ks_review_step_delivery_address_bts1").click(function(o4ks_E) {
        o4ks_address_submit_ajax_call(o4ks_E, 1, 4); 
    });

    $("#o4ks_review_step_delivery_date_bts2").click(function(o4ks_E) {
        o4ks_address_submit_ajax_call(o4ks_E, 2, 4);    
    });

    $("#o4ks_review_step_pricing_bts3").click(function(o4ks_E) {
        o4ks_about_job_ajax_call(o4ks_E, 3, 4);
    });

    $("#o4ks_review_step_billing_details_bts3").click(function(o4ks_E) {
        o4ks_about_job_ajax_call(o4ks_E, 3, 4);
    });

    $("#o4ks_review_step_payment_details_bts3").click(function(o4ks_E) {
        o4ks_about_job_ajax_call(o4ks_E, 3, 4);
    });

    $("#o4ks_review_step_placement_bts3").click(function(o4ks_E) {
        o4ks_about_job_ajax_call(o4ks_E, 3, 4);
    });

    $("#o4ks_review_step_ccard_bts3").click(function(o4ks_E) {
        o4ks_about_job_ajax_call(o4ks_E, 3, 4);
    });

    $("input#o4ks_sameadd").bind("click",function(o4ks_E){
        o4ks_sameadd(o4ks_E, 1);
    });

    function o4ks_sameadd(o4ks_E, o4ks_reset_this) {
        if($("input#o4ks_sameadd:checked").length){
            var result = $("#o4ks_user_name").val().toString();
            var array = result.split(' ');
            var o4ks_user_first_name = array[0], o4ks_user_last_name = array[1];
            $("#o4ks_payment_first_name").val(o4ks_user_first_name);
            $("#o4ks_payment_last_name").val(o4ks_user_last_name);
            $("#o4ks_payment_address").val($("#o4ks_billing_address").val());
            $("#o4ks_payment_address_2").val($("#o4ks_billing_address_2").val());
            $("#o4ks_payment_city").val($("#o4ks_billing_city").val());
            $("#o4ks_payment_state").val($("#o4ks_billing_state").val());
            $("#o4ks_payment_zipcode").val($("#o4ks_billing_zipcode").val());
        } else {
            if((o4ks_reset_this* 1) == 1) {
                $("#o4ks_payment_first_name").val("");
                $("#o4ks_payment_last_name").val("");
                $("#o4ks_payment_address").val("");
                $("#o4ks_payment_address_2").val("");
                $("#o4ks_payment_city").val("");
                $("#o4ks_payment_state").val("");
                $("#o4ks_payment_zipcode").val("");
            }
        }
    }

    $("input#o4ks_billing_details_sameadd").bind("click",function(o4ks_E){
        o4ks_billing_details_sameadd(o4ks_E, 1);
    });

    function o4ks_billing_details_sameadd(o4ks_E, o4ks_reset_this, o4ks_next_F) {
        if($("input#o4ks_billing_details_sameadd:checked").length){
            $('.o4ks-error-msg').remove();
            var formData = {
                'action': 'o4ks_job_details',
                'o4ks_nonce': o4ks_config.ajax_nonce
            };

            $.ajax({
                url : o4ks_config.ajax_url,
                type : 'post',
                data : formData,
                success : function( data ) {
                    var response= JSON.parse(data);
                    if(response.status=='success'){
                        $("#o4ks_billing_address").val(response.data.o4ks_billing_address);
                        $("#o4ks_billing_city").val(response.data.o4ks_billing_city);
                        $("#o4ks_billing_state").val(response.data.o4ks_billing_state);
                        $("#o4ks_billing_zipcode").val(response.data.o4ks_billing_zipcode);

                        if(typeof(o4ks_next_F) === "function") {
                            o4ks_next_F();
                        }
                    } else {
                        $('#o4ks_step_three_billing_details_error').after('<p class="o4ks-error-msg">'+response.message+'</p>');
                    }
                }, error: function (error) {
                   $('#o4ks_step_three_billing_details_error').after('<p class="o4ks-error-msg">Oops. Something went wrong. Please try again later.</p>');
                }
            });
        } else {
            if((o4ks_reset_this* 1) == 1) {
                $("#o4ks_billing_address").val("");
                $("#o4ks_billing_city").val("");
                $("#o4ks_billing_state").val("");
                $("#o4ks_billing_zipcode").val("");
            }

            if(typeof(o4ks_next_F) === "function") {
                o4ks_next_F();
            }
        }
    }

    // Txn Class choices (only when the field is on the page: setting Show or Required).
    // If Oaks Dumpster sends no list, the field is hidden and step 1 works as before.
    $(function () {
        if (!$('#o4ks_txn_class').length) { return; }
        $.ajax({
            url : o4ks_config.ajax_url,
            type : 'post',
            data : { 'action': 'o4ks_txn_class_list', 'o4ks_nonce': o4ks_config.ajax_nonce },
            success : function( o4ks_data ) {
                var o4ks_response = JSON.parse(o4ks_data);
                if (o4ks_response.status == 'success' && o4ks_response.data && o4ks_response.data.o4ks_txn_class_list) {
                    $('#o4ks_txn_class').html(o4ks_response.data.o4ks_txn_class_list);
                } else {
                    $('#o4ks_txn_class_row').hide();
                }
            }, error: function () {
                $('#o4ks_txn_class_row').hide();
            }
        });
    });

    $(function () { 
        if(typeof(o4ks_cls_address_vldtr) == 'function') {
            o4ks_job_address_vldtr = new o4ks_cls_address_vldtr({
                "searchCtrl" : $('input[name=o4ks_job_address]')[0],
                "addressCtrl" : $('input[name=o4ks_job_address]')[0],
                "cityCtrl" : $('input[name=o4ks_job_city]')[0],
                "stateCtrl" : $('select[name=o4ks_job_state]')[0],
                "postalCtrl" : $('input[name=o4ks_user_zipcode]')[0],
                "validateCtrl" : $('span[name=o4ks_google_status]')[0],
                "errorShield" : $('#o4ks_google_search_error_shield')[0],
                "errorDialog" : $('#o4ks_google_search_error_dialog')[0],
                "imageUrl": o4ks_config.image_url
            });
        }        
    });

    $(function () {
        var formData = {
            'action': 'o4ks_state_list',
            'o4ks_nonce': o4ks_config.ajax_nonce
        };

        $.ajax({
            url : o4ks_config.ajax_url,
            type : 'post',
            data : formData,
            success : function( data ) {
                var response= JSON.parse(data);
                if(response.status=='success'){
                    $('#o4ks_job_state').html(response.data.o4ks_state_list);
                } else {
                    $('#o4ks_step_one_error').after('<p class="o4ks-error-msg">'+response.message+'</p>');
                }
            }, error: function (error) {
               $('#o4ks_step_one_error').after('<p class="o4ks-error-msg">Oops. Something went wrong. Please try again later.</p>');
            }
        });
    });
});

jQuery(function($){
    $("[o4ks_data-pop]").click(function(){
        var o4ks_data_pop_value = $(this).attr("o4ks_data-pop");
        var $o4ks_popup = o4ks_data_pop_value ? $("[o4ks_data-popup='"+o4ks_data_pop_value+"']") : $(this).closest("[o4ks_data-popup]");
        $o4ks_popup.slideToggle(240);
    });
});
