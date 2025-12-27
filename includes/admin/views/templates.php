<?php
/**
 * Templates View
 *
 * @package WC_BulkSMSBD_Notifications
 * @var array $templates Current templates
 * @var array $all_statuses All available order statuses
 * @var array $placeholders Available placeholders
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

settings_errors( 'wc_bulksmsbd_templates' );
?>

<div class="wc-bulksmsbd-templates-page">
	<div class="templates-main">
		<form method="post" action="">
			<?php wp_nonce_field( 'wc_bulksmsbd_save_templates', 'wc_bulksmsbd_templates_nonce' ); ?>

			<p><?php esc_html_e( 'Customize the SMS message templates for each order status. Use placeholders to include dynamic content.', 'wc-bulksmsbd-notifications' ); ?></p>

			<?php foreach ( $all_statuses as $status_key => $status_label ) : ?>
				<div class="template-field">
					<h3><?php echo esc_html( $status_label ); ?></h3>
					<textarea
						name="templates[<?php echo esc_attr( $status_key ); ?>]"
						id="template_<?php echo esc_attr( $status_key ); ?>"
						rows="4"
						class="large-text code template-textarea"
						placeholder="<?php esc_attr_e( 'Enter SMS template for this status...', 'wc-bulksmsbd-notifications' ); ?>"
					><?php echo isset( $templates[ $status_key ] ) ? esc_textarea( $templates[ $status_key ] ) : ''; ?></textarea>
					<p class="description char-count">
						<?php esc_html_e( 'Character count:', 'wc-bulksmsbd-notifications' ); ?>
						<span class="count" data-textarea="template_<?php echo esc_attr( $status_key ); ?>">
							<?php echo isset( $templates[ $status_key ] ) ? strlen( $templates[ $status_key ] ) : 0; ?>
						</span>
						/ 160 (<?php esc_html_e( '1 SMS', 'wc-bulksmsbd-notifications' ); ?>)
					</p>
				</div>
			<?php endforeach; ?>

			<?php submit_button( __( 'Save Templates', 'wc-bulksmsbd-notifications' ) ); ?>
		</form>
	</div>

	<div class="templates-sidebar">
		<div class="sidebar-box">
			<h3><?php esc_html_e( 'Available Placeholders', 'wc-bulksmsbd-notifications' ); ?></h3>
			<p class="description"><?php esc_html_e( 'Click to copy:', 'wc-bulksmsbd-notifications' ); ?></p>
			<ul class="placeholder-list">
				<?php foreach ( $placeholders as $placeholder => $description ) : ?>
					<li>
						<code class="placeholder-code" data-placeholder="<?php echo esc_attr( $placeholder ); ?>" title="<?php esc_attr_e( 'Click to copy', 'wc-bulksmsbd-notifications' ); ?>">
							<?php echo esc_html( $placeholder ); ?>
						</code>
						<span class="placeholder-desc"><?php echo esc_html( $description ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="sidebar-box">
			<h3><?php esc_html_e( 'SMS Length Guide', 'wc-bulksmsbd-notifications' ); ?></h3>
			<ul>
				<li><?php esc_html_e( '1 SMS = 160 characters', 'wc-bulksmsbd-notifications' ); ?></li>
				<li><?php esc_html_e( '2 SMS = 306 characters (153 × 2)', 'wc-bulksmsbd-notifications' ); ?></li>
				<li><?php esc_html_e( '3 SMS = 459 characters (153 × 3)', 'wc-bulksmsbd-notifications' ); ?></li>
			</ul>
			<p class="description"><?php esc_html_e( 'Keep messages under 160 characters to ensure they fit in a single SMS.', 'wc-bulksmsbd-notifications' ); ?></p>
		</div>
	</div>
</div>
