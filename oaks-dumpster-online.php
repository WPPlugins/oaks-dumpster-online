<?php
/**
 * @package OaksDumpsterOnline
 */

/*
Plugin Name: Oaks Dumpster Online
Plugin URI: https://www.oaksdumpster.software/api/word-press-plugin.html
Description: The Oaks Dumpster plugin facilitates online ordering for waste haulers.  Depending on configuration, orders will result either in service requests on the customer screen or fully booked work orders on dispatch.  Using the Web API tab on Oaks Dumpster's Preferences app, you can prevent over booking, control which days of the week online orders will be accepted, and prevent same day ordering.  For more information about Oaks Dumpster or this plugin please contact support at 603 546 6751 option 2 or support@cairnapps.com
Version: 2.5.0
Requires at least: 5.3
Requires PHP: 7.0
Author: Cairn Applications Inc
Author URI: https://www.cloud-computing.rocks/
License: GPLv2 or later
Text Domain: oaks-dumpster-online
*/

//security protocols
if(!defined('ABSPATH')) { die; }
if(!function_exists('add_action')) { die; }

//include some classes, these classes will be used to implement namespaces
if(file_exists(plugin_dir_path(__FILE__).'includes/base/required-paths.php')) {
    require_once plugin_dir_path(__FILE__).'includes/base/required-paths.php';
}

if(class_exists('o4ks_includes\o4ks_base\O4ks_Required_Paths')) {
    $o4ks_required_paths = new o4ks_includes\o4ks_base\O4ks_Required_Paths(plugin_dir_path(__FILE__));
    foreach($o4ks_required_paths->o4ks_get_paths() as $o4ks_path) {
        require_once $o4ks_path;
    }
}

//flush and create tables
function o4ks_activate_flush() {
    if(class_exists('o4ks_includes\o4ks_base\O4ks_Activate')) {
        o4ks_includes\o4ks_base\O4ks_Activate::o4ks_activate();
    }
}

//flushes and drop tables
function o4ks_deactivate_flush() {
    if(class_exists('o4ks_includes\o4ks_base\O4ks_Deactivate')) {
        o4ks_includes\o4ks_base\O4ks_Deactivate::o4ks_deactivate();
    }
}

register_activation_hook(__FILE__, 'o4ks_activate_flush');
register_deactivation_hook(__FILE__, 'o4ks_deactivate_flush');

//initialize some classes 
if(class_exists('o4ks_includes\O4ks_Init')) {
    o4ks_includes\O4ks_Init::o4ks_init();
}
