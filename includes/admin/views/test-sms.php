<?php
/**
 * Test SMS View
 *
 * @package WC_BulkSMSBD_Notifications
 * @var string $balance      Current SMS balance
 * @var array  $recent_logs  Recent test logs
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wc-bulksmsbd-test-page">
	<div class="test-main">
		<h2><?php esc_html_e( 'Send Test SMS', 'wc-bulksmsbd-notifications' ); ?></h2>
		<p><?php esc_html_e( 'Use this tool to test your SMS configuration and send test messages.', 'wc-bulksmsbd-notifications' ); ?></p>

		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row">
						<?php esc_html_e( 'Current Balance', 'wc-bulksmsbd-notifications' ); ?>
					</th>
					<td>
						<strong><?php echo esc_html( $balance ); ?></strong>
					</td>
				</tr>
			</tbody>
		</table>

		<form id="test-sms-form">
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row">
							<label for="test_phone"><?php esc_html_e( 'Phone Number', 'wc-bulksmsbd-notifications' ); ?></label>
						</th>
						<td>
							<input type="text" name="phone" id="test_phone" class="regular-text" placeholder="01XXXXXXXXX" required>
							<p class="description"><?php esc_html_e( 'Enter a Bangladesh phone number (will be auto-formatted to 880XXXXXXXXXX).', 'wc-bulksmsbd-notifications' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row">
							<label for="test_message"><?php esc_html_e( 'Message', 'wc-bulksmsbd-notifications' ); ?></label>
						</th>
						<td>
							<textarea name="message" id="test_message" rows="4" class="large-text" placeholder="<?php esc_attr_e( 'Enter your test message...', 'wc-bulksmsbd-notifications' ); ?>" required></textarea>
							<p class="description">
								<?php esc_html_e( 'Character count:', 'wc-bulksmsbd-notifications' ); ?>
								<span id="test-char-count">0</span> / 160
							</p>
						</td>
					</tr>
				</tbody>
			</table>

			<p>
				<button type="submit" class="button button-primary" id="send-test-sms">
					<?php esc_html_e( 'Send Test SMS', 'wc-bulksmsbd-notifications' ); ?>
				</button>
			</p>

			<div id="test-result" style="display: none; margin-top: 20px;"></div>
		</form>
	</div>

	<div class="test-sidebar">
		<div class="sidebar-box">
			<h3><?php esc_html_e( 'Recent Test History', 'wc-bulksmsbd-notifications' ); ?></h3>
			<?php if ( ! empty( $recent_logs ) ) : ?>
				<ul class="recent-tests">
					<?php foreach ( $recent_logs as $log ) : ?>
						<li>
							<div class="test-item">
								<div class="test-phone"><?php echo esc_html( $log->phone_number ); ?></div>
								<div class="test-status">
									<span class="status-badge status-<?php echo esc_attr( $log->status ); ?>">
										<?php echo esc_html( ucfirst( $log->status ) ); ?>
									</span>
								</div>
								<div class="test-time"><?php echo esc_html( $log->sent_at ); ?></div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p><?php esc_html_e( 'No test SMS sent yet.', 'wc-bulksmsbd-notifications' ); ?></p>
			<?php endif; ?>
		</div>

		<div class="sidebar-box">
			<h3><?php esc_html_e( 'Tips', 'wc-bulksmsbd-notifications' ); ?></h3>
			<ul>
				<li><?php esc_html_e( 'Test SMS will be logged in the Logs tab', 'wc-bulksmsbd-notifications' ); ?></li>
				<li><?php esc_html_e( 'Make sure your API credentials are correct', 'wc-bulksmsbd-notifications' ); ?></li>
				<li><?php esc_html_e( 'Check your balance before sending', 'wc-bulksmsbd-notifications' ); ?></li>
			</ul>
		</div>
	</div>
</div>
