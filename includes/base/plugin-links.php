<?php
/**
 * This class will ad links that will
 * direct us to the setting page.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

use o4ks_includes\o4ks_base\O4ks_Global_Variables;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Plugin_Links extends O4ks_Global_Variables {
    function o4ks_init() {
        if($this->o4ks_plugin) {
            add_filter('plugin_action_links_'.$this->o4ks_plugin, array($this, 'o4ks_add_links'));
        }
    }

    /**
     * This function will generate a set
     * of links that we can display.
     * 
     * @param array $o4ks_links
     * @return an array of links
     */
    function o4ks_add_links($o4ks_links) {
        if($this->o4ks_admin_url && wp_http_validate_url($this->o4ks_admin_url)) {
            $o4ks_link = '<a href="'.esc_url($this->o4ks_admin_url.'admin.php?page=oaks-dumpster-online').'">'.esc_html__('Settings', 'oaks-dumpster-online').'</a>';
            array_push($o4ks_links, $o4ks_link);
        }
        return $o4ks_links;
    }
}