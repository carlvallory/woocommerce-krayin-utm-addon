<?php
/**
 * Plugin Name: WooCommerce Krayin UTM Addon
 * Plugin URI: https://github.com/carlvallory/woocommerce-krayin-utm-addon
 * Description: Add-on for Krayin CRM Integration. Captures UTM parameters from URLs, stores them in cookies, and saves them to WooCommerce Order Metadata.
 * Version: 1.0.0
 * Author: Carlos Vallory
 * Author URI: https://github.com/carlvallory
 * License: GPL v2 or later
 * Text Domain: wc-krayin-utm
 * Domain Path: /languages
 *
 * @package WC_Krayin_UTM
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class WC_Krayin_UTM_Addon {

    /**
     * Cookie duration in days
     */
    const COOKIE_DURATION_DAYS = 30;

    /**
     * UTM parameters to track
     */
    const TRACKED_PARAMS = array(
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content'
    );

    /**
     * Initialize the plugin
     */
    public function init() {
        // Enqueue JS for capturing UTMs
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

        // Hook into WooCommerce checkout to save metadata
        add_action( 'woocommerce_checkout_order_processed', array( $this, 'save_utm_to_order' ), 10, 3 );
    }

    /**
     * Enqueue the tracking script
     */
    public function enqueue_scripts() {
        wp_enqueue_script(
            'wc-krayin-utm-tracker',
            plugin_dir_url( __FILE__ ) . 'assets/js/utm-tracker.js',
            array(),
            '1.0.0',
            true
        );

        // Pass configuration to JS
        wp_localize_script( 'wc-krayin-utm-tracker', 'wcKrayinUTM', array(
            'cookie_domain' => COOKIE_DOMAIN ? COOKIE_DOMAIN : '',
            'cookie_path'   => COOKIEPATH ? COOKIEPATH : '/',
            'duration_days' => self::COOKIE_DURATION_DAYS
        ));
    }

    /**
     * Save UTM cookies to Order Meta
     *
     * @param int $order_id
     * @param array $posted_data
     * @param WC_Order $order
     */
    public function save_utm_to_order( $order_id, $posted_data, $order ) {
        foreach ( self::TRACKED_PARAMS as $param ) {
            // Cookie name convention: krayin_utm_source
            $cookie_name = 'krayin_' . $param; 
            
            if ( isset( $_COOKIE[$cookie_name] ) ) {
                $value = sanitize_text_field( wp_unslash( $_COOKIE[$cookie_name] ) );
                
                if ( ! empty( $value ) ) {
                    // Save as: _krayin_utm_source
                    $order->update_meta_data( '_' . $cookie_name, $value );
                }
            }
        }
        
        $order->save();
    }
}

// Instantiate and run
$wc_krayin_utm = new WC_Krayin_UTM_Addon();
$wc_krayin_utm->init();
