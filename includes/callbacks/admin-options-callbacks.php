<?php
/**
 * Dynamiclly handle callbacks for 
 * the amdmin settings api class.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_callbacks;

use o4ks_includes\o4ks_base\O4ks_Global_Variables;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Admin_Options_Callbacks extends O4ks_Global_Variables {
    function o4ks_admin_options_template() { 
        if($this->o4ks_plugin_path && file_exists($this->o4ks_plugin_path.'templates/admin-options-template.php')) {      
            return require_once $this->o4ks_plugin_path.'templates/admin-options-template.php';
        }
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_username($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if($o4ks_input == ""){
            add_settings_error('o4ks_username', 'o4ks_username', __('Please enter a username', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_username'));
        }  

        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_password($o4ks_input) {
        // keep the password exactly as typed; sanitize_text_field() can change a valid one
        $o4ks_input = is_string($o4ks_input) ? $o4ks_input : '';

        //validate
        if($o4ks_input == ""){
            // Blank keeps the saved password (the field is no longer pre-filled).
            $o4ks_input = (string) get_option('o4ks_password');
            if($o4ks_input == "") {
                add_settings_error('o4ks_password', 'o4ks_password', __('Please enter a password', 'oaks-dumpster-online'), 'error');
            }
        }

        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_admin_country($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if(!($o4ks_input == "United States" || $o4ks_input == "Canada")) {
            add_settings_error('o4ks_admin_country', 'o4ks_admin_country', __('Please select a country', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_admin_country'));
        }   

        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_google_api_key($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if($o4ks_input == ""){
            add_settings_error('o4ks_google_api_key', 'o4ks_google_api_key', __('Please enter a Google API Key', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_google_api_key'));
        }   

        return $o4ks_input;
    }

    /**
     * Server: Google API Key, used for the server-side Google calls
     * (geocoding, distance). Optional; blank uses the Google API Key.
     *
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_google_api_key_two($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);
        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its not a
     * url and its not blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_thank_you_page($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if($o4ks_input != ""){
            if(!wp_http_validate_url($o4ks_input)) {
                add_settings_error('o4ks_thank_you_page', 'o4ks_thank_you_page', __('Please enter a valid url', 'oaks-dumpster-online'), 'error');
                $o4ks_input = sanitize_text_field(get_option('o4ks_thank_you_page'));
            }
        }   

        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_payment_info($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if(!($o4ks_input == "Show" || $o4ks_input == "Hide")){
            add_settings_error('o4ks_payment_info', 'o4ks_payment_info', __('Please select to show/hide payment info.', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_payment_info'));
        } 

        return $o4ks_input;
    }

    /**
     * Txn Class field on the ordering form: Hide, Show or Required.
     *
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_txn_class_mode($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if(!($o4ks_input == "Hide" || $o4ks_input == "Show" || $o4ks_input == "Required")) {
            add_settings_error('o4ks_txn_class_mode', 'o4ks_txn_class_mode', __('Txn Class must be Hide, Show or Required.', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_txn_class_mode'));
            if($o4ks_input == "") { $o4ks_input = "Hide"; }
        }

        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_mode($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        //validate
        if(!($o4ks_input == "TEST" || $o4ks_input == "LIVE")){
            add_settings_error('o4ks_mode', 'o4ks_mode', __('Please select a Test/Live mode', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_mode'));
        }  

        return $o4ks_input;
    }


    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_admin_debug($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        if(!($o4ks_input == "On" || $o4ks_input == "Off")){
            add_settings_error('o4ks_admin_debug', 'o4ks_admin_debug', __('Please select a Debug', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_admin_debug'));
        }  

        return $o4ks_input;
    }

    /**
     * Validates the the input and
     * throws an error if its blank
     * 
     * @param string $o4ks_input
     * @return string $o4ks_input
     */
    function o4ks_validate_bypass_google_validation($o4ks_input) {
        //sanitize
        $o4ks_input = sanitize_text_field($o4ks_input);

        if(!($o4ks_input == "On" || $o4ks_input == "Off")){
            add_settings_error('o4ks_google_validation_bypass', 'o4ks_google_validation_bypass', __('Bypass Google Validation must be equal to On/Off', 'oaks-dumpster-online'), 'error');
            $o4ks_input = sanitize_text_field(get_option('o4ks_google_validation_bypass'));
        }  

        return $o4ks_input;
    }
}
