<?php
/**
 * This class will trigger everytime
 * The plugin gets activated. 
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Activate {
    public static function o4ks_activate() {
        flush_rewrite_rules();
    }
}