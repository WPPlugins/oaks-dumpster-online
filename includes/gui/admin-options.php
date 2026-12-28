<?php
/**
 * This class will create an admin
 * setting page on the dashboard.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_gui;

use o4ks_includes\o4ks_base\O4ks_Global_Variables;
use o4ks_includes\o4ks_callbacks\O4ks_Admin_Options_Callbacks;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Admin_Options extends O4ks_Global_Variables {
    public $o4ks_admin_options_callbacks;

    function o4ks_init() {
        if(class_exists('o4ks_includes\o4ks_callbacks\O4ks_Admin_Options_Callbacks')) {
            $this->o4ks_admin_options_callbacks = new O4ks_Admin_Options_Callbacks();
            add_action('admin_menu', array($this, 'o4ks_admin_menu_page'));
            add_action('admin_init', array($this, 'o4ks_admin_options_settings'));
        }
    }

    function o4ks_admin_menu_page() {
        $o4ks_imgage_icon = '';
        if($this->o4ks_plugin_url && wp_http_validate_url($this->o4ks_plugin_url)) {
            $o4ks_imgage_icon = $this->o4ks_plugin_url.'images/icon.png';
        }

        add_menu_page('Oaks Dumpster Online', 'Oaks Dumpster', 'manage_options', 'oaks-dumpster-online', method_exists($this->o4ks_admin_options_callbacks, 'o4ks_admin_options_template') ? array($this->o4ks_admin_options_callbacks, 'o4ks_admin_options_template') : '', $o4ks_imgage_icon, 101);
    }

    function o4ks_admin_options_settings() {
        register_setting('o4ks_setting_group', 'o4ks_username', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_username')));
        register_setting('o4ks_setting_group', 'o4ks_password', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_password')));
        register_setting('o4ks_setting_group', 'o4ks_admin_country', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_admin_country')));
        register_setting('o4ks_setting_group', 'o4ks_google_api_key', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_google_api_key')));
        register_setting('o4ks_setting_group', 'o4ks_google_api_key_two', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_google_api_key_two')));
        register_setting('o4ks_setting_group', 'o4ks_payment_info', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_payment_info')));
        register_setting('o4ks_setting_group', 'o4ks_txn_class_mode', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_txn_class_mode')));
        register_setting('o4ks_setting_group', 'o4ks_mode', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_mode')));
        register_setting('o4ks_setting_group', 'o4ks_admin_debug', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_admin_debug')));
        register_setting('o4ks_setting_group', 'o4ks_zipcode_label', array('type' => 'string', 'sanitize_callback' => 'sanitize_text_field'));
        register_setting('o4ks_setting_group', 'o4ks_thank_you_page', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_thank_you_page')));
        register_setting('o4ks_setting_group', 'o4ks_page_title', array('type' => 'string', 'sanitize_callback' => 'sanitize_text_field'));
        register_setting('o4ks_setting_group', 'o4ks_google_validation_bypass', array('type' => 'string', 'sanitize_callback' => array($this->o4ks_admin_options_callbacks, 'o4ks_validate_bypass_google_validation')));
    }
}
