<?php
/**
 * This class will create a session
 * when the plug in launches.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Session {
    function o4ks_init() {
        add_action('init', array($this, 'o4ks_session_start'));
    }

    //start session
    function o4ks_session_start() {
        // Only the plugin's own AJAX calls use the session. Starting one on every
        // page view stops page caching and fails the Site Health session check.
        if (!wp_doing_ajax()) { return; }
        $o4ks_action = (isset($_REQUEST['action']) && is_string($_REQUEST['action'])) ? sanitize_text_field(wp_unslash($_REQUEST['action'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only routes to the plugin AJAX handlers, which verify the nonce themselves.
        if (strpos($o4ks_action, 'o4ks_') !== 0) { return; }
        if(!session_id()) {
            session_start();
        }
    }
}