<?php
/**
 * This class will set global variables
 * 
 * @package OaksDumpsterOnline
 */

namespace o4ks_includes\o4ks_base;

class O4ks_Global_Variables {
    public $o4ks_plugin;
    public $o4ks_plugin_path;
    public $o4ks_plugin_url;
    public $o4ks_admin_url;
    public $o4ks_url;

    /**
     * Set variables
     * 
     */
    function __construct() {
        $this->o4ks_plugin      = plugin_basename(dirname(__FILE__, 3)).'/oaks-dumpster-online.php';
        $this->o4ks_plugin_path = plugin_dir_path(dirname(__FILE__, 2));
        $this->o4ks_plugin_url  = plugin_dir_url(dirname(__FILE__, 2));
        $this->o4ks_admin_url   = admin_url();
        $this->o4ks_url    = 'https://www.oaksdumpster.software/controller.html';

        //test enviorment
    }
}