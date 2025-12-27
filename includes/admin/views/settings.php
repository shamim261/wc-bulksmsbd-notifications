<?php
/**
 * Settings View
 *
 * @package WC_BulkSMSBD_Notifications
 * @var array $settings Current settings
 * @var array $enabled_statuses Enabled order statuses
 * @var array $all_statuses All available order statuses
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

settings_errors( 'wc_bulksmsbd_settings' );
?>

<form method="post" action="">
	<?php wp_nonce_field( 'wc_bulksmsbd_save_settings', 'wc_bulksmsbd_settings_nonce' ); ?>

	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row">
					<label for="enabled"><?php esc_html_e( 'Enable SMS Notifications', 'wc-bulksmsbd-notifications' ); ?></label>
				</th>
				<td>
					<label for="enabled">
						<input type="checkbox" name="enabled" id="enabled" value="1" <?php checked( $settings['enabled'], true ); ?>>
						<?php esc_html_e( 'Enable automatic SMS sending on order status changes', 'wc-bulksmsbd-notifications' ); ?>
					</label>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="api_key"><?php esc_html_e( 'API Key', 'wc-bulksmsbd-notifications' ); ?></label>
				</th>
				<td>
					<input type="text" name="api_key" id="api_key" value="<?php echo esc_attr( $settings['api_key'] ); ?>" class="regular-text" required>
					<p class="description">
						<?php esc_html_e( 'Enter your BulkSMSBD API key.', 'wc-bulksmsbd-notifications' ); ?>
					</p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="sender_id"><?php esc_html_e( 'Sender ID', 'wc-bulksmsbd-notifications' ); ?></label>
				</th>
				<td>
					<input type="text" name="sender_id" id="sender_id" value="<?php echo esc_attr( $settings['sender_id'] ); ?>" class="regular-text" required>
					<p class="description">
						<?php esc_html_e( 'Enter your approved Sender ID.', 'wc-bulksmsbd-notifications' ); ?>
					</p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="request_method"><?php esc_html_e( 'Request Method', 'wc-bulksmsbd-notifications' ); ?></label>
				</th>
				<td>
					<select name="request_method" id="request_method">
						<option value="POST" <?php selected( $settings['request_method'], 'POST' ); ?>>POST</option>
						<option value="GET" <?php selected( $settings['request_method'], 'GET' ); ?>>GET</option>
					</select>
					<p class="description">
						<?php esc_html_e( 'Select the HTTP method for API requests (POST recommended).', 'wc-bulksmsbd-notifications' ); ?>
					</p>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<?php esc_html_e( 'SMS Balance', 'wc-bulksmsbd-notifications' ); ?>
				</th>
				<td>
					<p>
						<strong id="balance-display"><?php esc_html_e( 'Loading...', 'wc-bulksmsbd-notifications' ); ?></strong>
						<button type="button" id="refresh-balance" class="button"><?php esc_html_e( 'Refresh', 'wc-bulksmsbd-notifications' ); ?></button>
					</p>
				</td>
			</tr>
		</tbody>
	</table>

	<h2><?php esc_html_e( 'Order Status Triggers', 'wc-bulksmsbd-notifications' ); ?></h2>
	<p><?php esc_html_e( 'Select which order statuses should trigger SMS notifications:', 'wc-bulksmsbd-notifications' ); ?></p>

	<table class="form-table" role="presentation">
		<tbody>
			<?php foreach ( $all_statuses as $status_key => $status_label ) : ?>
				<tr>
					<th scope="row">
						<?php echo esc_html( $status_label ); ?>
					</th>
					<td>
						<label for="status_<?php echo esc_attr( $status_key ); ?>">
							<input
								type="checkbox"
								name="enabled_statuses[]"
								id="status_<?php echo esc_attr( $status_key ); ?>"
								value="<?php echo esc_attr( $status_key ); ?>"
								<?php checked( in_array( $status_key, $enabled_statuses, true ) ); ?>
							>
							<?php
							printf(
								/* translators: %s: Status name */
								esc_html__( 'Send SMS when order status changes to %s', 'wc-bulksmsbd-notifications' ),
								esc_html( strtolower( $status_label ) )
							);
							?>
						</label>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php submit_button( __( 'Save Settings', 'wc-bulksmsbd-notifications' ) ); ?>
</form>
