<?php
/**
 * This class will handle server calls
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

use o4ks_includes\o4ks_base\O4ks_Global_Variables;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Server_Calls extends O4ks_Global_Variables {

    /**
     * This plugin's version, read from the Version header of
     * oaks-dumpster-online.php, so a release bump needs no second edit.
     */
    private function o4ks_plugin_version() {
        static $o4ks_version = null;
        if ($o4ks_version === null) {
            $o4ks_data    = get_file_data(dirname(__DIR__, 2) . '/oaks-dumpster-online.php', array('Version' => 'Version'));
            $o4ks_version = isset($o4ks_data['Version']) ? (string) $o4ks_data['Version'] : '';
        }
        return $o4ks_version;
    }

    /**
     * The site's local date and time (WordPress timezone setting). Oaks Dumpster
     * uses it to work out the earliest booking date and the cut-off on the
     * hauler's clock.
     */
    private function o4ks_local_now() {
        return current_datetime()->format('Y-m-d H:i');
    }

    /**
     * Txn Class the customer picked on step 1 (empty when the field is hidden
     * or not chosen). Sent as txnClass with pricing, the price sheet and the order.
     */
    private function o4ks_txn_class() {
        $o4ks_value = isset($_SESSION['o4ks_ssession']['txn_class']) ? sanitize_text_field($_SESSION['o4ks_ssession']['txn_class']) : '';
        return is_scalar($o4ks_value) ? sanitize_text_field((string) $o4ks_value) : '';
    }

    /**
     * Decode a wp_remote_post() result. A failed request (timeout, DNS,
     * connection refused) is a WP_Error, not an array; reading ['body']
     * from it was a fatal error. Return a status object instead.
     */
    private function o4ks_decode_response($o4ks_response) {
        if (is_wp_error($o4ks_response)) {
            return (object) array(
                'status'        => '599',
                'errorString'   => 'Could not reach the server. Please try again.',
                'error_message' => 'Could not reach the server. Please try again.'
            );
        }
        return json_decode(wp_remote_retrieve_body($o4ks_response));
    }

    /**
     * Validate user information
     * 
     * @return array
     */
    function o4ks_handshake(){
        $o4ks_username = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_password = (string) get_option('o4ks_password');

        $o4ks_user_credentials = array( 
            'command'   => 'cmdODRWebAPIHandShake',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'username'  => $o4ks_username,
            'password'  => $o4ks_password 
        );

        $o4ks_user_credentials_query_string = http_build_query($o4ks_user_credentials);
        $o4ks_response                      = wp_remote_post($this->o4ks_url, array('body' => $o4ks_user_credentials_query_string));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values
    }
    /**
     * get prices for display
     * 
     * @param string $o4ks_key
     * @param string $o4ks_delivery_date
     * @param string $o4ks_pick_up_date
     * @param string $o4ks_asset_class
     * @param string $user_zipcode
     * @return array
     */
    function o4ks_calculate_price_sheet($o4ks_key, $o4ks_price_sheets_id, $o4ks_user_zipcode, $o4ks_asset_class, $o4ks_delivery_date, $o4ks_pick_up_date, $o4ks_distance_by_road) {
        $o4ks_username         = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_key              = sanitize_text_field($o4ks_key);
        $o4ks_price_sheets_id  = sanitize_text_field($o4ks_price_sheets_id);
        $o4ks_user_zipcode     = sanitize_text_field($o4ks_user_zipcode);
        $o4ks_asset_class      = sanitize_text_field($o4ks_asset_class);
        $o4ks_delivery_date    = sanitize_text_field($o4ks_delivery_date);
        $o4ks_pick_up_date     = sanitize_text_field($o4ks_pick_up_date);
        $o4ks_distance_by_road = sanitize_text_field($o4ks_distance_by_road);

        $o4ks_user_pricingquery  = array(
            'command'        => 'cmdODRWebAPIPricingSheet',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'username'       => $o4ks_username,
            'key'            => $o4ks_key,
            'zipPostalCode'  => $o4ks_user_zipcode,
            'priceSheetID'   => $o4ks_price_sheets_id,
            'assetClass'     => $o4ks_asset_class,
            'dateRequested'  => $o4ks_delivery_date,
            'distanceByRoad' => $o4ks_distance_by_road
        ); 

        // only a pick up date the customer picked; without one Oaks Dumpster charges no extra days
        if ($o4ks_pick_up_date !== '') {
            $o4ks_user_pricingquery['pickUpDate'] = $o4ks_pick_up_date;
        }

        if ($this->o4ks_txn_class() !== '') {
            $o4ks_user_pricingquery['txnClass'] = $this->o4ks_txn_class();
        }
        $o4ks_user_pricingquery_query_string = http_build_query($o4ks_user_pricingquery);
        $o4ks_response                       = wp_remote_post($this->o4ks_url, array('body' => $o4ks_user_pricingquery_query_string, 'timeout' => 20));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response));
    }   

    /**
     * Get price sheet data
     * 
     * @param string $o4ks_key
     * @param string $user_zipcode
     * @return array
     */
    function o4ks_pricing_query($o4ks_key, $o4ks_user_zipcode) {
        $o4ks_username     = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_key          = sanitize_text_field($o4ks_key);
        $o4ks_user_zipcode = sanitize_text_field($o4ks_user_zipcode);

        $o4ks_user_pricingquery  = array(
            'command'       => 'cmdODRWebAPIPricing',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'localNow'      => $this->o4ks_local_now(),
            'username'      => $o4ks_username,
            'key'           => $o4ks_key,
            'zipPostalCode' => $o4ks_user_zipcode
        ); 

        if ($this->o4ks_txn_class() !== '') {
            $o4ks_user_pricingquery['txnClass'] = $this->o4ks_txn_class();
        }
        $o4ks_user_pricingquery_query_string = http_build_query($o4ks_user_pricingquery);
        $o4ks_response                       = wp_remote_post($this->o4ks_url, array('body' => $o4ks_user_pricingquery_query_string, 'timeout' => 20));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values
    }

    /**
     * Request service
     * 
     * @param string $o4ks_data
     * @return array
     */
    function o4ks_place_order($o4ks_data){
        if(!is_array($o4ks_data)) { return null; }
        $o4ks_data     = $this->o4ks_sanitize_array_values($o4ks_data);
        $o4ks_username = sanitize_text_field(get_option('o4ks_username'));

        $o4ks_user_placeoder = array( 
            'command'   => 'cmdODRWebAPIDirectBooking',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'localNow'      => $this->o4ks_local_now(),
            'username'  => $o4ks_username
        );

        $o4ks_user_placeoder              = array_merge($o4ks_user_placeoder, $o4ks_data);
        if ($this->o4ks_txn_class() !== '') {
            $o4ks_user_placeoder['txnClass'] = $this->o4ks_txn_class();
        }
        $o4ks_user_placeoder_query_string = http_build_query($o4ks_user_placeoder);
        $o4ks_response                    = wp_remote_post($this->o4ks_url, array('body' => $o4ks_user_placeoder_query_string, 'timeout' => 25));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values
    }

    /**
     * Validate the credit card number
     * 
     * @param string $o4ks_number
     * @return true or false
     */
    function o4ks_credit_card_number_valid($o4ks_number) {
        //Remove non-digits from the number
        $o4ks_number = preg_replace('/[^0-9]/', '', $o4ks_number);
 
        //Get the string length and parity
        $o4ks_number_length = strlen($o4ks_number);
        if($o4ks_number_length == 0){
            return false;
        }

        $o4ks_parity = $o4ks_number_length % 2;
        
        //Split up the number into sin-
        //gle digits and get the total
        $o4ks_total = 0;
        for ($i = 0; $i < $o4ks_number_length; $i++) { 
            $o4ks_digit = $o4ks_number[$i];

            //Multiply alterna-
            //te digits by two
            if ($i % 2 == $o4ks_parity) {
                $o4ks_digit *= 2;

                //If the sum is two dig- 
                //its,  add them together
                if ($o4ks_digit > 9) {
                    $o4ks_digit -= 9;
                }       
            }       
            //Sum up the digits
            $o4ks_total += $o4ks_digit;
        }

        //If the total mod 10 equ-
        //als 0, the number is valid
        return ($o4ks_total % 10 == 0) ? TRUE : FALSE;
    }

    /**
     * Request driving distance from google
     * 
     * @param string $o4ks_lat1
     * @param string $o4ks_long1
     * @param string $o4ks_lat2
     * @param string $o4ks_long2
     * @return array
     */
    function o4ks_get_driving_distance($o4ks_lat1, $o4ks_long1, $o4ks_lat2, $o4ks_long2) {
        $o4ks_lat1           = sanitize_text_field($o4ks_lat1);
        $o4ks_long1          = sanitize_text_field($o4ks_long1);
        $o4ks_lat2           = sanitize_text_field($o4ks_lat2);
        $o4ks_long2          = sanitize_text_field($o4ks_long2);
        $o4ks_country_id     = sanitize_text_field(get_option('o4ks_admin_country'));
        $o4ks_google_api_key = sanitize_text_field(get_option('o4ks_google_api_key'));

        // Server key (Settings: Server: Google API Key) for these server-side calls,
        // so the browser key can be restricted to the site's domain.
        $o4ks_google_api_key_two = sanitize_text_field(get_option('o4ks_google_api_key_two'));
        if($o4ks_google_api_key_two != "") { $o4ks_google_api_key = $o4ks_google_api_key_two; }
        $o4ks_units = ($o4ks_country_id == "Canada" ? "metric" : "imperial");

        $o4ks_url = "https://maps.googleapis.com/maps/api/distancematrix/json";

        $o4ks_url_arg = array( 
            'units'        => $o4ks_units,
            'origins'      => $o4ks_lat1.','.$o4ks_long1,
            'destinations' => $o4ks_lat2.','.$o4ks_long2,
            'mode'         => 'driving',
            'key'          => $o4ks_google_api_key
        );

        $o4ks_url_arg_query_string = http_build_query($o4ks_url_arg);
        $o4ks_url_new              = $o4ks_url."?".$o4ks_url_arg_query_string;     
        $o4ks_response             = wp_remote_post($o4ks_url_new, array('body' => $o4ks_url_arg_query_string));
        $o4ks_response             = $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values

        $o4ks_error_message = isset($o4ks_response->error_message) ? $o4ks_response->error_message : "";
                    
        if($o4ks_error_message != ""){
            return array('o4ks_error_message' => $o4ks_error_message);
        }
        
        $o4ks_dist = $o4ks_response->rows[0]->elements[0]->distance->text;
        $o4ks_time = $o4ks_response->rows[0]->elements[0]->duration->text;
                  
        if($o4ks_dist == "" || $o4ks_time == ""){
            return array('o4ks_error_message' => 'Latitude and longitude invalid.');
        }

        return array('o4ks_distance' => $o4ks_dist, 'o4ks_time' => $o4ks_time, 'o4ks_response' => $o4ks_response, 'o4ks_API' => 'Matrix API'); 
    }

    /**
     * Request driving distance from google
     * 
     * @param string $o4ks_lat1
     * @param string $o4ks_long1
     * @param string $o4ks_lat2
     * @param string $o4ks_long2
     * @return array
     */
    function o4ks_get_driving_distance_routes_api($o4ks_lat1, $o4ks_long1, $o4ks_lat2, $o4ks_long2) {
        $o4ks_lat1           = sanitize_text_field($o4ks_lat1);
        $o4ks_long1          = sanitize_text_field($o4ks_long1);
        $o4ks_lat2           = sanitize_text_field($o4ks_lat2);
        $o4ks_long2          = sanitize_text_field($o4ks_long2);
        $o4ks_country_id     = sanitize_text_field(get_option('o4ks_admin_country'));
        $o4ks_google_api_key = sanitize_text_field(get_option('o4ks_google_api_key'));

        // Server key (Settings: Server: Google API Key) for these server-side calls,
        // so the browser key can be restricted to the site's domain.
        $o4ks_google_api_key_two = sanitize_text_field(get_option('o4ks_google_api_key_two'));
        if($o4ks_google_api_key_two != "") { $o4ks_google_api_key = $o4ks_google_api_key_two; }
        $o4ks_units = ($o4ks_country_id == "Canada" ? "metric" : "imperial");

        $o4ks_url = 'https://routes.googleapis.com/distanceMatrix/v2:computeRouteMatrix';

        $o4ks_url_arg = array( 
            'origins' => array(
                array(
                    'waypoint' => array(
                        'location' => array(
                            'latLng' => array(
                                'latitude' => $o4ks_lat1,
                                'longitude' => $o4ks_long1
                            )
                        )
                    )
                )
            ),
            'destinations' => array(
                array(
                    'waypoint' => array(
                        'location' => array(
                            'latLng' => array(
                                'latitude' => $o4ks_lat2,
                                'longitude' => $o4ks_long2
                            )
                        )
                    )
                )
            ),
            'units' => $o4ks_units,
            'travelMode' => 'DRIVE'
        );

        $o4ks_response = wp_remote_post($o4ks_url, array(
            'headers' => array(
                'X-Goog-Api-Key' => $o4ks_google_api_key,
                'Content-Type' => 'application/json',
                'X-Goog-FieldMask' => 'originIndex,destinationIndex,status,condition,distanceMeters,duration,localized_values'
            ),
            'body' => json_encode($o4ks_url_arg)
        ));

        $o4ks_response = $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response));

        // Routes API errors come back as one object ({"error": {...}}), not a list.
        if (!is_array($o4ks_response)) {
            $o4ks_error_message = 'Routes API request failed.';
            if (isset($o4ks_response->error->message)) { $o4ks_error_message = $o4ks_response->error->message; }
            elseif (isset($o4ks_response->error_message)) { $o4ks_error_message = $o4ks_response->error_message; }
            return array('o4ks_error_message' => $o4ks_error_message);
        }
        $o4ks_error_message = isset($o4ks_response[0]->status->message) ? $o4ks_response[0]->status->message : "";
                    
        if($o4ks_error_message != ""){
            return array('o4ks_error_message' => $o4ks_error_message);
        }

        if(!isset($o4ks_response[0]->localizedValues)) { 
            return array('o4ks_error_message' => 'failed to get the localized values.');
        }

        $o4ks_dist = $o4ks_response[0]->localizedValues->distance->text;
        $o4ks_time = $o4ks_response[0]->localizedValues->duration->text;
           
        if($o4ks_dist == "" || $o4ks_time == ""){
            return array('o4ks_error_message' => 'Latitude and longitude invalid.');
        }

        return array('o4ks_distance' => $o4ks_dist, 'o4ks_time' => $o4ks_time, 'o4ks_response' => $o4ks_response, 'o4ks_API' => 'Routes API'); 
    }

    /**
     * Request lat lng from google
     * 
     * @param string $o4ks_address
     * @return array
     */
    function o4ks_get_latitude_longitude($o4ks_address) {
        $o4ks_address        = sanitize_text_field($o4ks_address);
        $o4ks_google_api_key = sanitize_text_field(get_option('o4ks_google_api_key'));

        // Server key (Settings: Server: Google API Key) for these server-side calls,
        // so the browser key can be restricted to the site's domain.
        $o4ks_google_api_key_two = sanitize_text_field(get_option('o4ks_google_api_key_two'));
        if($o4ks_google_api_key_two != "") { $o4ks_google_api_key = $o4ks_google_api_key_two; }

        $o4ks_url = "https://maps.google.com/maps/api/geocode/json";

        $o4ks_url_arg = array( 
            'address' => $o4ks_address,
            'key'     => $o4ks_google_api_key
        );

        $o4ks_url_arg_query_string = http_build_query($o4ks_url_arg);
        $o4ks_url_new              = $o4ks_url."?".$o4ks_url_arg_query_string;
        $o4ks_response             = wp_remote_post($o4ks_url_new, array('body' => $o4ks_url_arg_query_string));
        $o4ks_response             = $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values

        $o4ks_error_message = isset($o4ks_response->error_message) ? $o4ks_response->error_message : "";
                    
        if($o4ks_error_message != ""){
            return array('o4ks_error_message' => $o4ks_error_message);
        }
                    
        if(empty($o4ks_response->results)) {
            return array('o4ks_error_message' =>'Please enter valid address.');
        }
        
        $o4ks_formatted_address = $o4ks_response->results[0]->formatted_address;
        $o4ks_lat               = $o4ks_response->results[0]->geometry->location->lat;
        $o4ks_long              = $o4ks_response->results[0]->geometry->location->lng; 
        return array('o4ks_lat' => $o4ks_lat, 'o4ks_long' => $o4ks_long, 'o4ks_formatted_address' => $o4ks_formatted_address);
    }

    /**
     * Find date requested in availability table
     * 
     * @param array $o4ks_availability_rows
     * @param string $o4ks_date_requested
     * @var string $o4ks_v
     * @return array
     */
    function o4ks_search_availability_table($o4ks_availability_rows, $o4ks_date_requested) {
        if(!is_array($o4ks_availability_rows)) { return null; }
        $o4ks_availability_rows = $this->o4ks_sanitize_array_values($o4ks_availability_rows);
        $o4ks_date_requested    = sanitize_text_field($o4ks_date_requested);

        $o4ks_result = array();
        foreach ($o4ks_availability_rows as $o4ks_row_value) {
            if($o4ks_row_value[0] == $o4ks_date_requested) {
                $o4ks_result = $o4ks_row_value;
                break;  
            }
        }

        return $o4ks_result;
    }

    /**
     * Get a list of states
     * 
     * @param string $o4ks_country_id
     * @return string
     */
    function o4ks_get_states($o4ks_country_id, $o4ks_key) {
        $o4ks_username   = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_country_id = sanitize_text_field($o4ks_country_id);
        $o4ks_key        = sanitize_text_field($o4ks_key);

        if($o4ks_country_id == "Canada"){
             $o4ks_country_id = 'CAN';
        } else {
             $o4ks_country_id = 'USA';
        }

        $o4ks_sate_list = array( 
            'command'   => 'cmdODRWebAPIStateList',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'username'  => $o4ks_username,
            'country'   => $o4ks_country_id,
            'key'       => $o4ks_key
        );

        $o4ks_state_list_query_string = http_build_query($o4ks_sate_list);
        $o4ks_response                = wp_remote_post($this->o4ks_url, array('body' => $o4ks_state_list_query_string));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values
    }

    /**
     * Get state name
     * 
     * @param string $o4ks_state_code
     * @return string
     */
    function o4ks_get_state_name($o4ks_state_code, $o4ks_key) {
        $o4ks_username   = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_state_code = sanitize_text_field($o4ks_state_code);
        $o4ks_key        = sanitize_text_field($o4ks_key);

        $o4ks_sate_list = array( 
            'command'     => 'cmdODRWebAPIStateList',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'username'    => $o4ks_username,
            'state_short' => $o4ks_state_code,
            'key'         => $o4ks_key
        );

        $o4ks_state_list_query_string = http_build_query($o4ks_sate_list);
        $o4ks_response                = wp_remote_post($this->o4ks_url, array('body' => $o4ks_state_list_query_string));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values
    }

    /**
     * Get the list of transaction classes (Txn Class field on step 1)
     *
     * @param string $o4ks_key
     * @return object
     */
    function o4ks_get_txn_classes($o4ks_key) {
        $o4ks_username = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_key      = sanitize_text_field($o4ks_key);

        $o4ks_txn_class_list = array(
            'command'       => 'cmdODRWebAPITxnClassList',
            'pluginVersion' => $this->o4ks_plugin_version(),
            'username'      => $o4ks_username,
            'key'           => $o4ks_key
        );

        $o4ks_txn_class_query_string = http_build_query($o4ks_txn_class_list);
        $o4ks_response               = wp_remote_post($this->o4ks_url, array('body' => $o4ks_txn_class_query_string));
        return $this->o4ks_sanitize_reponse($this->o4ks_decode_response($o4ks_response)); //o4ks_sanitize_reponse() sanitizes values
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
        if($o4ks_data === null) {
            return "";
        }

        $o4ks_data_temp = json_decode($o4ks_data);
        
        if($o4ks_data_temp && is_array($o4ks_data_temp)) {
            return $this->o4ks_sanitize_array_values($o4ks_data_temp);
        } 

        if($o4ks_data_temp && is_object($o4ks_data_temp)) {
            return $this->o4ks_sanitize_object_values($o4ks_data_temp);
        }

        return sanitize_text_field($o4ks_data);
    }

    /**
     * Server calls sanitize
     * 
     * @param array/object $o4ks_data
     * @return array/object $o4ks_data
     */
    function o4ks_sanitize_reponse($o4ks_data) {
        if(is_array($o4ks_data)) {
            return $this->o4ks_sanitize_array_values($o4ks_data); 
        }

        if(is_object($o4ks_data)) {
            return $this->o4ks_sanitize_object_values($o4ks_data);
        }

        return (object) array(
            'status'      => '511',
            'errorString' => 'Failed to sanitize data'
        );
    }
}