<?php
/**
 * This class will mange the ajax calls
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

use o4ks_includes\o4ks_base\O4ks_Server_Calls;
use \Datetime;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Ajax_Control {
    public $o4ks_server_calls;

    function o4ks_init() {    
        $this->o4ks_server_calls = new O4ks_Server_Calls();
        add_action('wp_ajax_o4ks_state_list', array($this, 'o4ks_state_list'));
        add_action('wp_ajax_nopriv_o4ks_state_list', array($this, 'o4ks_state_list'));

        add_action('wp_ajax_o4ks_txn_class_list', array($this, 'o4ks_txn_class_list'));
        add_action('wp_ajax_nopriv_o4ks_txn_class_list', array($this, 'o4ks_txn_class_list'));

        add_action('wp_ajax_o4ks_get_job', array($this, 'o4ks_get_job'));
        add_action('wp_ajax_nopriv_o4ks_get_job', array($this, 'o4ks_get_job'));

        add_action('wp_ajax_o4ks_availability_search', array($this, 'o4ks_availability_search'));
        add_action('wp_ajax_nopriv_o4ks_availability_search', array($this, 'o4ks_availability_search'));

        add_action('wp_ajax_o4ks_about_job', array($this, 'o4ks_about_job'));
        add_action('wp_ajax_nopriv_o4ks_about_job', array($this, 'o4ks_about_job'));

        add_action('wp_ajax_o4ks_job_details', array($this, 'o4ks_job_details'));
        add_action('wp_ajax_nopriv_o4ks_job_details', array($this, 'o4ks_job_details'));

        add_action('wp_ajax_o4ks_place_order', array($this, 'o4ks_place_order'));
        add_action('wp_ajax_nopriv_o4ks_place_order', array($this, 'o4ks_place_order'));
    }

    /**
     * Get the state list from the wordpress data base
     * 
     */ 
    function o4ks_state_list() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            wp_send_json($this->o4ks_response('error', 'Something went wrong', ''));
        }

        $o4ks_handshake = $this->o4ks_server_calls->o4ks_handshake(); //o4ks_handshake() sanitizes values

        if($o4ks_handshake && $o4ks_handshake->status == '200') {
            $o4ks_ss_billing_country = sanitize_text_field(get_option('o4ks_admin_country'));
            $o4ks_states_query       = $this->o4ks_server_calls->o4ks_get_states($o4ks_ss_billing_country, $o4ks_handshake->key); //o4ks_get_states() sanitizes values

            if($o4ks_states_query && $o4ks_states_query->status == '200') {
                $o4ks_states     = $o4ks_states_query->stateList;
                $o4ks_state_list = '<option value="">--Select State--</option>';

                if(is_array($o4ks_states)) {
                    foreach($o4ks_states as $o4ks_state){
                        $o4ks_state_list .= '<option value="'.esc_attr($o4ks_state->state_short).'">'.esc_html($o4ks_state->state_name).'</option>';
                    }
                }

                //return array
                $job_state_list_data = array(
                    'o4ks_state_list' => $o4ks_state_list
                );

                wp_send_json($this->o4ks_response('success', 'State date found.', $job_state_list_data));
            } else {
                $o4ks_message = 'Status: '.$o4ks_states_query->status.'<br>Error: '.$o4ks_states_query->errorString;
                wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
            }
        } else {
            $o4ks_message = 'Status: '.$o4ks_handshake->status.'<br>Error: '.$o4ks_handshake->errorString;
            wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
        }
    }

    /**
     * Txn Class choices for step 1, from Oaks Dumpster. Only used when the
     * Txn Class setting is Show or Required. The list is kept in the
     * session so step 1 can check the posted value against it.
     */
    function o4ks_txn_class_list() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            wp_send_json($this->o4ks_response('error', 'Something went wrong', ''));
        }

        $o4ks_txn_mode = sanitize_text_field(get_option('o4ks_txn_class_mode'));
        if(!($o4ks_txn_mode == 'Show' || $o4ks_txn_mode == 'Required')) {
            wp_send_json($this->o4ks_response('success', 'Txn Class not used.', array('o4ks_txn_class_list' => '')));
        }

        unset($_SESSION['o4ks_ssession']['txn_class_options']);
        $o4ks_handshake = $this->o4ks_server_calls->o4ks_handshake(); //o4ks_handshake() sanitizes values

        if($o4ks_handshake && $o4ks_handshake->status == '200') {
            $o4ks_txn_query = $this->o4ks_server_calls->o4ks_get_txn_classes($o4ks_handshake->key); //o4ks_get_txn_classes() sanitizes values

            if($o4ks_txn_query && $o4ks_txn_query->status == '200') {
                $o4ks_txn_names = array();
                $o4ks_txn_items = isset($o4ks_txn_query->txnClassList) && is_array($o4ks_txn_query->txnClassList) ? $o4ks_txn_query->txnClassList : array();
                foreach($o4ks_txn_items as $o4ks_txn_item) {
                    $o4ks_txn_name = is_object($o4ks_txn_item) ? (isset($o4ks_txn_item->TxnClass) ? $o4ks_txn_item->TxnClass : '') : $o4ks_txn_item;
                    $o4ks_txn_name = is_scalar($o4ks_txn_name) ? sanitize_text_field((string) $o4ks_txn_name) : '';
                    if($o4ks_txn_name !== '' && !in_array($o4ks_txn_name, $o4ks_txn_names, true)) {
                        $o4ks_txn_names[] = $o4ks_txn_name;
                    }
                }
                $_SESSION['o4ks_ssession']['txn_class_options'] = $o4ks_txn_names;

                $o4ks_txn_list = '';
                if(!empty($o4ks_txn_names)) {
                    $o4ks_txn_list = '<option value="">--Txn Class--</option>';
                    foreach($o4ks_txn_names as $o4ks_txn_name) {
                        $o4ks_txn_list .= '<option value="'.esc_attr($o4ks_txn_name).'">'.esc_html($o4ks_txn_name).'</option>';
                    }
                }

                wp_send_json($this->o4ks_response('success', 'Txn Class list found.', array('o4ks_txn_class_list' => $o4ks_txn_list)));
            } else {
                $o4ks_message = 'Status: '.$o4ks_txn_query->status.'<br>Error: '.$o4ks_txn_query->errorString;
                wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
            }
        } else {
            $o4ks_message = 'Status: '.$o4ks_handshake->status.'<br>Error: '.$o4ks_handshake->errorString;
            wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
        }
    }

    /**
     * Get job details
     * 
     */
    function o4ks_job_details() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            wp_send_json($this->o4ks_response('error', 'Something went wrong', ''));
        }

        $o4ks_job_address       = sanitize_text_field($_SESSION['o4ks_ssession']['job_address'] ?? '');
        $o4ks_job_city          = sanitize_text_field($_SESSION['o4ks_ssession']['job_city'] ?? '');
        $o4ks_job_state         = sanitize_text_field($_SESSION['o4ks_ssession']['job_state'] ?? '');
        $o4ks_post_user_zipcode = sanitize_text_field($_SESSION['o4ks_ssession']['jobZipPostal'] ?? '');

        $o4ks_job_details_data = array(
            "o4ks_billing_address" => $o4ks_job_address,
            "o4ks_billing_city"    => $o4ks_job_city,
            "o4ks_billing_state"   => $o4ks_job_state,
            "o4ks_billing_zipcode" => $o4ks_post_user_zipcode
        );

        wp_send_json($this->o4ks_response('success', 'Found job details', $o4ks_job_details_data));
    }

    /**
     * Get the pricing data needed to start gathering information
     * about the location where the user wants service.
     * 
     */
    function o4ks_get_job() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            wp_send_json($this->o4ks_response('error', 'Something went wrong', ''));
        }

        // Clear any previously selected quote before a new job lookup.
        unset(
            $_SESSION['o4ks_ssession']['priceSheetID'],
            $_SESSION['o4ks_ssession']['quote_token'],
            $_SESSION['o4ks_ssession']['selected_material_id'],
            $_SESSION['o4ks_ssession']['material_pricing_enabled'],
            $_SESSION['o4ks_ssession']['material_options'],
            $_SESSION['o4ks_ssession']['material_price_sheets'],
            $_SESSION['o4ks_ssession']['container_size'],
            $_SESSION['o4ks_ssession']['service_type'],
            $_SESSION['o4ks_ssession']['date_requested'],
            $_SESSION['o4ks_ssession']['job_distance'],
            $_SESSION['o4ks_ssession']['map_center'],
            $_SESSION['o4ks_ssession']['lat'],
            $_SESSION['o4ks_ssession']['long'],
            $_SESSION['o4ks_ssession']['pick_up_date']
        );

        //any errors
        $o4ks_field_errors      = array();
        $o4ks_post_user_zipcode = sanitize_text_field(wp_unslash($_POST['o4ks_user_zipcode'] ?? ''));
        $o4ks_job_address       = sanitize_text_field(wp_unslash($_POST['o4ks_job_address'] ?? ''));
        $o4ks_job_city          = sanitize_text_field(wp_unslash($_POST['o4ks_job_city'] ?? ''));
        $o4ks_job_state         = sanitize_text_field(wp_unslash($_POST['o4ks_job_state'] ?? ''));

        if($o4ks_post_user_zipcode == "") {
            $o4ks_zipcode_label                     = sanitize_text_field(get_option('o4ks_zipcode_label'));
            $o4ks_zipcode_label_message             = empty($o4ks_zipcode_label) ? 'Zipcode' : $o4ks_zipcode_label;
            $o4ks_field_errors['o4ks_user_zipcode'] = 'Please enter '.$o4ks_zipcode_label_message.'.';
        }

        if($o4ks_job_address == "") {
            $o4ks_field_errors['o4ks_job_address'] = 'Please enter job address';
        }
        
        if($o4ks_job_city == "") {
            $o4ks_field_errors['o4ks_job_city'] = 'Please enter job city';
        }

        if($o4ks_job_state == "") {
            $o4ks_field_errors['o4ks_job_state'] = 'Please select job state';
        } else if(strlen($o4ks_job_state) != 2) {
            $o4ks_field_errors['o4ks_job_state'] = 'Please select valid job state';
        }

        // Txn Class (WordPress setting: Hide, Show or Required). If Oaks Dumpster sent
        // no list (e.g. it has no Txn Class command yet), the field is skipped.
        $o4ks_txn_class = '';
        $o4ks_txn_mode  = sanitize_text_field(get_option('o4ks_txn_class_mode'));
        $o4ks_txn_allowed = array();
        if(isset($_SESSION['o4ks_ssession']['txn_class_options']) && is_array($_SESSION['o4ks_ssession']['txn_class_options'])) {
            $o4ks_txn_allowed = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['txn_class_options']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
        }
        if(($o4ks_txn_mode == 'Show' || $o4ks_txn_mode == 'Required') && !empty($o4ks_txn_allowed)) {
            $o4ks_txn_class = (isset($_POST['o4ks_txn_class']) && is_scalar($_POST['o4ks_txn_class'])) ? sanitize_text_field(wp_unslash((string) $_POST['o4ks_txn_class'])) : '';
            if($o4ks_txn_class == '' && $o4ks_txn_mode == 'Required') {
                $o4ks_field_errors['o4ks_txn_class'] = 'Please select Txn Class';
            } else if($o4ks_txn_class !== '' && !in_array($o4ks_txn_class, $o4ks_txn_allowed, true)) {
                $o4ks_field_errors['o4ks_txn_class'] = 'Please select a valid Txn Class';
                $o4ks_txn_class = '';
            }
        }

        if(!empty($o4ks_field_errors)) {
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, ''));
        }

        // Txn Class picked on step 1, sent as txnClass with pricing, the price sheet and the order.
        $_SESSION['o4ks_ssession']['txn_class'] = $o4ks_txn_class;

        //gather some data, starting with the handshake.
        $o4ks_handshake = $this->o4ks_server_calls->o4ks_handshake(); //o4ks_handshake() sanitizes values

        if($o4ks_handshake && $o4ks_handshake->status == '200') {
            $o4ks_ss_billing_country = sanitize_text_field(get_option('o4ks_admin_country'));

            //gather price sheet data
            $o4ks_pricing_query = $this->o4ks_server_calls->o4ks_pricing_query($o4ks_handshake->key, $o4ks_post_user_zipcode); //o4ks_pricing_query() sanitizes values

            if($o4ks_pricing_query && $o4ks_pricing_query->status == '200'){
                $o4ks_price_sheets = $o4ks_pricing_query->priceSheets;
                // Material-based pricing metadata.
                $o4ks_material_pricing = (int)($o4ks_pricing_query->apiMaterialPricing ?? 0) === 1;
                $o4ks_material_options = array();

                if ($o4ks_material_pricing && is_array($o4ks_pricing_query->materials ?? null)) {
                    foreach ($o4ks_pricing_query->materials as $o4ks_material) {
                        if (!is_object($o4ks_material) || !isset($o4ks_material->ID, $o4ks_material->Material)) {
                            continue;
                        }

                        $o4ks_material_id = absint($o4ks_material->ID);
                        $o4ks_material_name = sanitize_text_field(
                            wp_specialchars_decode((string)$o4ks_material->Material, ENT_QUOTES)
                        );

                        if (!$o4ks_material_id || $o4ks_material_name === '') {
                            continue;
                        }

                        $o4ks_material_options[] = array(
                            'ID' => $o4ks_material_id,
                            'Material' => $o4ks_material_name
                        );
                    }
                }

                $o4ks_assets_array = array();
                $o4ks_assets_class_array = array();  

                if($o4ks_price_sheets && is_array($o4ks_price_sheets)) {
                    //extracting and sanitizing the data i need
                    $o4ks_size_price_sheets = sizeof($o4ks_price_sheets);

                    for ($x = 0; $x < $o4ks_size_price_sheets; $x++) {
                        $o4ks_assets_class = strtolower($o4ks_price_sheets[$x]->Assets['0']->AssetClass);
                        array_push($o4ks_assets_class_array, $o4ks_assets_class);

                        $o4ks_min_distance = $o4ks_price_sheets[$x]->Distance1;
                        $o4ks_max_distance = $o4ks_price_sheets[$x]->Distance2;

                        //validate some values
                        if(!is_numeric($o4ks_min_distance) && !is_numeric($o4ks_max_distance)) { continue; }
                        if($o4ks_min_distance > $o4ks_max_distance) { continue; }

                        //grouping price sheets by asset, min distance and max distance
                        if(!isset($o4ks_assets_array[$o4ks_assets_class][$o4ks_min_distance][$o4ks_max_distance])) {
                            $o4ks_price_sheets_new                        = array();
                            $o4ks_price_sheets_new['o4ks_price_sheet_id'] = $o4ks_price_sheets[$x]->ID;
                            $o4ks_price_sheets_new['o4ks_total_amount']   = $o4ks_price_sheets[$x]->Total;
                            $o4ks_price_sheets_new['o4ks_sub_total']      = $o4ks_price_sheets[$x]->SubTotal;
                            $o4ks_price_sheets_new['o4ks_taxes']          = $o4ks_price_sheets[$x]->Taxes;
                            $o4ks_price_sheets_new['o4ks_days']           = $o4ks_price_sheets[$x]->Days;
                            $o4ks_price_sheets_new['o4ks_days_price']     = $o4ks_price_sheets[$x]->DaysPrice;
                            $o4ks_price_sheets_new['o4ks_units_included'] = $o4ks_price_sheets[$x]->UnitsIncluded;
                            $o4ks_price_sheets_new['o4ks_unit']           = $o4ks_price_sheets[$x]->Unit;
                            $o4ks_price_sheets_new['o4ks_excess_units']   = $o4ks_price_sheets[$x]->ExcessUnits;
                            $o4ks_price_sheets_new['o4ks_distance1']      = $o4ks_price_sheets[$x]->Distance1;
                            $o4ks_price_sheets_new['o4ks_distance2']      = $o4ks_price_sheets[$x]->Distance2;
                            $o4ks_assets_array[$o4ks_assets_class][$o4ks_min_distance][$o4ks_max_distance] = $o4ks_price_sheets_new;  
                        }
                    }
                }

                //sort the assets arrays
                sort($o4ks_assets_class_array);

                $o4ks_days_of_the_week = array();
                if(is_array($o4ks_pricing_query->daysOfTheWeek)) {
                    $o4ks_days_of_the_week = $o4ks_pricing_query->daysOfTheWeek;  
                }

                $o4ks_availability_table                              = array();
                $o4ks_availability_table['o4ks_col_headers']          = array();
                $o4ks_availability_table['o4ks_rows']                 = array();

                if(is_array($o4ks_pricing_query->availabilityTable->colHeaders)) {
                    $o4ks_availability_table['o4ks_col_headers'] = $o4ks_pricing_query->availabilityTable->colHeaders;
                }

                if(is_array($o4ks_pricing_query->availabilityTable->rows)) {
                    foreach($o4ks_pricing_query->availabilityTable->rows as $o4ks_row) {
                        $o4ks_row_day_int = gmdate('w', strtotime($o4ks_row[0]));
                        if($o4ks_days_of_the_week[$o4ks_row_day_int]) {
                            array_push($o4ks_availability_table['o4ks_rows'], $o4ks_row);
                        }
                    }
                }

                $o4ks_overall_max_distance = $o4ks_pricing_query->maxDistance;
                $o4ks_overall_max_distance = is_numeric($o4ks_overall_max_distance) ? $o4ks_overall_max_distance : "0";

                $o4ks_earliest_booking_date = $o4ks_pricing_query->earliestBookingDate;
                $o4ks_earliest_booking_date = DateTime::createFromFormat('Y-m-d', $o4ks_earliest_booking_date) !== false ? $o4ks_earliest_booking_date : "";

                //cuff time
                $o4ks_cut_off_time = '5:00 PM';
                if(DateTime::createFromFormat('h:i A', $o4ks_pricing_query->cutOffTime)) {
                    $o4ks_cut_off_time = $o4ks_pricing_query->cutOffTime;
                }

                $o4ks_cut_off_date = current_datetime()->format('Y-m-d')." ".$o4ks_cut_off_time;
                $o4ks_cut_off_now  = current_datetime()->format('Y-m-d h:i A');

                //make sure that cut off time is not exceeded
                // Oaks Dumpster already applied the cut-off on the site clock (cutOffApplied): do not add a second day.
                if(empty($o4ks_pricing_query->cutOffApplied) && strtotime($o4ks_cut_off_now) > strtotime($o4ks_cut_off_date)) {
                    $o4ks_new_earliest_booking_time_stamp = strtotime($o4ks_earliest_booking_date)+86400;
                    $o4ks_earliest_booking_date = date_i18n('Y-m-d', $o4ks_new_earliest_booking_time_stamp);
                }

                //get state information from google based on center lng and center lat
                $o4ks_mapit_center_lat = $o4ks_pricing_query->mapItCenterLat;
                $o4ks_mapit_center_lng = $o4ks_pricing_query->mapItCenterLng;

                //make sure its a lat/lng
                $o4ks_mapit_center_lat = is_numeric($o4ks_mapit_center_lat) && $o4ks_mapit_center_lat >= -90 && $o4ks_mapit_center_lat <= 90 ? $o4ks_mapit_center_lat : "0";
                $o4ks_mapit_center_lng = is_numeric($o4ks_mapit_center_lng) && $o4ks_mapit_center_lng >= -180 && $o4ks_mapit_center_lng <= 180 ? $o4ks_mapit_center_lng : "0";

                //multiple map centers
                $o4ks_multiple_map_centers = array();
                if(isset($o4ks_pricing_query->multipleMapCenters) && is_array($o4ks_pricing_query->multipleMapCenters)) {
                    $o4ks_multiple_map_centers  = $o4ks_pricing_query->multipleMapCenters;
                }

                // No yards set up as map centers (or an older Oaks Dumpster): measure from the
                // company's single map center, as before. ID 0 = no yard on the work order.
                if(empty($o4ks_multiple_map_centers) && !($o4ks_mapit_center_lat == "0" && $o4ks_mapit_center_lng == "0")) {
                    $o4ks_multiple_map_centers = array((object) array(
                        'ID'        => 0,
                        'Latitude'  => $o4ks_mapit_center_lat,
                        'Longitude' => $o4ks_mapit_center_lng
                    ));
                }

                //create the container size list
                $o4ks_assets_class_header_array = array_unique($o4ks_assets_class_array);
                $o4ks_container_sizes           = '<option value="">--Container Size--</option>';
                foreach($o4ks_assets_class_header_array as $o4ks_container_size){
                    $o4ks_container_sizes .='<option value="'.esc_attr($o4ks_container_size).'" '.'>'.esc_html($o4ks_container_size).'</option>';
                } 

                //create the service type list
                $o4ks_service_types       = "";
                $o4ks_service_types_array = array();

                if(is_array($o4ks_pricing_query->serviceTypes)) {
                    $o4ks_service_types_array = $o4ks_pricing_query->serviceTypes;
                }

                foreach($o4ks_service_types_array as $o4ks_service_type) {
                    $o4ks_service_types .= '<option value="'.esc_attr($o4ks_service_type).'" '.'>'.esc_html($o4ks_service_type).'</option>';
                } 

                $o4ks_lad_size_of_rows = sizeof($o4ks_availability_table['o4ks_rows']) - 1;
                $o4ks_last_availabile_date = $o4ks_availability_table['o4ks_rows'][$o4ks_lad_size_of_rows][0];

                $o4ks_today     = current_datetime()->format('Y-m-d'); // site's local today, not UTC
                $o4ks_date_diff = strtotime($o4ks_today) - strtotime($o4ks_earliest_booking_date);
                $o4ks_date_diff = round($o4ks_date_diff / (60 * 60 * 24));
                $o4ks_date_diff = trim($o4ks_date_diff,"-");

                $o4ks_date_last = strtotime($o4ks_last_availabile_date) - strtotime($o4ks_today);
                $o4ks_date_last = round($o4ks_date_last / (60 * 60 * 24));
                $o4ks_date_last = trim($o4ks_date_last, "-");

                //build availability html table
                $o4ks_availability_table_col_headers = $o4ks_availability_table['o4ks_col_headers'];
                $o4ks_availability_table_col_header_indexes = array();

                $o4ks_availability_table_show_view = "<h3>Container Availability Table</h3>";                
                $o4ks_availability_table_show_view .= "<div class='o4ks_availability_inner'><table id='o4ks_availability_table_str'><thead><tr>";

                //headers
                foreach($o4ks_availability_table_col_headers as $o4ks_availability_table_col_header){
                    if ($o4ks_availability_table_col_header == 'Date') {
                        $o4ks_availability_table_show_view .="<th><b>".$o4ks_availability_table_col_header."</b></th>";
                    } else {   
                        if (in_array($o4ks_availability_table_col_header, $o4ks_assets_class_header_array)) { 
                            //keep track of the index to reference it when display rows
                            $o4ks_availability_table_col_header_index = array_search($o4ks_availability_table_col_header, $o4ks_availability_table_col_headers);
                            array_push($o4ks_availability_table_col_header_indexes, $o4ks_availability_table_col_header_index);
                            $o4ks_availability_table_show_view .="<th style='text-align:center;'><b>".esc_html($o4ks_availability_table_col_header)."</b></th>";
                        }
                    }
                } 

                $o4ks_availability_table_show_view .= "</tr></thead>";
                $o4ks_availability_table_show_view .= "<tbody>";

                //keep track of the next 7 days
                $o4ks_timestamp = strtotime('next Sunday');
                $o4ks_days = array();
                for ($i = 0; $i < 7; $i++) { 
                    $o4ks_days[] = (new DateTime())->setTimestamp($o4ks_timestamp)->format('l');
                    $o4ks_timestamp = strtotime('+1 day', $o4ks_timestamp);
                } 

                $o4ks_availability_table_rows      = $o4ks_availability_table['o4ks_rows'];
                $o4ks_availability_table_rows_size = sizeof($o4ks_availability_table_rows);
                $o4ks_earliest_booking_date_conv   = strtotime($o4ks_earliest_booking_date);

                $o4ks_asset_buffer = $o4ks_pricing_query->assetBuffer;
                $o4ks_asset_buffer = is_numeric($o4ks_asset_buffer) ? $o4ks_asset_buffer : "0";

                //rows
                for ($i = 0; $i < $o4ks_availability_table_rows_size; $i++) {
                    $o4ks_availability_table_rows_size_inner = sizeof($o4ks_availability_table_rows[$i]);
                    $o4ks_availability_table_show_view .= "<tr>";

                    //the dates
                    for ($j = 0; $j < $o4ks_availability_table_rows_size_inner; $j++) {
                        if (DateTime::createFromFormat('Y-m-d', $o4ks_availability_table_rows[$i][$j]) !== false) {
                            $o4ks_availability_table_date        = strtotime($o4ks_availability_table_rows[$i][$j]);
                            $o4ks_day_of_availability_table_date = gmdate("l", $o4ks_availability_table_date);
                            $o4ks_day_of_availability_table_day  = array_search($o4ks_day_of_availability_table_date, $o4ks_days);

                            if(!is_numeric($o4ks_earliest_booking_date_conv)) { continue; }
                            if(!is_numeric($o4ks_availability_table_date)) { continue; }
                            if(!is_numeric($o4ks_days_of_the_week[$o4ks_day_of_availability_table_day])) { continue; }

                            if ($o4ks_earliest_booking_date_conv <= $o4ks_availability_table_date) {
                                if ($o4ks_days_of_the_week[$o4ks_day_of_availability_table_day] > 0 ) {
                                    $o4ks_availability_table_show_view .= "<td><b>".gmdate("M d, Y", strtotime($o4ks_availability_table_rows[$i][$j]))."</b></td>";
                                }               
                            }               
                        }               
                    }       
                   
                    //the assets     
                    foreach($o4ks_availability_table_col_header_indexes as $o4ks_availability_table_col_header_index){
                        $o4ks_availability_table_date        = strtotime($o4ks_availability_table_rows[$i][0]);
                        $o4ks_day_of_availability_table_date = gmdate("l", $o4ks_availability_table_date);
                        $o4ks_day_of_availability_table_day  = array_search($o4ks_day_of_availability_table_date, $o4ks_days);

                        if(!is_numeric($o4ks_earliest_booking_date_conv)) { continue; }
                        if(!is_numeric($o4ks_availability_table_date)) { continue; }
                        if(!is_numeric($o4ks_days_of_the_week[$o4ks_day_of_availability_table_day])) { continue; }

                        if ($o4ks_earliest_booking_date_conv <= $o4ks_availability_table_date) {
                            if ($o4ks_days_of_the_week[$o4ks_day_of_availability_table_day] > 0 ){
                                $o4ks_available_asset = $o4ks_availability_table_rows[$i][$o4ks_availability_table_col_header_index];
                                if ( is_numeric($o4ks_available_asset) && ($o4ks_available_asset > $o4ks_asset_buffer)) {
                                    $o4ks_availability_table_show_view .= "<td style='color:green;text-align:center;'>&#10003;</td>";
                                } else {           
                                    $o4ks_availability_table_show_view .= "<td style='color:red;text-align:center;'>X</td>";
                                }               
                            }               
                        }               
                    } 

                    $o4ks_availability_table_show_view .= "</tr>";
                }  

                $o4ks_availability_table_show_view .= "</tbody>";
                $o4ks_availability_table_show_view .= "</table></div>";

                //terms and conditions
                $o4ks_termsUrl    = wp_http_validate_url($o4ks_pricing_query->termsUrl) ? $o4ks_pricing_query->termsUrl : "";
                $o4ks_apiUseTerms = is_numeric($o4ks_pricing_query->apiUseTerms) ? $o4ks_pricing_query->apiUseTerms : 0;

                //required-fields
                $o4ks_req_placement = 0;
                if(isset($o4ks_pricing_query->reqPlacement) && is_numeric($o4ks_pricing_query->reqPlacement)) {
                    $o4ks_req_placement = $o4ks_pricing_query->reqPlacement;
                }

                //pick up date
                $o4ks_use_pick_up_date = (isset($o4ks_pricing_query->usePickUpDate) && is_numeric($o4ks_pricing_query->usePickUpDate)) ? $o4ks_pricing_query->usePickUpDate : 0;

                //add some variables to sessions for other forms, all sanitized
                $_SESSION['o4ks_ssession']['job_address']            = $o4ks_job_address;
                $_SESSION['o4ks_ssession']['job_city']               = $o4ks_job_city;
                $_SESSION['o4ks_ssession']['job_state']              = $o4ks_job_state;
                $_SESSION['o4ks_ssession']['jobZipPostal']           = $o4ks_post_user_zipcode;
                $_SESSION['o4ks_ssession']['billing_country']        = $o4ks_ss_billing_country;
                $_SESSION['o4ks_ssession']['map_center_lat']         = $o4ks_mapit_center_lat;
                $_SESSION['o4ks_ssession']['map_center_lng']         = $o4ks_mapit_center_lng;
                // Preserve material-specific prices before legacy grouping.
                $_SESSION['o4ks_ssession']['material_pricing_enabled'] = $o4ks_material_pricing ? 1 : 0;
                $_SESSION['o4ks_ssession']['material_options'] = $o4ks_material_options;
                $_SESSION['o4ks_ssession']['material_price_sheets'] = $o4ks_material_pricing ? $o4ks_price_sheets : array();
                $_SESSION['o4ks_ssession']['assetsClassArray']       = $o4ks_assets_array;
                $_SESSION['o4ks_ssession']['availability_table']     = $o4ks_availability_table;
                $_SESSION['o4ks_ssession']['earliest_booking_date']  = $o4ks_earliest_booking_date;
                $_SESSION['o4ks_ssession']['assetsClassHeaderArray'] = $o4ks_assets_class_header_array;
                $_SESSION['o4ks_ssession']['assetBuffer']            = $o4ks_asset_buffer;
                $_SESSION['o4ks_ssession']['daysOfTheWeek']          = $o4ks_days_of_the_week;
                $_SESSION['o4ks_ssession']['days']                   = $o4ks_days;
                $_SESSION['o4ks_ssession']['multiple_map_centers']   = $o4ks_multiple_map_centers;
                $_SESSION['o4ks_ssession']['overall_max_distance']   = $o4ks_overall_max_distance;
                $_SESSION['o4ks_ssession']['requiredPlacement']      = $o4ks_req_placement;

                //return array
                $job_field_data = array(
                    'o4ks_material_pricing_enabled' => $o4ks_material_pricing ? 1 : 0,
                    'o4ks_materials'                => $o4ks_material_options,
                    'o4ks_service_types'                => $o4ks_service_types,
                    'o4ks_container_sizes'              => $o4ks_container_sizes,
                    'o4ks_date_requested'               => $o4ks_earliest_booking_date,
                    'o4ks_date_diff'                    => $o4ks_date_diff,
                    'o4ks_date_last'                    => $o4ks_date_last,
                    'o4ks_availability_table_show_view' => $o4ks_availability_table_show_view,
                    'o4ks_termsURL'                     => $o4ks_termsUrl,
                    'o4ks_apiUseTerms'                  => $o4ks_apiUseTerms,
                    'o4ks_use_pick_up_date'             => $o4ks_use_pick_up_date,
                    'debug'                             => ''
                );

                // Raw pricing response only for the admin debug panel (o4ks_admin_debug = On).
                if (esc_attr(get_option('o4ks_admin_debug')) == 'On' && current_user_can('manage_options')) {
                    $job_field_data['o4ks_pricingquery_response'] = $o4ks_pricing_query;
                }
                wp_send_json($this->o4ks_response('success', 'Pricing Query data found.', $job_field_data));
            } else {
                $o4ks_message = 'Status: '.$o4ks_pricing_query->status.'<br>Error: '.$o4ks_pricing_query->errorString;
                wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
            }
        } else {
            $o4ks_message = 'Invalid configuration.<br>Status: '.$o4ks_handshake->status.'<br>Error: '.$o4ks_handshake->errorString;
            wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
        }
    }

    /**
     * Verify that the new date request is available for booking
     * 
     */
    function o4ks_availability_search() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            wp_send_json($this->o4ks_response('error', 'Something went wrong', ''));
        }

        //clean up the post date requested
        $o4ks_date_requested = sanitize_text_field(wp_unslash($_POST['o4ks_date_requested'] ?? ''));
        $o4ks_date_requested_formated = date_format(date_create($o4ks_date_requested), "Y-m-d");

        $o4ks_container_field_data = array();         
        $o4ks_field_errors = array();
        $o4ks_container_sizes = '<option value="">--Container Size--</option>';

        //repopulate the container size field.
        $o4ks_assets_class_header_array = array();
        if(isset($_SESSION['o4ks_ssession']['assetsClassHeaderArray']) && is_array($_SESSION['o4ks_ssession']['assetsClassHeaderArray'])) {
            $o4ks_assets_class_header_array = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['assetsClassHeaderArray']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
        }


        // Material pricing: restrict availability sizes.
        if (!empty($_SESSION['o4ks_ssession']['material_pricing_enabled'])) {
            $o4ks_raw_material_id = (isset($_POST['o4ks_material_id']) && is_scalar($_POST['o4ks_material_id']))
                ? sanitize_text_field(wp_unslash((string) $_POST['o4ks_material_id']))
                : '';

            $o4ks_material_id = ctype_digit($o4ks_raw_material_id)
                ? (int)$o4ks_raw_material_id : 0;

            $o4ks_allowed_materials = array();
            if (isset($_SESSION['o4ks_ssession']['material_options']) && is_array($_SESSION['o4ks_ssession']['material_options'])) {
                $o4ks_allowed_materials = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['material_options']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
            }

            $o4ks_material_allowed = false;

            foreach ($o4ks_allowed_materials as $o4ks_material) {
                if (is_array($o4ks_material)
                    && $o4ks_material_id > 0
                    && absint($o4ks_material['ID'] ?? 0) === $o4ks_material_id) {
                    $o4ks_material_allowed = true;
                    break;
                }
            }

            if (!$o4ks_material_allowed) {
                $o4ks_container_field_data['o4ks_container_size'] =
                    '<option value="">--Select Material First--</option>';

                $o4ks_field_errors['o4ks_container_availability'] =
                    'Please select a valid material.';

                wp_send_json($this->o4ks_response(
                    'validation_error',
                    $o4ks_field_errors,
                    $o4ks_container_field_data
                ));
            }

            $o4ks_material_sheets = $_SESSION['o4ks_ssession']['material_price_sheets'] ?? array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- price sheet objects from the backend API, stored server-side; fields are type-checked and cast where used.
            $o4ks_material_sheets = is_array($o4ks_material_sheets)
                ? $o4ks_material_sheets : array();

            $o4ks_eligible_classes = array();

            // The material's own sheets if it has any, otherwise the sheets without a material.
            $o4ks_match_material_id = $this->o4ks_material_sheet_id($o4ks_material_sheets, $o4ks_material_id);

            foreach ($o4ks_material_sheets as $o4ks_sheet) {
                if (!is_object($o4ks_sheet)
                    || (int)($o4ks_sheet->MaterialID ?? 0) !== $o4ks_match_material_id) {
                    continue;
                }

                $o4ks_asset = strtolower(sanitize_text_field(
                    (string)($o4ks_sheet->Assets[0]->AssetClass ?? '')
                ));

                $o4ks_min = $o4ks_sheet->Distance1 ?? null;
                $o4ks_max = $o4ks_sheet->Distance2 ?? null;

                if ($o4ks_asset === ''
                    || !is_numeric($o4ks_min)
                    || !is_numeric($o4ks_max)
                    || $o4ks_min > $o4ks_max) {
                    continue;
                }

                $o4ks_eligible_classes[$o4ks_asset] = true;
            }

            $o4ks_assets_class_header_array = array_values(array_filter(
                $o4ks_assets_class_header_array,
                static function($o4ks_asset) use ($o4ks_eligible_classes) {
                    return isset(
                        $o4ks_eligible_classes[strtolower((string)$o4ks_asset)]
                    );
                }
            ));

            // Eligible sizes for the availability table; included in both
            // success and unavailable-date responses.
            $o4ks_container_field_data['o4ks_material_sizes'] =
                $o4ks_assets_class_header_array;
        }

        //do not allow a date earlier than the calculated earliest booking date
        if(!$this->o4ks_validate_earliest_booking_date($o4ks_date_requested_formated)) {
            $o4ks_container_field_data['o4ks_container_size'] = $o4ks_container_sizes;
            $o4ks_field_errors['o4ks_container_availability'] = 'No booking available on the date selected. Please refer to the availability table.';
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, $o4ks_container_field_data));
        }        

        //gather data
        $o4ks_availability_table = array();
        if(isset($_SESSION['o4ks_ssession']['availability_table']) && is_array($_SESSION['o4ks_ssession']['availability_table'])) {
            $o4ks_availability_table = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['availability_table']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
        }

        $o4ks_availability_table_result = $this->o4ks_server_calls->o4ks_search_availability_table($o4ks_availability_table['o4ks_rows'], $o4ks_date_requested_formated); //o4ks_search_availability_table() sanitizes values

        //is the container available on the date requested
        if (is_array($o4ks_availability_table_result) && empty($o4ks_availability_table_result)) {
            $o4ks_container_field_data['o4ks_container_size'] = $o4ks_container_sizes;
            $o4ks_field_errors['o4ks_container_availability'] = 'No booking available on the date selected. Please refer to the availability table.';
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, $o4ks_container_field_data));
        }

        foreach($o4ks_assets_class_header_array as $o4ks_container_size){
            $o4ks_container_sizes .='<option value="'.esc_attr($o4ks_container_size).'" '.'>'.esc_html($o4ks_container_size).'</option>';
        } 

        $o4ks_container_field_data['o4ks_container_size'] = $o4ks_container_sizes;
        wp_send_json($this->o4ks_response('success', 'Container data found.', $o4ks_container_field_data));
    }

    /**
     * Verify earliest booking date against date requested       
     *
     */
    function o4ks_validate_earliest_booking_date($o4ks_date_requested) {
        $o4ks_date_requested = sanitize_text_field($o4ks_date_requested);
        $o4ks_earliest_booking_date = isset($_SESSION['o4ks_ssession']['earliest_booking_date']) ? sanitize_text_field($_SESSION['o4ks_ssession']['earliest_booking_date'] ?? '') : '';

        $o4ks_date_requested_timestamp = strtotime($o4ks_date_requested);
        $o4ks_earliest_booking_timestamp = strtotime($o4ks_earliest_booking_date);

        //fail closed if either date is invalid or missing
        if ($o4ks_date_requested_timestamp === false || $o4ks_earliest_booking_timestamp === false) {
             return false;
        }

        return $o4ks_date_requested_timestamp >= $o4ks_earliest_booking_timestamp;
    }

    /**
     * Gather information about the job and select the most
     * optimum price sheet if any.
     * 
     */
    function o4ks_about_job() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            $o4ks_message = 'Something went wrong';
            wp_send_json($this->o4ks_response('error', esc_html($o4ks_message), ''));
        }

        // Invalidate the previous quote before recalculating.
        unset(
            $_SESSION['o4ks_ssession']['priceSheetID'],
            $_SESSION['o4ks_ssession']['quote_token'],
            $_SESSION['o4ks_ssession']['selected_material_id']
        );

        //any errors
        $o4ks_field_errors            = array();
        $o4ks_service_type            = sanitize_text_field(wp_unslash($_POST['o4ks_service_type'] ?? ''));
        $o4ks_container_size          = sanitize_text_field(wp_unslash($_POST['o4ks_container_size'] ?? ''));
        $o4ks_job_address             = sanitize_text_field($_SESSION['o4ks_ssession']['job_address'] ?? '');
        $o4ks_job_city                = sanitize_text_field($_SESSION['o4ks_ssession']['job_city'] ?? '');
        $o4ks_job_state               = sanitize_text_field($_SESSION['o4ks_ssession']['job_state'] ?? '');
        $o4ks_job_zipcode             = sanitize_text_field($_SESSION['o4ks_ssession']['jobZipPostal'] ?? '');
        $o4ks_date_requested          = sanitize_text_field(wp_unslash($_POST['o4ks_date_requested'] ?? ''));
        $o4ks_date_requested_formated = date_format(date_create($o4ks_date_requested), "Y-m-d");
        $o4ks_pick_up_date_formated   = null;

        if($o4ks_service_type == "") {
            $o4ks_field_errors['o4ks_service_type'] = 'Please select serivce type';
        }
        
        if($o4ks_container_size == "") {
            $o4ks_field_errors['o4ks_container_size'] = 'Please select container size';
        }
        
        if($o4ks_date_requested == "") {
            $o4ks_field_errors['o4ks_date_requested'] = 'Please enter job request date';
        }

        //do not allow a date earlier than the calculated earliest booking date
        if(!$this->o4ks_validate_earliest_booking_date($o4ks_date_requested_formated)) {
            $o4ks_field_errors['o4ks_date_requested'] = 'No booking available on the date selected. Please refer to the availability table.';
        }

        if(isset($_POST['o4ks_pick_up_date'])) {
            $o4ks_pick_up_date  = sanitize_text_field(wp_unslash($_POST['o4ks_pick_up_date'] ?? ''));
            if($o4ks_pick_up_date == "") {
                $o4ks_field_errors['o4ks_pick_up_date'] = 'Please enter job pick up date';
            } else {
                $o4ks_pick_up_date_formated = date_format(date_create($o4ks_pick_up_date), "Y-m-d");

                if(strtotime($o4ks_date_requested_formated) > strtotime($o4ks_pick_up_date_formated)) {
                    $o4ks_field_errors['o4ks_pick_up_date'] = 'Pick up date cannot be earlier than the delivery date.';  
                }
            }
        }

        if(!empty($o4ks_field_errors)) {
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, ''));
        }

        //gather data
        $o4ks_availability_table = array();
        if(isset($_SESSION['o4ks_ssession']['availability_table']) && is_array($_SESSION['o4ks_ssession']['availability_table'])) {
            $o4ks_availability_table = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['availability_table']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
        }

        $o4ks_availability_table_result = $this->o4ks_server_calls->o4ks_search_availability_table($o4ks_availability_table['o4ks_rows'], $o4ks_date_requested_formated); //o4ks_search_availability_table() sanitizes values

        $o4ks_container_size_index = array_search($o4ks_container_size, $o4ks_availability_table['o4ks_col_headers']);
        $o4ks_containers_available = $o4ks_availability_table_result[$o4ks_container_size_index];
        $o4ks_containers_available = is_numeric($o4ks_containers_available) ? $o4ks_containers_available : "0";

        $o4ks_asset_buffer = sanitize_text_field($_SESSION['o4ks_ssession']['assetBuffer'] ?? '');
        $o4ks_asset_buffer = is_numeric($o4ks_asset_buffer) ? $o4ks_asset_buffer : "0";

        //is the container available on the date requested
        if (is_numeric($o4ks_containers_available) && ( $o4ks_containers_available <= $o4ks_asset_buffer)) {
            $o4ks_field_errors['o4ks_container_availability'] = 'This dumpster size is not available on the date selected. Please refer to the availability table.';
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, ''));
        }

        $o4ks_overall_max_distance = sanitize_text_field($_SESSION['o4ks_ssession']['overall_max_distance'] ?? '');
        $o4ks_ss_billing_country   = sanitize_text_field($_SESSION['o4ks_ssession']['billing_country'] ?? '');
        $o4ks_billing_state_list   = '<option value="">--Select Billing State--</option>';
        $o4ks_payment_state_list   = '<option value="">--Select Payment State--</option>';

        $o4ks_address   = "";
        $o4ks_handshake = $this->o4ks_server_calls->o4ks_handshake(); //o4ks_handshake() sanitizes values

        if($o4ks_handshake && $o4ks_handshake->status == '200') {
            $o4ks_states_query = $this->o4ks_server_calls->o4ks_get_states($o4ks_ss_billing_country, $o4ks_handshake->key); //o4ks_get_states() sanitizes values

            if($o4ks_states_query && $o4ks_states_query->status == '200') {
                $o4ks_states = $o4ks_states_query->stateList;

                if(is_array($o4ks_states)) {
                    foreach($o4ks_states as $o4ks_state){
                        $o4ks_billing_state_list .= '<option value="'.esc_attr($o4ks_state->state_short).'" '.'>'.esc_html($o4ks_state->state_name).'</option>';
                        $o4ks_payment_state_list .= '<option value="'.esc_attr($o4ks_state->state_short).'" '.'>'.esc_html($o4ks_state->state_name).'</option>';
                    }
                }

                $o4ks_state_full_query = $this->o4ks_server_calls->o4ks_get_state_name($o4ks_job_state, $o4ks_handshake->key); //o4ks_get_state_name() sanitizes values

                if($o4ks_state_full_query && $o4ks_state_full_query->status == '200') {
                    $o4ks_state_full = $o4ks_state_full_query->stateObject;
                    $o4ks_address = $o4ks_state_full ? $o4ks_job_address.",".$o4ks_job_city.",".sanitize_text_field($o4ks_state_full->state_name)." ".$o4ks_job_zipcode.",".sanitize_text_field($o4ks_ss_billing_country) : "";
                } else {
                    $o4ks_message = 'Status: '.$o4ks_state_full_query->status.'<br>Error: '.$o4ks_state_full_query->errorString;
                    wp_send_json($this->o4ks_response('error', $o4ks_message, '')); 
                }
            } else {
                $o4ks_message = 'Status: '.$o4ks_states_query->status.'<br>Error: '.$o4ks_states_query->errorString;
                wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
            }
        } else {
            $o4ks_message = 'Status: '.$o4ks_handshake->status.'<br>Error: '.$o4ks_handshake->errorString;
            wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
        }

        $o4ks_lat_long_query = $this->o4ks_server_calls->o4ks_get_latitude_longitude($o4ks_address); //o4ks_get_latitude_longitude() sanitizes values

        //any errors
        if(isset($o4ks_lat_long_query['o4ks_error_message'])) {
            $o4ks_field_errors['o4ks_street_address'] = $o4ks_lat_long_query['o4ks_error_message'];
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, ''));
        }

        $o4ks_multiple_map_centers = array();
        if(isset($_SESSION['o4ks_ssession']['multiple_map_centers']) && is_array($_SESSION['o4ks_ssession']['multiple_map_centers'])) {
            $o4ks_multiple_map_centers = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['multiple_map_centers']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
        }

        if(empty($o4ks_multiple_map_centers)) {
            wp_send_json($this->o4ks_response('error', 'No valid map center', ''));
        }

        $o4ks_assets_array = array();
        if(isset($_SESSION['o4ks_ssession']['assetsClassArray']) && is_array($_SESSION['o4ks_ssession']['assetsClassArray'])) {
            $o4ks_assets_array = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['assetsClassArray']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
        }

        $o4ks_asset_lookup_size = strtolower($o4ks_container_size);

        // Material pricing: validate selection and build eligible sheets.
        if (!empty($_SESSION['o4ks_ssession']['material_pricing_enabled'])) {
            $o4ks_posted_material = (isset($_POST['o4ks_material_id']) && is_scalar($_POST['o4ks_material_id']))
                ? sanitize_text_field(wp_unslash((string) $_POST['o4ks_material_id']))
                : '';

            $o4ks_material_id = ctype_digit($o4ks_posted_material)
                ? (int)$o4ks_posted_material : 0;

            $o4ks_allowed_materials = array();
            if (isset($_SESSION['o4ks_ssession']['material_options']) && is_array($_SESSION['o4ks_ssession']['material_options'])) {
                $o4ks_allowed_materials = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['material_options']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
            }

            $o4ks_material_allowed = false;

            foreach ($o4ks_allowed_materials as $o4ks_material) {
                if (is_array($o4ks_material)
                    && $o4ks_material_id > 0
                    && absint($o4ks_material['ID'] ?? 0) === $o4ks_material_id) {
                    $o4ks_material_allowed = true;
                    break;
                }
            }

            if (!$o4ks_material_allowed) {
                $o4ks_field_errors['o4ks_material_id'] = 'Please select a valid material.';
                wp_send_json($this->o4ks_response(
                    'validation_error', $o4ks_field_errors, ''
                ));
            }

            $o4ks_material_sheets = $_SESSION['o4ks_ssession']['material_price_sheets'] ?? array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- price sheet objects from the backend API, stored server-side; fields are type-checked and cast where used.
            $o4ks_material_sheets = is_array($o4ks_material_sheets)
                ? $o4ks_material_sheets : array();

            // Replace the legacy grouping only when the feature is enabled.
            $o4ks_assets_array = array();

            $o4ks_fields = array(
                'o4ks_price_sheet_id' => 'ID',
                'o4ks_total_amount' => 'Total',
                'o4ks_sub_total' => 'SubTotal',
                'o4ks_taxes' => 'Taxes',
                'o4ks_days' => 'Days',
                'o4ks_days_price' => 'DaysPrice',
                'o4ks_units_included' => 'UnitsIncluded',
                'o4ks_unit' => 'Unit',
                'o4ks_excess_units' => 'ExcessUnits',
                'o4ks_distance1' => 'Distance1',
                'o4ks_distance2' => 'Distance2'
            );

            // The material's own sheets if it has any, otherwise the sheets without a material.
            $o4ks_match_material_id = $this->o4ks_material_sheet_id($o4ks_material_sheets, $o4ks_material_id);

            foreach ($o4ks_material_sheets as $o4ks_sheet) {
                if (!is_object($o4ks_sheet)
                    || (int)($o4ks_sheet->MaterialID ?? 0) !== $o4ks_match_material_id) {
                    continue;
                }

                $o4ks_asset = strtolower(sanitize_text_field(
                    (string)($o4ks_sheet->Assets[0]->AssetClass ?? '')
                ));

                $o4ks_min = $o4ks_sheet->Distance1 ?? null;
                $o4ks_max = $o4ks_sheet->Distance2 ?? null;

                if ($o4ks_asset === ''
                    || !is_numeric($o4ks_min)
                    || !is_numeric($o4ks_max)
                    || $o4ks_min > $o4ks_max) {
                    continue;
                }

                // Preserve the original first-match grouping behavior
                // within the selected material.
                if (isset($o4ks_assets_array[$o4ks_asset][$o4ks_min][$o4ks_max])) {
                    continue;
                }

                $o4ks_entry = array();

                foreach ($o4ks_fields as $o4ks_field => $o4ks_source) {
                    $o4ks_entry[$o4ks_field] = sanitize_text_field(
                        (string)($o4ks_sheet->$o4ks_source ?? '')
                    );
                }

                $o4ks_assets_array[$o4ks_asset][$o4ks_min][$o4ks_max] = $o4ks_entry;
            }

            if (!isset($o4ks_assets_array[$o4ks_asset_lookup_size])) {
                $o4ks_field_errors['o4ks_container_size'] =
                    'No eligible container size for the selected material.';

                wp_send_json($this->o4ks_response(
                    'validation_error', $o4ks_field_errors, ''
                ));
            }
        }

        $o4ks_lat  = $o4ks_lat_long_query['o4ks_lat'];
        $o4ks_long = $o4ks_lat_long_query['o4ks_long'];
        $o4ks_lat  = is_numeric($o4ks_lat) && $o4ks_lat >= -90 && $o4ks_lat <= 90 ? $o4ks_lat : "0";
        $o4ks_long = is_numeric($o4ks_long) && $o4ks_long >= -180 && $o4ks_long <= 180 ? $o4ks_long : "0";

        $o4ks_ps_failed_messages = array();
        $o4ks_multiple_map_centers_price_sheet = null;

        //add errors to the error messages array
        $o4ks_push_errors = function($o4ks_arg_code) use(&$o4ks_ps_failed_messages) {
            if(is_array($o4ks_ps_failed_messages) && !in_array($o4ks_arg_code, $o4ks_ps_failed_messages)) {
                array_push($o4ks_ps_failed_messages, $o4ks_arg_code);
            }
        };

        foreach($o4ks_multiple_map_centers as $o4ks_multiple_map_centers_object) {
            $o4ks_ss_map_center_lat = $o4ks_multiple_map_centers_object->Latitude;
            $o4ks_ss_map_center_lng = $o4ks_multiple_map_centers_object->Longitude;
            $o4ks_ss_map_center_lat = is_numeric($o4ks_ss_map_center_lat) && $o4ks_ss_map_center_lat >= -90 && $o4ks_ss_map_center_lat <= 90 ? $o4ks_ss_map_center_lat : "0";
            $o4ks_ss_map_center_lng = is_numeric($o4ks_ss_map_center_lng) && $o4ks_ss_map_center_lng >= -180 && $o4ks_ss_map_center_lng <= 180 ? $o4ks_ss_map_center_lng : "0";

            $o4ks_matrix_api_check = function() use($o4ks_lat, $o4ks_long, $o4ks_ss_map_center_lat, $o4ks_ss_map_center_lng) {
                $o4ks_response_query = $this->o4ks_server_calls->o4ks_get_driving_distance($o4ks_lat, $o4ks_long, $o4ks_ss_map_center_lat, $o4ks_ss_map_center_lng); //o4ks_get_driving_distance() sanitizes values
                if(!isset($o4ks_response_query['o4ks_error_message'])) {
                    update_option('o4ks_distance_api', 'Matrix API'); // writes only when the value changes
                } else {
                    delete_option('o4ks_distance_api');
                }
                return $o4ks_response_query;
            };

            $o4ks_routes_api_check = function() use($o4ks_lat, $o4ks_long, $o4ks_ss_map_center_lat, $o4ks_ss_map_center_lng) {
                $o4ks_response_query = $this->o4ks_server_calls->o4ks_get_driving_distance_routes_api($o4ks_lat, $o4ks_long, $o4ks_ss_map_center_lat, $o4ks_ss_map_center_lng); //o4ks_get_driving_distance_routes_api() sanitizes values     
                if(!(sanitize_text_field(get_option('o4ks_distance_api')) == 'Routes API')) {
                    delete_option('o4ks_distance_api'); #remove
                    if(!isset($o4ks_response_query['o4ks_error_message'])) {
                        add_option('o4ks_distance_api', 'Routes API');
                    }
                }
                return $o4ks_response_query;
            };

            $o4ks_both_api_check = function() use($o4ks_matrix_api_check, $o4ks_routes_api_check) {
                $o4ks_response_query = $o4ks_matrix_api_check();
                if(isset($o4ks_response_query['o4ks_error_message'])) {
                    $o4ks_response_query = $o4ks_routes_api_check();
                }
                return $o4ks_response_query;    
            };

            $o4ks_get_distance_query = function() use($o4ks_both_api_check, $o4ks_routes_api_check) {
                if(!get_option('o4ks_distance_api') || sanitize_text_field(get_option('o4ks_distance_api')) == 'Matrix API') {
                    $o4ks_response_query = $o4ks_both_api_check();
                } elseif(sanitize_text_field(get_option('o4ks_distance_api')) == 'Routes API') {
                    $o4ks_response_query = $o4ks_routes_api_check();
                }
                return $o4ks_response_query;
            };

            $o4ks_driving_distance_query = $o4ks_get_distance_query();

            if(isset($o4ks_driving_distance_query['o4ks_error_message'])) {
                $o4ks_push_errors('400');
                continue;
            }

            $o4ks_drv_distance_clean = sanitize_text_field($o4ks_driving_distance_query['o4ks_distance']);
            $o4ks_drv_distance       = sanitize_text_field(str_replace(array("km", "mi", ","), "", $o4ks_driving_distance_query['o4ks_distance']));
            
            //we need a numeric values
            if(!is_numeric($o4ks_drv_distance)) {
                $o4ks_push_errors('401');
                continue;
            }

            //max distance; has to be bigger than 0 to be evaluated
            if(is_numeric($o4ks_overall_max_distance) && $o4ks_overall_max_distance > 0 && $o4ks_overall_max_distance < $o4ks_drv_distance) {
                $o4ks_push_errors('402');
                continue;
            }

            if(isset($o4ks_multiple_map_centers_price_sheet) && is_numeric($o4ks_multiple_map_centers_price_sheet['o4ks_drv_distance'])) {
                //dont settle for a bigger distance
                if($o4ks_drv_distance >= $o4ks_multiple_map_centers_price_sheet['o4ks_drv_distance']) {
                    continue;
                }
            }
 
            unset($o4ks_single_price_sheet); //reset for this map center

            foreach($o4ks_assets_array as $o4ks_assets => $o4ks_assets_value) {
                if(!is_array($o4ks_assets_value)) { continue; }
                if($o4ks_asset_lookup_size != $o4ks_assets) { continue; };

                foreach($o4ks_assets_value as $o4ks_min_distance => $o4ks_min_distance_value) {
                    if(!is_numeric($o4ks_min_distance)) { 
                        $o4ks_push_errors('403');
                        continue; 
                    }
                    if(!is_array($o4ks_min_distance_value)) { continue; }        

                    foreach($o4ks_min_distance_value as $o4ks_max_distance => $o4ks_max_distance_value) {
                        if(!is_numeric($o4ks_max_distance)) {
                            $o4ks_push_errors('403');
                            continue; 
                        }

                        //no distance price sheet ? use it and call it a day.
                        if($o4ks_min_distance == 0 && $o4ks_max_distance == 0) {
                            if(is_numeric($o4ks_max_distance_value['o4ks_distance1']) && is_numeric($o4ks_max_distance_value['o4ks_distance2'])) {
                                $o4ks_single_price_sheet = $o4ks_max_distance_value;
                                $o4ks_single_price_sheet['o4ks_drv_distance'] = $o4ks_drv_distance;
                                $o4ks_single_price_sheet['o4ks_drv_distance_clean'] = $o4ks_drv_distance_clean;
                                $o4ks_single_price_sheet['o4ks_drv_distance_mc'] = $o4ks_multiple_map_centers_object->ID;
                                break 3;
                            }
                            $o4ks_push_errors('403');
                        }

                        //is the distance within the price sheet specs
                        if($o4ks_drv_distance < $o4ks_min_distance) { 
                            $o4ks_push_errors('404');
                            continue 2; 
                        }
                        if($o4ks_drv_distance > $o4ks_max_distance) {
                            $o4ks_push_errors('404');
                            continue; 
                        }

                        if(!isset($o4ks_single_price_sheet)) {
                            //these values have to be numeric, we need them for calculations
                            if(is_numeric($o4ks_max_distance_value['o4ks_distance1']) && is_numeric($o4ks_max_distance_value['o4ks_distance2'])) {
                                $o4ks_single_price_sheet = $o4ks_max_distance_value;
                                $o4ks_single_price_sheet['o4ks_drv_distance'] = $o4ks_drv_distance;
                                $o4ks_single_price_sheet['o4ks_drv_distance_clean'] = $o4ks_drv_distance_clean;
                                $o4ks_single_price_sheet['o4ks_drv_distance_mc'] = $o4ks_multiple_map_centers_object->ID;
                                continue;
                            }

                            $o4ks_push_errors('403');
                            continue;     
                        }

                        //at this point we have multiple price sheets that fit all,
                        //requirements. lets refine our current price sheet selection.     
                        if($o4ks_single_price_sheet['o4ks_distance1'] > $o4ks_min_distance) {
                            if(is_numeric($o4ks_max_distance_value['o4ks_distance1']) && is_numeric($o4ks_max_distance_value['o4ks_distance2'])) {
                                $o4ks_single_price_sheet = $o4ks_max_distance_value;
                                $o4ks_single_price_sheet['o4ks_drv_distance'] = $o4ks_drv_distance;
                                $o4ks_single_price_sheet['o4ks_drv_distance_clean'] = $o4ks_drv_distance_clean;
                                $o4ks_single_price_sheet['o4ks_drv_distance_mc'] = $o4ks_multiple_map_centers_object->ID;
                                continue;
                            }

                            $o4ks_push_errors('403');
                            continue;
                        }
                        
                        //now that we have selected the smallest min distance that we could
                        //find, lets select the smallest maximum distance that we could find.
                        if($o4ks_single_price_sheet['o4ks_distance1'] == $o4ks_min_distance && $o4ks_single_price_sheet['o4ks_distance2'] > $o4ks_max_distance) {
                            if(is_numeric($o4ks_max_distance_value['o4ks_distance1']) && is_numeric($o4ks_max_distance_value['o4ks_distance2'])) {
                                $o4ks_single_price_sheet = $o4ks_max_distance_value;
                                $o4ks_single_price_sheet['o4ks_drv_distance'] = $o4ks_drv_distance;
                                $o4ks_single_price_sheet['o4ks_drv_distance_clean'] = $o4ks_drv_distance_clean;
                                $o4ks_single_price_sheet['o4ks_drv_distance_mc'] = $o4ks_multiple_map_centers_object->ID;
                                continue;
                            }

                            $o4ks_push_errors('403');
                            continue;
                        }
                    }
                }
            }

            //we are going to filter the
            //price sheet seperately per
            //center and set here if any
            if(isset($o4ks_single_price_sheet)) {
                $o4ks_multiple_map_centers_price_sheet = $o4ks_single_price_sheet; 
            }
        }

        //any price sheet.
        if(!$o4ks_multiple_map_centers_price_sheet) {
            $o4ks_failed_message_string = !empty($_SESSION['o4ks_ssession']['material_pricing_enabled'])
                ? 'Pricing is not available for this material and container size at the selected address. Please choose another option or contact our office.'
                : 'No pricing information available please contact our office.';

            if(!empty($o4ks_ps_failed_messages)) {
                $o4ks_failed_message_string .= ' Error code: ';
                $o4ks_failed_message_string .= implode(', ', $o4ks_ps_failed_messages);
            } 

            wp_send_json($this->o4ks_response('error', $o4ks_failed_message_string, ''));
        }

        $o4ks_drv_distance_from_price_sheet = $o4ks_multiple_map_centers_price_sheet['o4ks_drv_distance_clean'];

        $o4ks_handshake = $this->o4ks_server_calls->o4ks_handshake(); //o4ks_handshake() sanitizes values
        if($o4ks_handshake && $o4ks_handshake->status == '200') {
            $o4ks_pick_up_date_place_hold = ($o4ks_pick_up_date_formated == null) ? $o4ks_date_requested_formated : $o4ks_pick_up_date_formated;
            $o4ks_extra_days = $this->o4ks_server_calls->o4ks_calculate_price_sheet($o4ks_handshake->key, $o4ks_multiple_map_centers_price_sheet['o4ks_price_sheet_id'], $o4ks_job_zipcode, $o4ks_container_size, $o4ks_date_requested_formated, $o4ks_pick_up_date_place_hold, $o4ks_drv_distance_from_price_sheet); //o4ks_handshake() sanitizes values

            if($o4ks_extra_days && $o4ks_extra_days->status == '200') {
                $o4ks_multiple_map_centers_price_sheet['o4ks_total_amount'] = $o4ks_extra_days->Total;
                $o4ks_multiple_map_centers_price_sheet['o4ks_sub_total']    = $o4ks_extra_days->SubTotal;
                $o4ks_multiple_map_centers_price_sheet['o4ks_taxes']        = $o4ks_extra_days->Taxes;
            } else {
                $o4ks_message = 'Status: '.$o4ks_extra_days->status.'<br>Error: '.$o4ks_extra_days->errorString;
                wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
            }
        } else {
            $o4ks_message = 'Status: '.$o4ks_handshake->status.'<br>Error: '.$o4ks_handshake->errorString;
            wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
        }

        //gather price sheet data, all the values are sanitized at the top.
        $o4ks_total_amount                  = $o4ks_multiple_map_centers_price_sheet['o4ks_total_amount'];
        $o4ks_price_sheets_sub_total        = $o4ks_multiple_map_centers_price_sheet['o4ks_sub_total'];
        $o4ks_price_sheets_taxes            = $o4ks_multiple_map_centers_price_sheet['o4ks_taxes'];
        $o4ks_price_sheets_days             = $o4ks_multiple_map_centers_price_sheet['o4ks_days'];
        $o4ks_price_sheets_days_price       = $o4ks_multiple_map_centers_price_sheet['o4ks_days_price'];
        $o4ks_price_sheets_units_included   = $o4ks_multiple_map_centers_price_sheet['o4ks_units_included'];
        $o4ks_price_sheets_unit             = $o4ks_multiple_map_centers_price_sheet['o4ks_unit'];
        $o4ks_price_sheets_excess_units     = $o4ks_multiple_map_centers_price_sheet['o4ks_excess_units'];
        $o4ks_price_sheets_id               = $o4ks_multiple_map_centers_price_sheet['o4ks_price_sheet_id'];
        $o4ks_drv_distance_from_mc          = $o4ks_multiple_map_centers_price_sheet['o4ks_drv_distance_mc'];

        //add some variables to sessions for other forms, all sanitized
        $_SESSION['o4ks_ssession']['lat']            = $o4ks_lat;
        $_SESSION['o4ks_ssession']['long']           = $o4ks_long;
        $_SESSION['o4ks_ssession']['job_distance']   = $o4ks_drv_distance_from_price_sheet;
        $_SESSION['o4ks_ssession']['date_requested'] = $o4ks_date_requested_formated;
        $_SESSION['o4ks_ssession']['service_type']   = $o4ks_service_type;
        $_SESSION['o4ks_ssession']['container_size'] = $o4ks_container_size;
        $_SESSION['o4ks_ssession']['priceSheetID']   = $o4ks_price_sheets_id;
        $_SESSION['o4ks_ssession']['priceSheetArray'] = $o4ks_multiple_map_centers_price_sheet; // shown on the Review step

        // Token that binds checkout to the browser tab that received this quote.
        $o4ks_quote_token = bin2hex(random_bytes(16));
        $_SESSION['o4ks_ssession']['quote_token'] = $o4ks_quote_token;

        // Remember the validated material for checkout.
        if (!empty($_SESSION['o4ks_ssession']['material_pricing_enabled'])) {
            $_SESSION['o4ks_ssession']['selected_material_id'] = $o4ks_material_id;
        } else {
            unset($_SESSION['o4ks_ssession']['selected_material_id']);
        }
        $_SESSION['o4ks_ssession']['map_center']     = $o4ks_drv_distance_from_mc;

        if(!($o4ks_pick_up_date_formated == null)) {
            $_SESSION['o4ks_ssession']['pick_up_date'] = $o4ks_pick_up_date_formated;
        } else {
            if(isset($_SESSION['o4ks_ssession']['pick_up_date'])) {
                unset($_SESSION['o4ks_ssession']['pick_up_date']);
            }
        }

        $o4ks_billing_field_data = array(
            'o4ks_billing_state_list'          => $o4ks_billing_state_list,
            'o4ks_payment_state_list'          => $o4ks_payment_state_list,
            'o4ks_total_amount'                => $o4ks_total_amount,
            'o4ks_price_sheets_sub_total'      => $o4ks_price_sheets_sub_total,
            'o4ks_price_sheets_taxes'          => $o4ks_price_sheets_taxes,
            'o4ks_price_sheets_days'           => $o4ks_price_sheets_days,
            'o4ks_price_sheets_days_price'     => $o4ks_price_sheets_days_price,
            'o4ks_price_sheets_units_included' => $o4ks_price_sheets_units_included,
            'o4ks_price_sheets_unit'           => $o4ks_price_sheets_unit,
            'o4ks_price_sheets_excess_units'   => $o4ks_price_sheets_excess_units,
            'o4ks_quote_token'                 => $o4ks_quote_token
        );

        wp_send_json($this->o4ks_response('success', 'Price sheet data found.', $o4ks_billing_field_data));
    }

    /**
     * Gather billing data, submit
     * the request for service.
     * 
     */
    function o4ks_place_order() {
        //security checks
        if(!check_ajax_referer('_check__ajax_100', 'o4ks_nonce')) {
            wp_send_json($this->o4ks_response('error', 'Something went wrong', ''));
        }

        $o4ks_field_errors           = array();
        $o4ks_zipcode_label          = sanitize_text_field(get_option('o4ks_zipcode_label'));
        $o4ks_zipcode_label_message  = empty($o4ks_zipcode_label) ? 'Zipcode' : $o4ks_zipcode_label;

        $o4ks_mode                   = sanitize_text_field(get_option('o4ks_mode'));
        $o4ks_user_name              = sanitize_text_field(wp_unslash($_POST['o4ks_user_name'] ?? ''));
        $o4ks_billing_address        = sanitize_text_field(wp_unslash($_POST['o4ks_billing_address'] ?? ''));
        $o4ks_billing_address_2      = sanitize_text_field(wp_unslash($_POST['o4ks_billing_address_2'] ?? ''));
        $o4ks_billing_city           = sanitize_text_field(wp_unslash($_POST['o4ks_billing_city'] ?? ''));
        $o4ks_billing_state          = sanitize_text_field(wp_unslash($_POST['o4ks_billing_state'] ?? ''));
        $o4ks_billing_zipcode        = sanitize_text_field(wp_unslash($_POST['o4ks_billing_zipcode'] ?? ''));
        $o4ks_billing_phone          = sanitize_text_field(wp_unslash($_POST['o4ks_billing_phone'] ?? ''));
        $o4ks_billing_phone          = preg_replace("/\s/", "", $o4ks_billing_phone);
        $o4ks_billing_email          = sanitize_email(wp_unslash($_POST['o4ks_billing_email'] ?? ''));
 
        $o4ks_payment_info           = esc_attr(get_option('o4ks_payment_info'));
        $o4ks_payment_first_name     = isset($_POST['o4ks_payment_first_name']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_first_name'])) : "";
        $o4ks_payment_last_name      = isset($_POST['o4ks_payment_last_name']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_last_name'])) : "";
        $o4ks_payment_address        = isset($_POST['o4ks_payment_address']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_address'])) : "";
        $o4ks_payment_address_2      = isset($_POST['o4ks_payment_address_2']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_address_2'])) : "";
        $o4ks_payment_city           = isset($_POST['o4ks_payment_city']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_city'])) : "";
        $o4ks_payment_state          = isset($_POST['o4ks_payment_state']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_state'])) : "";
        $o4ks_payment_zipcode        = isset($_POST['o4ks_payment_zipcode']) ? sanitize_text_field(wp_unslash($_POST['o4ks_payment_zipcode'])) : "";
        $o4ks_card_number            = isset($_POST['o4ks_card_number']) ? sanitize_text_field(wp_unslash($_POST['o4ks_card_number'])) : "";
        $o4ks_card_expiry_month      = isset($_POST['o4ks_card_expiry_month']) ? sanitize_text_field(wp_unslash($_POST['o4ks_card_expiry_month'])) : "";
        $o4ks_card_expiry_year       = isset($_POST['o4ks_card_expiry_year']) ? sanitize_text_field(wp_unslash($_POST['o4ks_card_expiry_year'])) : "";
        $o4ks_card_cvv               = isset($_POST['o4ks_card_cvv']) ? sanitize_text_field(wp_unslash($_POST['o4ks_card_cvv'])) : "";
        $o4ks_order_note             = isset($_POST['o4ks_order_note']) ? sanitize_text_field(wp_unslash($_POST['o4ks_order_note'])) : "";
        $o4ks_customer_terms         = isset($_POST['o4ks_customer_terms']) ? sanitize_text_field(wp_unslash($_POST['o4ks_customer_terms'])) : "";
        $o4ks_req_placement          = isset($_SESSION['o4ks_ssession']['requiredPlacement']) ? sanitize_text_field($_SESSION['o4ks_ssession']['requiredPlacement'] ?? '') : 0;
        // 1 = step 3 Next (show the Review step), 0 = Order on the Review step (place the order)
        $o4ks_review_phase           = (isset($_POST['o4ks_review_phase']) && is_scalar($_POST['o4ks_review_phase'])) ? sanitize_text_field(wp_unslash((string) $_POST['o4ks_review_phase'])) : '';

        if(!($o4ks_review_phase === '0' || $o4ks_review_phase === '1')) {
            wp_send_json($this->o4ks_response('error', 'The review phase was not confirmed.', ''));
        }

        if($o4ks_req_placement == 1 || $o4ks_req_placement == "1") {
            if($o4ks_order_note == "") {
                $o4ks_field_errors['o4ks_order_note'] = 'Please enter placement instructions';    
            }
        }

        //billing
        if($o4ks_user_name == "") {
            $o4ks_field_errors['o4ks_user_name'] = 'Please enter name';
        }

        if($o4ks_billing_address == "") {
            $o4ks_field_errors['o4ks_billing_address'] = 'Please enter address';
        }

        if($o4ks_billing_city == "") {
            $o4ks_field_errors['o4ks_billing_city'] = 'Please enter city';
        }

        if($o4ks_billing_state == "") {
            $o4ks_field_errors['o4ks_billing_state'] = 'Please enter state';
        } else if(strlen($o4ks_billing_state) != 2) {
            $o4ks_field_errors['o4ks_billing_state'] = 'Please enter valid state';
        }

        if($o4ks_billing_zipcode == "") {
            $o4ks_field_errors['o4ks_billing_zipcode'] = 'Please enter '.$o4ks_zipcode_label_message;
        }

        if($o4ks_billing_phone == "") {
            $o4ks_field_errors['o4ks_billing_phone'] = 'Please enter phone number';
        } else if(strlen($o4ks_billing_phone) != 10) {
            $o4ks_field_errors['o4ks_billing_phone'] = 'Please enter valid phone number. Must have 10 numbers.';
        } else if(preg_match('/^\d+$/', $o4ks_billing_phone) == 0) {
            $o4ks_field_errors['o4ks_billing_phone'] = 'Please enter valid phone number. Must have 10 numbers.';
        } else {
            $o4ks_pre_match = array();
            $o4ks_billing_phone_array = array();

            #extract the phone number values from the pre match.
            preg_match_all('/^(\d{3})(\d{3})(\d{4})$/', $o4ks_billing_phone, $o4ks_pre_match);
            array_push($o4ks_billing_phone_array, trim($o4ks_pre_match[1][0]));
            array_push($o4ks_billing_phone_array, trim($o4ks_pre_match[2][0]));
            array_push($o4ks_billing_phone_array, trim($o4ks_pre_match[3][0]));

            #re-make the billing phone number
            $o4ks_billing_phone = trim(implode(" ", $o4ks_billing_phone_array));
        }

        if($o4ks_billing_email == "") {
            $o4ks_field_errors['o4ks_billing_email'] = 'Please enter email address';
        } else if(!filter_var($o4ks_billing_email, FILTER_VALIDATE_EMAIL)) {
            $o4ks_field_errors['o4ks_billing_email'] = 'Please enter valid email address';
        }

        //payment
        if($o4ks_payment_info === "Show") {
            if($o4ks_payment_first_name == "") {
                $o4ks_field_errors['o4ks_payment_first_name'] = 'Please enter first name';
            }            

            if($o4ks_payment_last_name == "") {
                $o4ks_field_errors['o4ks_payment_last_name'] = 'Please enter last name';
            } 

            if($o4ks_payment_address == "") {
                $o4ks_field_errors['o4ks_payment_address'] = 'Please enter address';
            } 

            if($o4ks_payment_city == "") {
                $o4ks_field_errors['o4ks_payment_city'] = 'Please enter city';
            }

            if($o4ks_payment_state == "") {
                $o4ks_field_errors['o4ks_payment_state'] = 'Please enter state';
            } else if(strlen($o4ks_payment_state) != 2) {
                $o4ks_field_errors['o4ks_payment_state'] = 'Please enter valid state';
            }

            if($o4ks_payment_zipcode == "") {
                $o4ks_field_errors['o4ks_payment_zipcode'] = 'Please enter '.$o4ks_zipcode_label_message;
            }

            if($o4ks_card_number == "") {
                $o4ks_field_errors['o4ks_card_number'] = 'Please enter card number';
            } else if($this->o4ks_server_calls->o4ks_credit_card_number_valid($o4ks_card_number) == false) {
                $o4ks_field_errors['o4ks_card_number'] = 'Please enter valid card number';    
            }

            if($o4ks_card_expiry_month == "") {
                $o4ks_field_errors['o4ks_card_expiry_month'] = 'Please select month';
            }  

            if($o4ks_card_expiry_year == "") {
                $o4ks_field_errors['o4ks_card_expiry_year'] = 'Please select year';
            } 

            if($o4ks_card_cvv == "") {
                $o4ks_field_errors['o4ks_card_cvv'] = 'Please enter cvv';
            } else if(preg_match('/^[0-9]{3,4}$/', $o4ks_card_cvv) == 0) {
                $o4ks_field_errors['o4ks_card_cvv'] = 'Please enter valid cvv';
            }
        }

        if(!empty($o4ks_field_errors)) {
            wp_send_json($this->o4ks_response('validation_error', $o4ks_field_errors, ''));
        }

        // Review step: show what will be ordered, from the quote this tab holds.
        if($o4ks_review_phase === '1') {
            if(!$this->o4ks_quote_token_valid()) {
                wp_send_json($this->o4ks_response('error', 'Your quote changed in another window. Please request pricing again.', ''));
            }

            $o4ks_review_selected_price_sheet = array();
            if(isset($_SESSION['o4ks_ssession']['priceSheetArray']) && is_array($_SESSION['o4ks_ssession']['priceSheetArray'])) {
                $o4ks_review_selected_price_sheet = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['priceSheetArray']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
            }

            if(empty($o4ks_review_selected_price_sheet)) {
                wp_send_json($this->o4ks_response('error', 'No valid price quote is available. Please request pricing again.', ''));
            }

            // Last 4 digits and expiry only; the CVV is never shown back.
            $o4ks_review_ccard  = "xxxx-xxxx-xxxx-".substr($o4ks_card_number, -4);
            $o4ks_review_ccard .= " EXP: ".$o4ks_card_expiry_month."/".$o4ks_card_expiry_year;

            $o4ks_review_data = array(
                'o4ks_review_phase'                       => $o4ks_review_phase,
                'o4ks_review_job_address'                 => sanitize_text_field($_SESSION['o4ks_ssession']['job_address'] ?? ''),
                'o4ks_review_job_city'                    => sanitize_text_field($_SESSION['o4ks_ssession']['job_city'] ?? ''),
                'o4ks_review_job_state'                   => sanitize_text_field($_SESSION['o4ks_ssession']['job_state'] ?? ''),
                'o4ks_review_job_zipcode'                 => sanitize_text_field($_SESSION['o4ks_ssession']['jobZipPostal'] ?? ''),
                'o4ks_review_container_size'              => sanitize_text_field($_SESSION['o4ks_ssession']['container_size'] ?? ''),
                'o4ks_review_date_requested'              => sanitize_text_field($_SESSION['o4ks_ssession']['date_requested'] ?? ''),
                'o4ks_review_total_amount'                => $o4ks_review_selected_price_sheet['o4ks_total_amount'] ?? '',
                'o4ks_review_price_sheets_sub_total'      => $o4ks_review_selected_price_sheet['o4ks_sub_total'] ?? '',
                'o4ks_review_price_sheets_taxes'          => $o4ks_review_selected_price_sheet['o4ks_taxes'] ?? '',
                'o4ks_review_price_sheets_days'           => $o4ks_review_selected_price_sheet['o4ks_days'] ?? '',
                'o4ks_review_price_sheets_days_price'     => $o4ks_review_selected_price_sheet['o4ks_days_price'] ?? '',
                'o4ks_review_price_sheets_units_included' => $o4ks_review_selected_price_sheet['o4ks_units_included'] ?? '',
                'o4ks_review_price_sheets_unit'           => $o4ks_review_selected_price_sheet['o4ks_unit'] ?? '',
                'o4ks_review_price_sheets_excess_units'   => $o4ks_review_selected_price_sheet['o4ks_excess_units'] ?? '',
                'o4ks_review_billing_address'             => $o4ks_billing_address,
                'o4ks_review_billing_address_2'           => $o4ks_billing_address_2,
                'o4ks_review_billing_city'                => $o4ks_billing_city,
                'o4ks_review_billing_state'               => $o4ks_billing_state,
                'o4ks_review_billing_zipcode'             => $o4ks_billing_zipcode,
                'o4ks_review_billing_phone'               => $o4ks_billing_phone,
                'o4ks_review_billing_email'               => $o4ks_billing_email,
                'o4ks_review_user_name'                   => $o4ks_user_name,
                'o4ks_review_payment_address'             => $o4ks_payment_address,
                'o4ks_review_payment_address_2'           => $o4ks_payment_address_2,
                'o4ks_review_payment_city'                => $o4ks_payment_city,
                'o4ks_review_payment_state'               => $o4ks_payment_state,
                'o4ks_review_payment_zipcode'             => $o4ks_payment_zipcode,
                'o4ks_review_payment_name'                => $o4ks_payment_first_name." ".$o4ks_payment_last_name,
                'o4ks_review_placement'                   => $o4ks_order_note,
                'o4ks_review_ccard'                       => $o4ks_review_ccard
            );

            if(isset($_SESSION['o4ks_ssession']['pick_up_date'])) {
                $o4ks_review_data['o4ks_review_pick_up_date'] = sanitize_text_field($_SESSION['o4ks_ssession']['pick_up_date'] ?? '');
            }

            wp_send_json($this->o4ks_response('success', 'review phase', $o4ks_review_data));
        }

        //make a service request
        $o4ks_handshake = $this->o4ks_server_calls->o4ks_handshake(); //o4ks_handshake() sanitizes values
 
        if($o4ks_handshake && $o4ks_handshake->status == '200') {
            $o4ks_job_address        = sanitize_text_field($_SESSION['o4ks_ssession']['job_address'] ?? '');
            $o4ks_job_city           = sanitize_text_field($_SESSION['o4ks_ssession']['job_city'] ?? '');
            $o4ks_job_state          = sanitize_text_field($_SESSION['o4ks_ssession']['job_state'] ?? '');
            $o4ks_job_zipcode        = sanitize_text_field($_SESSION['o4ks_ssession']['jobZipPostal'] ?? '');
            $o4ks_ss_billing_country = sanitize_text_field($_SESSION['o4ks_ssession']['billing_country'] ?? '');
            $o4ks_lat                = sanitize_text_field($_SESSION['o4ks_ssession']['lat'] ?? '');
            $o4ks_long               = sanitize_text_field($_SESSION['o4ks_ssession']['long'] ?? '');
            $o4ks_drv_distance       = sanitize_text_field($_SESSION['o4ks_ssession']['job_distance'] ?? '');
            $o4ks_map_center         = sanitize_text_field($_SESSION['o4ks_ssession']['map_center'] ?? '');
            $o4ks_date_requested     = sanitize_text_field($_SESSION['o4ks_ssession']['date_requested'] ?? '');

            //final server-side validation of earliest booking date
            if(!$this->o4ks_validate_earliest_booking_date($o4ks_date_requested)) {
                wp_send_json($this->o4ks_response('error', 'No booking available on the date selected. Please refer to the availability table.', ''));
            }        

            $o4ks_service_type       = sanitize_text_field($_SESSION['o4ks_ssession']['service_type'] ?? '');
            $o4ks_container_size     = sanitize_text_field($_SESSION['o4ks_ssession']['container_size'] ?? '');
            // Require a valid server-side quote before checkout.
            if (!isset($_SESSION['o4ks_ssession']['priceSheetID'])
                || !is_scalar($_SESSION['o4ks_ssession']['priceSheetID'])
                || !ctype_digit((string)$_SESSION['o4ks_ssession']['priceSheetID']) // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- validation only: must be digits, then cast to int.
                || (int)$_SESSION['o4ks_ssession']['priceSheetID'] <= 0) {
                wp_send_json($this->o4ks_response(
                    'error',
                    'No valid price quote is available. Please request pricing again.',
                    ''
                ));
            }

            $o4ks_price_sheet_id     = sanitize_text_field($_SESSION['o4ks_ssession']['priceSheetID'] ?? '');

            // Reject checkout if this tab is not holding the current quote
            // (another tab quoted since, or the quote was cleared).
            $o4ks_posted_quote_token  = (isset($_POST['o4ks_quote_token']) && is_scalar($_POST['o4ks_quote_token'])) ? sanitize_text_field(wp_unslash((string) $_POST['o4ks_quote_token'])) : '';
            $o4ks_session_quote_token = (isset($_SESSION['o4ks_ssession']['quote_token']) && is_scalar($_SESSION['o4ks_ssession']['quote_token'])) ? sanitize_text_field((string)$_SESSION['o4ks_ssession']['quote_token']) : '';
            if ($o4ks_session_quote_token === '' || $o4ks_posted_quote_token === '' || hash_equals($o4ks_session_quote_token, $o4ks_posted_quote_token) === false) {
                wp_send_json($this->o4ks_response(
                    'error',
                    'Your quote changed in another window. Please request pricing again.',
                    ''
                ));
            }

            // Verify material and price sheet before final checkout.
            if (!empty($_SESSION['o4ks_ssession']['material_pricing_enabled'])) {
                $o4ks_selected_material_id = absint(
                    $_SESSION['o4ks_ssession']['selected_material_id'] ?? 0
                );
                $o4ks_quoted_sheet_id = absint($o4ks_price_sheet_id);

                $o4ks_allowed_materials = array();
                if (isset($_SESSION['o4ks_ssession']['material_options']) && is_array($_SESSION['o4ks_ssession']['material_options'])) {
                    $o4ks_allowed_materials = $this->o4ks_sanitize_array_values($_SESSION['o4ks_ssession']['material_options']); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- o4ks_sanitize_array_values() sanitizes values
                }
                $o4ks_material_sheets = $_SESSION['o4ks_ssession']['material_price_sheets'] ?? array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- price sheet objects from the backend API, stored server-side; fields are type-checked and cast where used.

                $o4ks_valid_material = false;

                if ($o4ks_selected_material_id > 0 && is_array($o4ks_allowed_materials)) {
                    foreach ($o4ks_allowed_materials as $o4ks_material) {
                        if (is_array($o4ks_material)
                            && absint($o4ks_material['ID'] ?? 0) === $o4ks_selected_material_id) {
                            $o4ks_valid_material = true;
                            break;
                        }
                    }
                }

                // The material's own sheets if it has any, otherwise the sheets without a material.
                $o4ks_expected_material_id = $this->o4ks_material_sheet_id($o4ks_material_sheets, $o4ks_selected_material_id);

                $o4ks_valid_quote = false;

                if ($o4ks_valid_material && $o4ks_quoted_sheet_id > 0 && is_array($o4ks_material_sheets)) {
                    foreach ($o4ks_material_sheets as $o4ks_sheet) {
                        if (!is_object($o4ks_sheet)) {
                            continue;
                        }

                        $o4ks_sheet_id = absint($o4ks_sheet->ID ?? 0);
                        $o4ks_sheet_material_id = absint($o4ks_sheet->MaterialID ?? 0);
                        $o4ks_sheet_size = sanitize_text_field(
                            (string)($o4ks_sheet->Assets[0]->AssetClass ?? '')
                        );

                        if ($o4ks_sheet_id === $o4ks_quoted_sheet_id
                            && $o4ks_sheet_material_id === $o4ks_expected_material_id
                            && strcasecmp($o4ks_sheet_size, $o4ks_container_size) === 0) {
                            $o4ks_valid_quote = true;
                            break;
                        }
                    }
                }

                if (!$o4ks_valid_quote) {
                    wp_send_json($this->o4ks_response(
                        'error',
                        'The selected material or price sheet is invalid. Please request pricing again.',
                        ''
                    ));
                }
            }

            $o4ks_user_order_data = array(
                'key'              => $o4ks_handshake->key,
                'name'             => $o4ks_user_name,
                'billingAddress1'  => $o4ks_billing_address,
                'billingAddress2'  => $o4ks_billing_address_2,
                'billingCity'      => $o4ks_billing_city,
                'billingStateProv' => $o4ks_billing_state,
                'billingZipPostal' => $o4ks_billing_zipcode,
                'billingContry'    => $o4ks_ss_billing_country,
                'billingPhone'     => $o4ks_billing_phone,
                'billingEmail'     => $o4ks_billing_email,
                'jobAddress'       => $o4ks_job_address,
                'jobCity'          => $o4ks_job_city,
                'jobStateProv'     => $o4ks_job_state,
                'jobZipPostal'     => $o4ks_job_zipcode,
                'jobLatitude'      => $o4ks_lat,
                'jobLongitude'     => $o4ks_long,
                'distanceByRoad'   => $o4ks_drv_distance,
                'mapCenter'        => $o4ks_map_center,
                'dateRequested'    => $o4ks_date_requested,
                'serviceType'      => $o4ks_service_type,
                'assetClass'       => $o4ks_container_size,
                'priceSheetID'     => $o4ks_price_sheet_id,
                'note'             => $o4ks_order_note,
                'mode'             => $o4ks_mode,
                'customer_terms'   => $o4ks_customer_terms
            );

            if(isset($_SESSION['o4ks_ssession']['pick_up_date'])) {
                $o4ks_user_order_data['pickUpDate'] = sanitize_text_field($_SESSION['o4ks_ssession']['pick_up_date'] ?? '');  
            }

            // Material-Based Pricing: the picked material goes on the work order,
            // also when the price sheet is a fallback sheet without a material.
            if (!empty($_SESSION['o4ks_ssession']['material_pricing_enabled'])) {
                $o4ks_user_order_data['materialID'] = absint($_SESSION['o4ks_ssession']['selected_material_id'] ?? 0);
            }

            $o4ks_user_card_data = array();

            if($o4ks_payment_info === "Show") {
                $o4ks_user_card_data['ccardFName']            = $o4ks_payment_first_name;
                $o4ks_user_card_data['ccardLName']            = $o4ks_payment_last_name;
                $o4ks_user_card_data['ccardBillingAddress1']  = $o4ks_payment_address;
                $o4ks_user_card_data['ccardBillingAddress2']  = $o4ks_payment_address_2;
                $o4ks_user_card_data['ccardBillingCity']      = $o4ks_payment_city;
                $o4ks_user_card_data['ccardBillingStateProv'] = $o4ks_payment_state;
                $o4ks_user_card_data['ccardBillingZipPostal'] = $o4ks_payment_zipcode;
                $o4ks_user_card_data['ccardNumber']           = $o4ks_card_number;
                $o4ks_user_card_data['ccardExp']              = $o4ks_card_expiry_month.$o4ks_card_expiry_year;
                $o4ks_user_card_data['ccardCVV']              = $o4ks_card_cvv;
            }

            if(!empty($o4ks_user_card_data)) {
                $o4ks_user_order_data = array_merge($o4ks_user_order_data, $o4ks_user_card_data); 
            } 

            //final step
            // Retry after a declined card: reuse the customer Oaks Dumpster kept for follow-up.
            if (isset($_SESSION['o4ks_ssession']['retry_customer_id'], $_SESSION['o4ks_ssession']['retry_jobsite_id'])) {
                $o4ks_user_order_data['retryCustomerID'] = absint($_SESSION['o4ks_ssession']['retry_customer_id']);
                $o4ks_user_order_data['retryJobSiteID']  = absint($_SESSION['o4ks_ssession']['retry_jobsite_id']);
            }

            $o4ks_place_order_query = $this->o4ks_server_calls->o4ks_place_order($o4ks_user_order_data); //o4ks_place_order() sanitizes values

            // No reply, or a reply that is not JSON (timeout, connection error, server
            // error page): the order may or may not have been placed. Do not invite a
            // second attempt that could charge the card twice.
            if (!is_object($o4ks_place_order_query) || in_array((string)($o4ks_place_order_query->status ?? ''), array('599', '511'), true)) {
                wp_send_json($this->o4ks_response(
                    'error',
                    'We could not confirm your order. Please do not submit it again; contact our office to check whether it went through.',
                    array('o4ks_order_unconfirmed' => 1)
                ));
            }

            $o4ks_message           = "";
            $o4ks_response_message  = "";
            $o4ks_error_message     = "";
            $o4ks_success_thank_you = "";
            $o4ks_test_url          = "";

            $o4ks_order_fields = array();

            if($o4ks_place_order_query->status == '200') {
                $o4ks_response_message  = "Order Placed Successfully, we will contact you soon.";
                $o4ks_success_thank_you = "Thank You";
                $o4ks_message           = 'Place order success.';
                $o4ks_order_fields["Success"] = 1;

                // The Thank You page is only used for a placed order; a failed order
                // stays on the form so the customer can go back to payment.
                $o4ks_thank_you_page = sanitize_url(get_option('o4ks_thank_you_page'));
                if(wp_http_validate_url($o4ks_thank_you_page)) {
                    $o4ks_order_fields["ThankYouPage"] = $o4ks_thank_you_page;
                }

                $o4ks_order_fields["OrderID"]      =  $o4ks_place_order_query->OrderID;
                $o4ks_order_fields["OrderDate"]    =  $o4ks_place_order_query->OrderDate;
                $o4ks_order_fields["OrderAddress"] =  $o4ks_place_order_query->OrderAddress;
                $o4ks_order_fields["OrderCity"]    =  $o4ks_place_order_query->OrderCity;
                $o4ks_order_fields["OrderState"]   =  $o4ks_place_order_query->OrderState;
                $o4ks_order_fields["OrderZip"]     =  $o4ks_place_order_query->OrderZip;
                $o4ks_order_fields["TxnID"]        =  $o4ks_place_order_query->TxnID;
                $o4ks_order_fields["TxnValue"]     =  $o4ks_place_order_query->TxnValue;
            } else {
                $o4ks_error_message = "Your order could not be completed. Please check your details and try again, or contact our office.<br>Status: ";
                if(isset($o4ks_place_order_query->status)) {
                    $o4ks_error_message .= $o4ks_place_order_query->status;
                }

                $o4ks_error_message .= '<br>Error: ';
                if(isset($o4ks_place_order_query->errorString)) {
                    $o4ks_error_message .= preg_replace('/^\s*Error:\s*/i', '', (string)$o4ks_place_order_query->errorString);
                } else {
                    $o4ks_error_message .= "M - CCard declined.";
                }
                
                $o4ks_message = 'Place order failed.';
                $o4ks_order_fields["Success"] = 0;

                // Keep the ids of the customer Oaks Dumpster held for follow-up, so a retry reuses it.
                if (isset($o4ks_place_order_query->RetryCustomerID, $o4ks_place_order_query->RetryJobSiteID)
                    && ctype_digit((string)$o4ks_place_order_query->RetryCustomerID)
                    && ctype_digit((string)$o4ks_place_order_query->RetryJobSiteID)) {
                    $_SESSION['o4ks_ssession']['retry_customer_id'] = (int)$o4ks_place_order_query->RetryCustomerID;
                    $_SESSION['o4ks_ssession']['retry_jobsite_id']  = (int)$o4ks_place_order_query->RetryJobSiteID;
                }
            }

            if($o4ks_mode === "TEST") {
                $o4ks_test_url = $o4ks_place_order_query->TestURL;
            }

            $o4ks_thank_you_data = array(
                'o4ks_response_message'  => $o4ks_response_message,
                'o4ks_error_message'     => $o4ks_error_message,
                'o4ks_success_thank_you' => $o4ks_success_thank_you,
                'o4ks_order_fields'      => $o4ks_order_fields,
                'o4ks_review_phase'      => $o4ks_review_phase,
                'o4ks_test_url'          => $o4ks_test_url
            );           

            // Clear the session only after a successful order, so a failed order
            // (e.g. declined card) can be retried from the payment step.
            if ($o4ks_place_order_query->status == '200') {
                $_SESSION = array();
                session_destroy();
            }
            
            wp_send_json($this->o4ks_response('success', $o4ks_message, $o4ks_thank_you_data));
        } else {
            $o4ks_message = 'Invalid configuration.<br>Status: '.$o4ks_handshake->status.'<br>Error: '.$o4ks_handshake->errorString;
            wp_send_json($this->o4ks_response('error', $o4ks_message, ''));
        }
    }

   /**
    * True when the browser tab posted the quote token of the current quote
    * (no other tab has quoted since, and the quote was not cleared).
    */
    private function o4ks_quote_token_valid() {
        $o4ks_posted_quote_token  = (isset($_POST['o4ks_quote_token']) && is_scalar($_POST['o4ks_quote_token'])) ? sanitize_text_field(wp_unslash((string) $_POST['o4ks_quote_token'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- private helper, only called from o4ks_place_order() after its nonce check.
        $o4ks_session_quote_token = (isset($_SESSION['o4ks_ssession']['quote_token']) && is_scalar($_SESSION['o4ks_ssession']['quote_token'])) ? sanitize_text_field((string)$_SESSION['o4ks_ssession']['quote_token']) : '';
        return !($o4ks_session_quote_token === '' || $o4ks_posted_quote_token === '' || hash_equals($o4ks_session_quote_token, $o4ks_posted_quote_token) === false);
    }

   /**
    * Material-Based Pricing: which price sheets apply to a material.
    * The material's own sheets when it has any; otherwise the sheets
    * without a material (fallback). Returns the MaterialID to match:
    * the material's ID, or 0 for the fallback sheets.
    */
    private function o4ks_material_sheet_id($o4ks_material_sheets, $o4ks_material_id) {
        $o4ks_material_id = (int) $o4ks_material_id;
        if ($o4ks_material_id > 0 && is_array($o4ks_material_sheets)) {
            foreach ($o4ks_material_sheets as $o4ks_sheet) {
                if (!is_object($o4ks_sheet) || (int)($o4ks_sheet->MaterialID ?? 0) !== $o4ks_material_id) {
                    continue;
                }
                $o4ks_size = sanitize_text_field((string)($o4ks_sheet->Assets[0]->AssetClass ?? ''));
                $o4ks_min  = $o4ks_sheet->Distance1 ?? null;
                $o4ks_max  = $o4ks_sheet->Distance2 ?? null;
                if ($o4ks_size !== '' && is_numeric($o4ks_min) && is_numeric($o4ks_max) && $o4ks_min <= $o4ks_max) {
                    return $o4ks_material_id;
                }
            }
        }
        return 0;
    }

   /**
    * Sanitize array
    * 
    * @param  array $o4ks_array
    * @return sanitized array
    */
    function o4ks_sanitize_array_values($o4ks_array) {
        //if not an array dont proceed.
        if(!is_array($o4ks_array)) { return $o4ks_array; }

        foreach ($o4ks_array as $o4ks_key => &$o4ks_value) {
            if(is_array($o4ks_value)) {
                $o4ks_value = $this->o4ks_sanitize_array_values($o4ks_value);
            } else {
                if(is_object($o4ks_value)) {
                    $o4ks_value = $this->o4ks_sanitize_object_values($o4ks_value);
                } else {
                    $o4ks_value = $this->o4ks_sanitize_string_values($o4ks_value);
                }
            }
        }

        return $o4ks_array;
    }

   /**
    * Sanitize objects
    * 
    * @param  object $o4ks_object
    * @return sanitized object
    */
    function o4ks_sanitize_object_values($o4ks_object) {
        //if not an object dont proceed.
        if(!is_object($o4ks_object)) { return $o4ks_object; }

        foreach ($o4ks_object as $o4ks_key => &$o4ks_value) {
            if(is_object($o4ks_value)) {
                $o4ks_value = $this->o4ks_sanitize_object_values($o4ks_value);
            } else {
                if(is_array($o4ks_value)) {
                    $o4ks_value = $this->o4ks_sanitize_array_values($o4ks_value);
                } else {
                    $o4ks_value = $this->o4ks_sanitize_string_values($o4ks_value);
                }
            }
        }

        return $o4ks_object;
    }

   /**
    * Sanitize json
    * 
    * @param  object $o4ks_data
    * @return sanitized $o4ks_data
    */
    function o4ks_sanitize_string_values($o4ks_data) {
        $o4ks_data_temp = json_decode($o4ks_data);
        if($o4ks_data_temp && is_array($o4ks_data_temp)) {
            return $this->o4ks_sanitize_array_values($o4ks_data_temp);
        } 

        if($o4ks_data_temp && is_object($o4ks_data_temp)) {
            return $this->o4ks_sanitize_object_values($o4ks_data_temp);
        }

        if($o4ks_data == null) {
            return "";
        }

        return sanitize_text_field($o4ks_data);
    }


    /**
     * customize error
     * 
     * @return json
     */
    function o4ks_response($o4ks_status, $o4ks_message, $o4ks_data) {
        $o4ks_json = wp_json_encode(array(
            'status'  => $o4ks_status,
            'message' => $o4ks_message,
            'data'    => $o4ks_data
        ));
        return $o4ks_json;
    }
}
