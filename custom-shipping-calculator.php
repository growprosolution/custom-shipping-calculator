<?php
/**
 * Plugin Name:       Custom Shipping Calculator Customizer
 * Plugin URI:        https://www.menslaveai.com/
 * Description:       Customize the shipping & tax calculator fields (country, state, city, postcode) in WooCommerce. Elementor-friendly with shortcode usage.
 * Version:           1.0.0
 * Author:            PeterGPT
 * Author URI:        https://www.menslaveai.com/
 * License:           GPL-2.0-or-later
 * Text Domain:       woo-shipping-calculator-customizer
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register settings and add submenu under WooCommerce.
 */
function wsc_register_settings() {
    register_setting(
        'wsc_settings_group',
        'wsc_settings',
        [
            'type'              => 'array',
            'sanitize_callback' => 'wsc_sanitize_settings',
            'default'           => [
                'enable_country'  => 'enable',
                'enable_state'    => 'enable',
                'enable_city'     => 'enable',
                'enable_postcode' => 'enable',
            ],
        ]
    );

    add_settings_section(
        'wsc_settings_section',
        __( 'Shipping Calculator Fields', 'woo-shipping-calculator-customizer' ),
        'wsc_settings_section_callback',
        'wsc_settings_page'
    );

    // Country field dropdown
    add_settings_field(
        'enable_country',
        __( 'Enable Country Field', 'woo-shipping-calculator-customizer' ),
        'wsc_render_dropdown',
        'wsc_settings_page',
        'wsc_settings_section',
        [
            'label_for'  => 'enable_country',
            'option_key' => 'enable_country',
        ]
    );

    // State field dropdown
    add_settings_field(
        'enable_state',
        __( 'Enable State Field', 'woo-shipping-calculator-customizer' ),
        'wsc_render_dropdown',
        'wsc_settings_page',
        'wsc_settings_section',
        [
            'label_for'  => 'enable_state',
            'option_key' => 'enable_state',
        ]
    );

    // City field dropdown
    add_settings_field(
        'enable_city',
        __( 'Enable City Field', 'woo-shipping-calculator-customizer' ),
        'wsc_render_dropdown',
        'wsc_settings_page',
        'wsc_settings_section',
        [
            'label_for'  => 'enable_city',
            'option_key' => 'enable_city',
        ]
    );

    // Postcode field dropdown
    add_settings_field(
        'enable_postcode',
        __( 'Enable Postcode Field', 'woo-shipping-calculator-customizer' ),
        'wsc_render_dropdown',
        'wsc_settings_page',
        'wsc_settings_section',
        [
            'label_for'  => 'enable_postcode',
            'option_key' => 'enable_postcode',
        ]
    );
}
add_action( 'admin_init', 'wsc_register_settings' );

/**
 * Sanitize settings.
 */
function wsc_sanitize_settings( $input ) {
    $valid = [
        'enable_country'  => in_array( $input['enable_country'], [ 'enable', 'disable' ], true )
            ? $input['enable_country']
            : 'enable',
        'enable_state'    => in_array( $input['enable_state'], [ 'enable', 'disable' ], true )
            ? $input['enable_state']
            : 'enable',
        'enable_city'     => in_array( $input['enable_city'], [ 'enable', 'disable' ], true )
            ? $input['enable_city']
            : 'enable',
        'enable_postcode' => in_array( $input['enable_postcode'], [ 'enable', 'disable' ], true )
            ? $input['enable_postcode']
            : 'enable',
    ];

    return $valid;
}

/**
 * Settings Section Callback.
 */
function wsc_settings_section_callback() {
    echo '<p>' . esc_html__( 'Enable or disable the following fields in the shipping calculator.', 'woo-shipping-calculator-customizer' ) . '</p>';
}

/**
 * Render Dropdown.
 */
function wsc_render_dropdown( $args ) {
    $options = get_option( 'wsc_settings' );
    $key     = $args['option_key'];
    $value   = isset( $options[ $key ] ) ? $options[ $key ] : 'enable';
    ?>
    <select id="<?php echo esc_attr( $key ); ?>" name="wsc_settings[<?php echo esc_attr( $key ); ?>]">
        <option value="enable" <?php selected( $value, 'enable' ); ?>>
            <?php esc_html_e( 'Enable', 'woo-shipping-calculator-customizer' ); ?>
        </option>
        <option value="disable" <?php selected( $value, 'disable' ); ?>>
            <?php esc_html_e( 'Disable', 'woo-shipping-calculator-customizer' ); ?>
        </option>
    </select>
    <?php
}

/**
 * Add submenu under WooCommerce.
 */
function wsc_add_submenu_page() {
    add_submenu_page(
        'woocommerce',
        __( 'Shipping Calculator Customizer', 'woo-shipping-calculator-customizer' ),
        __( 'Shipping Calculator', 'woo-shipping-calculator-customizer' ),
        'manage_options',
        'woo-shipping-calculator-customizer',
        'wsc_settings_page'
    );
}
add_action( 'admin_menu', 'wsc_add_submenu_page', 99 );

/**
 * Settings Page HTML.
 */
function wsc_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Shipping Calculator Customizer', 'woo-shipping-calculator-customizer' ); ?></h1>
        <form method="post" action="options.php">
            <?php
                settings_fields( 'wsc_settings_group' );
                do_settings_sections( 'wsc_settings_page' );
                submit_button();
            ?>
        </form>
    </div>
    <?php
}

/**
 * Filter country field in shipping calculator.
 */
function wsc_filter_country_field( $enabled ) {
    $settings = get_option( 'wsc_settings', [] );
    if ( isset( $settings['enable_country'] ) && 'disable' === $settings['enable_country'] ) {
        return false;
    }
    return $enabled;
}
add_filter( 'woocommerce_shipping_calculator_enable_country', 'wsc_filter_country_field' );

/**
 * Filter state field in shipping calculator.
 */
function wsc_filter_state_field( $enabled ) {
    $settings = get_option( 'wsc_settings', [] );
    if ( isset( $settings['enable_state'] ) && 'disable' === $settings['enable_state'] ) {
        return false;
    }
    return $enabled;
}
add_filter( 'woocommerce_shipping_calculator_enable_state', 'wsc_filter_state_field' );

/**
 * Filter city field in shipping calculator.
 */
function wsc_filter_city_field( $enabled ) {
    $settings = get_option( 'wsc_settings', [] );
    if ( isset( $settings['enable_city'] ) && 'disable' === $settings['enable_city'] ) {
        return false;
    }
    return $enabled;
}
add_filter( 'woocommerce_shipping_calculator_enable_city', 'wsc_filter_city_field' );

/**
 * Filter postcode field in shipping calculator.
 */
function wsc_filter_postcode_field( $enabled ) {
    $settings = get_option( 'wsc_settings', [] );
    if ( isset( $settings['enable_postcode'] ) && 'disable' === $settings['enable_postcode'] ) {
        return false;
    }
    return $enabled;
}
add_filter( 'woocommerce_shipping_calculator_enable_postcode', 'wsc_filter_postcode_field' );

/**
 * Shortcode to display the shipping calculator anywhere (Elementor-friendly).
 * Usage: [woo_shipping_calculator]
 */
function wsc_shipping_calculator_shortcode() {
    ob_start();
    woocommerce_shipping_calculator();
    return ob_get_clean();
}
add_shortcode( 'woo_shipping_calculator', 'wsc_shipping_calculator_shortcode' );
