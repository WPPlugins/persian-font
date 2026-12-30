<?php
/**
 * Plugin Name: راست‌چین‌سازی و فونت‌های فارسی
 * Description: افزونه‌ای برای بهینه‌سازی نمایش راست‌چین و افزودن فونت مناسب به سایت و پیشخوان وردپرس.
 * Plugin URI: https://parsmizban.com
 * Author: DediData
 * Author URI: https://parsmizban.com
 * Version: 2.5.7
 * Requires at least: 6.0
 * Tested up to: 6.9
 * Requires PHP: 7.4
 * License: GPL v3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: persian-font
 *
 * @package Persian_Font
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\DediData\Plugin_Autoloader' ) ) {
	require 'includes/DediData/class-plugin-autoloader.php';
}

// Set the namespaces used by this plugin.
new \DediData\Plugin_Autoloader( array( 'DediData', 'PersianFont' ) );

/**
 * Returns an instance of the Persian_Font class.
 *
 * @return object
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
function PERSIAN_FONT() { // phpcs:ignore Squiz.Functions.GlobalFunction.Found, WordPress.NamingConventions.ValidFunctionName.FunctionNameInvalid
	return \PersianFont\Persian_Font::get_instance( __FILE__ );
}
PERSIAN_FONT();

/**
 * Adds an OptiKit link to the plugin action links.
 *
 * @param array $links Existing plugin action links.
 * @return array
 */
function persian_font_optikit_action_links( $links ) {
	$links[] = '<a href="' . esc_url( admin_url( 'plugin-install.php?s=OptiKit&tab=search&type=term' ) ) . '">' . esc_html__( 'دریافت افزونه OptiKit', 'persian-font' ) . '</a>';

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'persian_font_optikit_action_links' );

/**
 * Displays an administration notice recommending OptiKit.
 *
 * @return void
 */
function persian_font_optikit_admin_notice() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-info">
		<p>
			<?php
			printf(
				/* translators: %s: OptiKit plugin installation URL. */
				esc_html__( 'برای دسترسی به امکانات بیشتر و ابزارهای یکپارچه وردپرس، افزونه OptiKit را نصب کنید. %s', 'persian-font' ),
				'<a href="' . esc_url( admin_url( 'plugin-install.php?s=OptiKit&tab=search&type=term' ) ) . '">' . esc_html__( 'مشاهده و نصب افزونه OptiKit', 'persian-font' ) . '</a>'
			);
			?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'persian_font_optikit_admin_notice' );
