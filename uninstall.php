<?php
/**
 * @package OaksDumpsterOnline
 */

//Some security protocols
if(!defined('WP_UNINSTALL_PLUGIN')) { die; }

//now delete the options.
 delete_option('o4ks_page_title');
 delete_option('o4ks_username');
 delete_option('o4ks_password');
 delete_option('o4ks_zipcode_label');
 delete_option('o4ks_admin_country');
 delete_option('o4ks_google_api_key');
 delete_option('o4ks_google_api_key_two');
 delete_option('o4ks_txn_class_mode');
 delete_option('o4ks_payment_info');
 delete_option('o4ks_mode');
 delete_option('o4ks_admin_debug');
 delete_option('o4ks_google_validation_bypass');
 delete_option('o4ks_distance_api');
