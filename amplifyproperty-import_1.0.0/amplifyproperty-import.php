<?php
/*
Plugin Name: 	Custom Plugin Properties import
Plugin URI:  	#
Description: 	Plugin to load Amplify Property content into WordPress database. <strong>Changelog</strong> (1.0.0): Not Yet Need
Version:     	1.0.0
Author:      	ARKHAN / Amplify Property 
Author URI:  	#
*/

require_once(ABSPATH . 'wp-admin/includes/media.php');
require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/image.php');
require_once(ABSPATH . 'wp-admin/includes/taxonomy.php');
require_once( dirname(__file__).'/includes/amplyp_functions.php' );
require_once( dirname(__file__).'/includes/registeraplifyproperty.php' );

/* amplyp_info */
function amplyp_info() {
	$amplyp_version = '1.0.0';
	?>
	<!--  Amplify Property WP-plugin <?php echo($amplyp_version) ?>  -->
	<?php
}

/*  Admin functions  */
function amplyp_import_admin_menu() {   
	add_options_page("Amplify Import Settings", "Manage Amplify Properties ", "manage_options", "amplyp_import_settings", "amplyp_import_settings");   
} 

function amplyp_import_settings() {
    if (!current_user_can('manage_options')) {
        wp_die('You do not have sufficient permissions to access this page.');
    }
	include( dirname(__file__).'/admin/amplyp_import_admin.php' );   
} 

function amplyp_redirect(){
	if(isset($_GET['amplyp_id'])){
		$amplyp_id = intval($_GET['amplyp_id']);
		if(!empty($amplyp_id)&&($amplyp_id!='')){
			amplyp_get_permalink($amplyp_id);
		}
	}
}

/*============ Cron Weekly and Daily hook ===============*/

add_filter('cron_schedules', function($schedules) {
    $schedules['weekly'] = array(
        'interval' => 7 * 24 * 60 * 60, // seconds in a week
        'display'  => __('Once Weekly Property Cron Job'),
    );
    return $schedules;
});

/**
 * Activation hook – schedule based on user setting
 */
register_activation_hook(__FILE__, 'amplyp_cron_activation');
add_action('init', 'amplyp_cron_activation');

function amplyp_cron_activation() {
    $cron_type = get_option('amplyp_crontype', 'daily'); // user setting (daily/weekly)

    // clear old schedules first
    wp_clear_scheduled_hook('amplyp-cron-event');
    wp_clear_scheduled_hook('amplyp-cron-event-weekly');

    // schedule only the chosen one
    if ($cron_type === 'weekly') {
        if (!wp_next_scheduled('amplyp-cron-event-weekly')) {
            wp_schedule_event(time(), 'weekly property cron by ar', 'amplyp-cron-event-weekly');
        }
    } else {
        if (!wp_next_scheduled('amplyp-cron-event')) {
            wp_schedule_event(time(), 'daily property cron by ar', 'amplyp-cron-event');
        }
    }
}

/**
 * Hooks
 */
add_action('amplyp-cron-event', 'amplyp_do_this_daily');
add_action('amplyp-cron-event-weekly', 'amplyp_do_this_weekly');

function amplyp_do_this_daily() {
    $amplyp_nr = get_option('amplyp_nr');
    amplyp_add_articles_to_db($amplyp_nr);
}

function amplyp_do_this_weekly() {
    $amplyp_nr = get_option('amplyp_nr');
    amplyp_add_articles_to_db($amplyp_nr);
}

/**
 * Deactivation hook
 */
register_deactivation_hook(__FILE__, 'amplyp_cron_deactivation');
function amplyp_cron_deactivation() {
    wp_clear_scheduled_hook('amplyp-cron-event');
    wp_clear_scheduled_hook('amplyp-cron-event-weekly');
}

/**
 * Re-apply schedule when option changes
 */
add_action('update_option_amplyp_crontype', function($old_value, $new_value) {
    amplyp_cron_activation(); // re-run activation logic
}, 10, 2);


/*=======================Cron End =======================*/


add_action('wp','amplyp_cron_activation');

add_action("admin_menu","amplyp_import_admin_menu");

add_action('init', 'amplyp_redirect');

add_action('wp_head', 'amplyp_info');

add_filter('widget_text', 'do_shortcode');

add_shortcode("amplyp_redirect","amplyp_redirect");

add_shortcode("amplyp_login","amplyp_login");

add_action( 'init', 'registerAmplifyProperty' );

add_shortcode("amplyp_register","amplyp_register");

add_shortcode('property_media_list', 'ampre_property_media_list_shortcode');
