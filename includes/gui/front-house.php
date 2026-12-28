<?php
/**
 * This class will load up the
 * form for the front house page.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_gui;
use o4ks_includes\o4ks_base\O4ks_Global_Variables;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Front_House extends O4ks_Global_Variables {
    function o4ks_init() {
        add_shortcode('oaks-dumpster-online', array($this, 'o4ks_load_plugin_form'));
    }

     /**
     * @var string $o4ks_password
     * @var string $o4ks_username
     * @return template or an error
     */
    function o4ks_load_plugin_form() {
        //lets make sure we have some credentials on file.
        $o4ks_username = sanitize_text_field(get_option('o4ks_username'));
        $o4ks_password = (string) get_option('o4ks_password');
        
        if($o4ks_username == "" || $o4ks_password == "") {
            return esc_html__('Please contact to administrator, Invalid configuration.', 'oaks-dumpster-online');
        }

        // Return the form as a string so WordPress places it where the shortcode is.
        // include (not require_once) so it still renders if the content is processed twice.
        ob_start();
        // Load the form CSS/JS here too, for pages where enqueue.php could not see the shortcode.
        do_action('o4ks_load_front_house_assets');
        if($this->o4ks_plugin_path) {
            if(file_exists($this->o4ks_plugin_path.'templates/front-house-step-one-template.php')) {
                include $this->o4ks_plugin_path.'templates/front-house-step-one-template.php'; 
            }

            if(file_exists($this->o4ks_plugin_path.'templates/front-house-step-two-template.php')) {
                include $this->o4ks_plugin_path.'templates/front-house-step-two-template.php';
            }

            if(file_exists($this->o4ks_plugin_path.'templates/front-house-step-three-template.php')) {
                include $this->o4ks_plugin_path.'templates/front-house-step-three-template.php';
            }
            
            if(file_exists($this->o4ks_plugin_path.'templates/front-house-step-four-template.php')) {
                include $this->o4ks_plugin_path.'templates/front-house-step-four-template.php';
            }

            if(file_exists($this->o4ks_plugin_path.'templates/front-house-step-five-template.php')) {
                include $this->o4ks_plugin_path.'templates/front-house-step-five-template.php';
            }
        }

        return ob_get_clean();
    }
}