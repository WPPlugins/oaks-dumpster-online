<?php
/**
 * This class will load my
 * scripts and my css files.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

use o4ks_includes\o4ks_base\O4ks_Global_Variables;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Enqueue extends O4ks_Global_Variables {
    private $o4ks_front_house_assets_loaded = false;

    function o4ks_init() {
        if($this->o4ks_plugin_url && wp_http_validate_url($this->o4ks_plugin_url)) {
            add_action('admin_enqueue_scripts', array($this, 'o4ks_admin_enqueue'));
            add_action('wp_enqueue_scripts',    array($this, 'o4ks_wp_enqueue'));
            add_action('o4ks_load_front_house_assets', array($this, 'o4ks_front_house_assets'));
        }
    }

    //Admin page
    function o4ks_admin_enqueue($o4ks_hook = '') {
        // only on this plugin's own settings screen, not on every admin page
        if (strpos((string) $o4ks_hook, 'oaks-dumpster-online') === false) { return; }
        wp_enqueue_style('o4ks-admin-options-style', $this->o4ks_plugin_url.'styles/admin-options-styles.css', array(), $this->o4ks_asset_version('styles/admin-options-styles.css'));
    }

    //Front end page
    function o4ks_wp_enqueue() {
        global $post; //we need to know if the short code exist before we load scripts/css
        if(is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'oaks-dumpster-online')) {
            $this->o4ks_front_house_assets();
        }
    }

    /**
     * Front house CSS and JS. Loaded on wp_enqueue_scripts when the shortcode
     * is in the page content, and from the shortcode itself (o4ks_load_front_house_assets)
     * when it lives elsewhere: page builders, block templates, widgets.
     * Runs once per page.
     */
    function o4ks_front_house_assets() {
        if ($this->o4ks_front_house_assets_loaded) {
            return;
        }
        $this->o4ks_front_house_assets_loaded = true;

        wp_enqueue_style('o4ks-dialog-box-style',  $this->o4ks_plugin_url.'styles/dialog-box-styles.css', '', $this->o4ks_asset_version('styles/dialog-box-styles.css'), 'all');
        wp_enqueue_style('o4ks-front-house-style', $this->o4ks_plugin_url.'styles/front-house-styles.css', '', $this->o4ks_asset_version('styles/front-house-styles.css'), 'all');
        wp_enqueue_style('o4ks-jquery-ui-style',   $this->o4ks_plugin_url.'styles/jquery-ui.css', '', $this->o4ks_asset_version('styles/jquery-ui.css'), 'all');
        wp_enqueue_style('o4ks-google-maps-icon-style', "https://fonts.googleapis.com/icon?family=Material+Icons", '', null, 'all');

        $o4ks_google_api_key = esc_attr(get_option('o4ks_google_api_key'));
        wp_enqueue_script('o4ks-front-house-script',        $this->o4ks_plugin_url.'javascript/front-house-script.js', array('jquery'), $this->o4ks_asset_version('javascript/front-house-script.js'), 'all');
        wp_enqueue_script('o4ks-address-validation-script', $this->o4ks_plugin_url.'javascript/address-validation-script.js', '', $this->o4ks_asset_version('javascript/address-validation-script.js'), 'all');
        wp_enqueue_script('o4ks-dialog-box-script',         $this->o4ks_plugin_url.'javascript/dialog-box-script.js', '', $this->o4ks_asset_version('javascript/dialog-box-script.js'), 'all');
     
        wp_enqueue_script('o4ks-google-maps', "https://maps.googleapis.com/maps/api/js?key=$o4ks_google_api_key&loading=async&libraries=places", '', null, 'all');
        wp_enqueue_script('jquery-ui-datepicker');

        //localize
        $this->o4ks_front_house_script_localize();
    }

    /**
     * Cache-busting version for a local plugin asset: the file's
     * modification time, or false (WordPress default) if unavailable.
     *
     * @param string $o4ks_relative_path Path relative to the plugin root.
     */
    private function o4ks_asset_version($o4ks_relative_path) {
        $o4ks_file = dirname(__DIR__, 2) . '/' . ltrim($o4ks_relative_path, '/');
        if (is_readable($o4ks_file)) {
            $o4ks_mtime = filemtime($o4ks_file);
            if ($o4ks_mtime) {
                return (string) $o4ks_mtime;
            }
        }
        return false;
    }

    /**
     * Create the nonce and the url needed for the server calls, and
     * localize the information to make it accessible on the script
     * 
     */
    private function o4ks_front_house_script_localize() {
        if($this->o4ks_admin_url && wp_http_validate_url($this->o4ks_admin_url)) {
            $o4ks_config = array(
                 'ajax_url'   => $this->o4ks_admin_url."admin-ajax.php",
                 'image_url'  => $this->o4ks_plugin_url.'images/',
                 'ajax_nonce' => wp_create_nonce('_check__ajax_100'));

            wp_localize_script('o4ks-front-house-script', 'o4ks_config', $o4ks_config);
        }
    }
}