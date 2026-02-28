<?php
/**
 * Plugin Name: Travoxis APIs Plugin (Redesigned)
 * Plugin URI: https://tunabay.com.my
 * Description: Scalable API sync system for Tunabay. No live API calls on frontend.
 * Version: 2.0.0
 * Author: Tunabay Dev Team
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct access
}

/**
 * Main Plugin Class
 */
final class Travoxis_API_Plugin {

    /**
     * Instance
     */
    private static $instance = null;

    /**
     * Get instance (Singleton)
     */
    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
    }

    /**
     * Define Plugin Constants
     */
    private function define_constants() {
        define( 'TRAVOXIS_API_VERSION', '2.0.0' );
        define( 'TRAVOXIS_API_PATH', plugin_dir_path( __FILE__ ) );
        define( 'TRAVOXIS_API_URL', plugin_dir_url( __FILE__ ) );
        define( 'TRAVOXIS_API_BASE', 'https://api.tunabay.com.my' );
    }

    /**
     * Include Required Files
     */
    private function includes() {

        require_once TRAVOXIS_API_PATH . 'includes/class-api-client.php';
        require_once TRAVOXIS_API_PATH . 'includes/class-cpt.php';
        require_once TRAVOXIS_API_PATH . 'includes/class-sync.php';
        require_once TRAVOXIS_API_PATH . 'includes/class-admin.php';
        require_once TRAVOXIS_API_PATH . 'includes/class-shortcodes.php';
        require_once TRAVOXIS_API_PATH . 'includes/class-ajax.php';

    }

    /**
     * Initialize Plugin Hooks
     */
    private function init_hooks() {

        // Register CPTs
        add_action( 'init', [ 'Travoxis_CPT', 'init' ] );

        // Init Shortcodes
        add_action( 'init', [ 'Travoxis_Shortcodes', 'init' ] );

        // Init AJAX
        add_action( 'init', [ 'Travoxis_AJAX', 'init' ] );

        // Admin Area
        if ( is_admin() ) {
            Travoxis_Admin::init();
        }

        // Schedule Sync Event
        add_action( 'travoxis_api_daily_sync', [ 'Travoxis_Sync', 'run_sync' ] );
    }

    /**
     * Plugin Activation
     */
    public static function activate() {

        // Register CPT before flush
        require_once TRAVOXIS_API_PATH . 'includes/class-cpt.php';
        Travoxis_CPT::init();

        flush_rewrite_rules();

        // Schedule daily sync if not exists
        if ( ! wp_next_scheduled( 'travoxis_api_daily_sync' ) ) {
            wp_schedule_event( time(), 'daily', 'travoxis_api_daily_sync' );
        }
    }

    /**
     * Plugin Deactivation
     */
    public static function deactivate() {

        // Clear scheduled hook
        wp_clear_scheduled_hook( 'travoxis_api_daily_sync' );

        flush_rewrite_rules();
    }
}

/**
 * Initialize Plugin
 */
function travoxis_api_plugin() {
    return Travoxis_API_Plugin::instance();
}
travoxis_api_plugin();

/**
 * Activation / Deactivation Hooks
 */
register_activation_hook( __FILE__, [ 'Travoxis_API_Plugin', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'Travoxis_API_Plugin', 'deactivate' ] );
