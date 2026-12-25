<?php
/**
 * Plugin Name: Aliigo Assistant
 * Plugin URI: https://aliigo.com/
 * Description: Requires a paid Aliigo subscription. This free plugin adds your AI assistant to WordPress pages and WooCommerce stores.
 * Version: 1.2.1
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Horchata Labs
 * Author URI: https://horchatalabs.com/
 * License: GPL-2.0-or-later
 * Text Domain: aliigo-assistant
 */

defined( 'ABSPATH' ) || exit;

define( 'ALIIGO_ASSISTANT_VERSION', '1.2.1' );

function aliigo_assistant_valid_key( $key ) {
	return is_string( $key ) && preg_match( '/\A[a-f0-9]{32}(?:[a-f0-9]{8})?\z/i', $key );
}

function aliigo_assistant_sanitize( $input ) {
	$key = is_string( $input['key'] ?? null ) ? trim( $input['key'] ) : '';
	$enabled = ( $input['enabled'] ?? '' ) === '1';
	if ( ! aliigo_assistant_valid_key( $key ) && ( '' !== $key || $enabled ) ) {
		add_settings_error( 'aliigo_assistant', 'key', __( 'Use only the public embed-key value from Aliigo. Your changes were not saved.', 'aliigo-assistant' ) );
		return get_option( 'aliigo_assistant', array() );
	}
	return array( 'key' => $key, 'enabled' => $enabled ? '1' : '0' );
}

add_action( 'admin_init', function () {
	register_setting( 'aliigo_assistant', 'aliigo_assistant', array(
		'type'              => 'array',
		'sanitize_callback' => 'aliigo_assistant_sanitize',
	) );
} );

add_action( 'admin_menu', function () {
	add_options_page( 'Aliigo', 'Aliigo', 'manage_options', 'aliigo-assistant', 'aliigo_assistant_settings_page' );
} );

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	if ( current_user_can( 'manage_options' ) ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=aliigo-assistant' ) ) . '">' . esc_html__( 'Settings', 'aliigo-assistant' ) . '</a>' );
	}
	return $links;
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'settings_page_aliigo-assistant' === $hook ) {
		wp_enqueue_style( 'aliigo-assistant-settings', plugins_url( 'settings.css', __FILE__ ), array(), ALIIGO_ASSISTANT_VERSION );
	}
} );

function aliigo_assistant_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = get_option( 'aliigo_assistant', array() );
	$spanish  = 'es' === substr( determine_locale(), 0, 2 );
	$has_key  = aliigo_assistant_valid_key( $settings['key'] ?? '' );
	$enabled  = '1' === ( $settings['enabled'] ?? '' ) && $has_key;
	?>
	<div class="wrap aliigo-settings">
		<h1><?php esc_html_e( 'Aliigo Assistant', 'aliigo-assistant' ); ?></h1>
		<div class="aliigo-banner">
			<div>
				<span class="aliigo-status"><?php echo $enabled ? esc_html__( 'Enabled on public pages', 'aliigo-assistant' ) : esc_html__( 'Off', 'aliigo-assistant' ); ?></span>
				<?php if ( $has_key ) : ?>
					<h2><?php esc_html_e( 'Manage your assistant', 'aliigo-assistant' ); ?></h2>
					<p><?php esc_html_e( 'Manage your assistant’s answers, appearance, languages and staff handoff in Aliigo. Manage your paid subscription under Billing.', 'aliigo-assistant' ); ?></p>
				<?php else : ?>
					<h2><?php esc_html_e( 'Paid Aliigo subscription required', 'aliigo-assistant' ); ?></h2>
					<p><?php esc_html_e( 'This plugin is free to install. Choose and pay for a monthly plan under Billing in your Aliigo dashboard.', 'aliigo-assistant' ); ?></p>
				<?php endif; ?>
				<div class="aliigo-links">
					<?php if ( ! $has_key ) : ?>
						<a class="aliigo-plans" href="<?php echo esc_url( $spanish ? 'https://aliigo.com/es/precios' : 'https://aliigo.com/en/pricing' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View plans and pricing', 'aliigo-assistant' ); ?> ↗</a>
						<a href="<?php echo esc_url( $spanish ? 'https://aliigo.com/es/registro' : 'https://aliigo.com/en/signup' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Create an account', 'aliigo-assistant' ); ?> ↗</a>
					<?php endif; ?>
					<a href="<?php echo esc_url( $spanish ? 'https://aliigo.com/es/panel/configuracion-inicial' : 'https://aliigo.com/en/dashboard/setup' ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Aliigo setup', 'aliigo-assistant' ); ?> ↗</a>
				</div>
			</div>
		</div>
		<form action="options.php" method="post">
			<?php settings_fields( 'aliigo_assistant' ); ?>
			<section>
				<h2><?php esc_html_e( 'Connect your site', 'aliigo-assistant' ); ?></h2>
				<p><?php esc_html_e( 'In Aliigo Setup, add this site to your allowed domains. Remove any existing Aliigo snippet from your site before enabling the plugin.', 'aliigo-assistant' ); ?></p>
				<label for="aliigo-public-key"><?php esc_html_e( 'Public embed key', 'aliigo-assistant' ); ?></label>
				<input id="aliigo-public-key" type="text" name="aliigo_assistant[key]" value="<?php echo esc_attr( $settings['key'] ?? '' ); ?>" autocomplete="off" spellcheck="false" aria-describedby="aliigo-key-help">
				<p id="aliigo-key-help" class="description"><?php esc_html_e( 'Copy only the value of embed-key from your installation code. Never enter private keys or passwords.', 'aliigo-assistant' ); ?></p>
			</section>
			<section>
				<h2><?php esc_html_e( 'Visibility and privacy', 'aliigo-assistant' ); ?></h2>
				<p><?php esc_html_e( 'When enabled, the widget loads from Aliigo. Aliigo receives connection and page details and processes messages visitors submit. Review your privacy and consent requirements before enabling.', 'aliigo-assistant' ); ?>
					<a href="<?php echo esc_url( $spanish ? 'https://aliigo.com/es/legal/privacidad' : 'https://aliigo.com/en/legal/privacy' ); ?>"><?php esc_html_e( 'Privacy', 'aliigo-assistant' ); ?></a> ·
					<a href="<?php echo esc_url( $spanish ? 'https://aliigo.com/es/legal/terminos' : 'https://aliigo.com/en/legal/terms-of-use' ); ?>"><?php esc_html_e( 'Terms', 'aliigo-assistant' ); ?></a>
				</p>
				<p><?php esc_html_e( 'The assistant also appears on public WooCommerce shop and product pages. Cart, checkout and account pages are excluded.', 'aliigo-assistant' ); ?></p>
				<label><input type="checkbox" name="aliigo_assistant[enabled]" value="1" <?php checked( '1', $settings['enabled'] ?? '0' ); ?>>
					<?php esc_html_e( 'Load the Aliigo assistant on public pages, including branding and links configured in Aliigo.', 'aliigo-assistant' ); ?></label>
				<?php submit_button(); ?>
				<p class="description"><?php esc_html_e( 'After saving, clear your page cache and verify the installation in Aliigo. Review and publish your assistant there.', 'aliigo-assistant' ); ?></p>
			</section>
		</form>
	</div>
	<?php
}

// Also cover embedded cart, checkout and account content outside the assigned WooCommerce pages.
function aliigo_assistant_is_store_flow() {
	if ( ( function_exists( 'is_cart' ) && is_cart() )
		|| ( function_exists( 'is_checkout' ) && is_checkout() )
		|| ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() )
		|| ( function_exists( 'is_account_page' ) && is_account_page() ) ) {
		return true;
	}
	if ( ! is_singular() ) {
		return false;
	}
	$content = (string) get_post_field( 'post_content', get_queried_object_id(), 'raw' );
	return has_block( 'woocommerce/cart', $content )
		|| has_block( 'woocommerce/checkout', $content )
		|| has_shortcode( $content, 'woocommerce_cart' )
		|| has_shortcode( $content, 'woocommerce_checkout' )
		|| has_shortcode( $content, 'woocommerce_my_account' )
		|| has_shortcode( $content, 'woocommerce_order_tracking' );
}

function aliigo_assistant_enqueue() {
	$settings = get_option( 'aliigo_assistant', array() );
	$key      = $settings['key'] ?? '';
	if ( '1' !== ( $settings['enabled'] ?? '' ) || ! aliigo_assistant_valid_key( $key ) ) {
		return;
	}
	if ( is_admin() || is_feed() || is_preview() || is_customize_preview() || is_404() || is_search() || is_embed() || is_trackback()
		|| wp_doing_ajax() || wp_is_json_request()
		|| ( is_singular() && ( ! is_post_publicly_viewable( get_queried_object() ) || '' !== get_post_field( 'post_password', get_queried_object_id(), 'raw' ) ) )
		|| aliigo_assistant_is_store_flow()
		|| ! apply_filters( 'aliigo_assistant_should_load', true ) ) {
		return;
	}

	$options = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	if ( wp_script_is( 'aliigo-assistant', 'enqueued' ) ) {
		return;
	}
	wp_enqueue_script( 'aliigo-assistant', plugins_url( 'aliigo-assistant.js', __FILE__ ), array(), ALIIGO_ASSISTANT_VERSION, $options );
	add_action( 'wp_footer', function () use ( $key ) {
		printf( '<span hidden data-aliigo-install="%s"></span>', esc_attr( $key ) );
	}, 10 );
}
add_action( 'wp_enqueue_scripts', 'aliigo_assistant_enqueue' );
