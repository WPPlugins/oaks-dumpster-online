<?php
/**
 * This class will create an instance
 * of one or more classes, and then call
 * the o4ks_init method if it exist.
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes;

use o4ks_includes\o4ks_base\O4ks_Enqueue;
use o4ks_includes\o4ks_gui\O4ks_Admin_Options;
use o4ks_includes\o4ks_base\O4ks_Plugin_Links;
use o4ks_includes\o4ks_gui\O4ks_Front_House;
use o4ks_includes\o4ks_base\O4ks_Session;
use o4ks_includes\o4ks_base\O4ks_Ajax_Control;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class O4ks_Init {
    /**
     * Get the desired classes to get the
     * plugin working.
     * 
     * @return an array of classes 
     */
    public static function o4ks_get_classes () {
        $o4ks_array = array();

        array_push($o4ks_array, O4ks_Session::class);
        array_push($o4ks_array, O4ks_Enqueue::class);
        array_push($o4ks_array, O4ks_Ajax_Control::class);

        if(is_admin()) {
            array_push($o4ks_array, O4ks_Admin_Options::class);
            array_push($o4ks_array, O4ks_Plugin_Links::class);
        } else {
            array_push($o4ks_array, O4ks_Front_House::class);
        }

        return $o4ks_array;
    }

    /**
     * Iterate through an array of classes
     * instantiate them, and call o4ks_init.
     * 
     */
    public static function o4ks_init () {
        foreach (self::o4ks_get_classes() as $o4ks_class) {
            $o4ks_instance = self::o4ks_instantiate_class($o4ks_class);
            if(method_exists($o4ks_instance, 'o4ks_init')) {
                $o4ks_instance->o4ks_init();
            }
        }
    }

    /**
     * Instatiate the class
     * 
     * @return an instance of a class
     */
    private static function o4ks_instantiate_class($o4ks_class) {
        $o4ks_instance = new $o4ks_class(); 
        return $o4ks_instance;
    }
}