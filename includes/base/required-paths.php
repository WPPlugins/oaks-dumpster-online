<?php
/**
 * generates a list of paths that we
 * can use to make all our includes
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class O4ks_Required_Paths {
    public $o4ks_plugin_path;

    /**
     * @param string $o4ks_path
     */
    function __construct(string $o4ks_path) {
        $o4ks_path = sanitize_text_field($o4ks_path);
        $this->o4ks_plugin_path = $o4ks_path;
    }

    /**
     * Get a list of paths
     * 
     * @return an array of paths
     */
    function o4ks_get_paths() {
        $o4ks_list_of_paths = array();
        if($this->o4ks_plugin_path) {
            if(file_exists($this->o4ks_plugin_path.'includes/base/session.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/session.php');
            }
            if(file_exists($this->o4ks_plugin_path.'includes/init.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/init.php');
            }
            if(file_exists($this->o4ks_plugin_path.'includes/base/global_variables.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/global_variables.php');
            }
            if(file_exists($this->o4ks_plugin_path.'includes/base/enqueue.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/enqueue.php');
            }
            if(file_exists($this->o4ks_plugin_path.'includes/base/ajax-control.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/ajax-control.php');
            }
            if(file_exists($this->o4ks_plugin_path.'includes/base/server-calls.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/server-calls.php');
            }

            if(is_admin()) {
                if(file_exists($this->o4ks_plugin_path.'includes/base/activate.php')) {
                    array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/activate.php');
                }
                if(file_exists($this->o4ks_plugin_path.'includes/base/deactivate.php')) {
                    array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/deactivate.php');
                }
                if(file_exists($this->o4ks_plugin_path.'includes/gui/admin-options.php')) {
                array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/gui/admin-options.php');
                }
                if(file_exists($this->o4ks_plugin_path.'includes/callbacks/admin-options-callbacks.php')) {
                    array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/callbacks/admin-options-callbacks.php');
                }   
                if(file_exists($this->o4ks_plugin_path.'includes/base/plugin-links.php')) {       
                    array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/base/plugin-links.php');
                }
            } else {
                if(file_exists($this->o4ks_plugin_path.'includes/gui/front-house.php')) {
                    array_push($o4ks_list_of_paths, $this->o4ks_plugin_path.'includes/gui/front-house.php');
                }
            }
        }
        return $o4ks_list_of_paths;
    }
}