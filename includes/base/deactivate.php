<?php
/**
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Deactivate {
    public static function o4ks_deactivate() {
        flush_rewrite_rules();
    }

}