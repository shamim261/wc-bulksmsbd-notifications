<?php
/**
 * Logs View
 *
 * @package WC_BulkSMSBD_Notifications
 * @var array  $logs        SMS logs
 * @var int    $total_logs  Total log count
 * @var int    $total_pages Total pages
 * @var int    $paged       Current page
 * @var string $status      Filter status
 * @var string $search      Search query
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wc-bulksmsbd-logs-page">
	<div class="tablenav top">
		<div class="alignleft actions">
			<form method="get" action="">
				<input type="hidden" name="page" value="wc-bulksmsbd-notifications">
				<input type="hidden" name="tab" value="logs">

				<select name="filter_status">
					<option value=""><?php esc_html_e( 'All Statuses', 'wc-bulksmsbd-notifications' ); ?></option>
					<option value="success" <?php selected( $status, 'success' ); ?>><?php esc_html_e( 'Success', 'wc-bulksmsbd-notifications' ); ?></option>
					<option value="failed" <?php selected( $status, 'failed' ); ?>><?php esc_html_e( 'Failed', 'wc-bulksmsbd-notifications' ); ?></option>
					<option value="pending" <?php selected( $status, 'pending' ); ?>><?php esc_html_e( 'Pending', 'wc-bulksmsbd-notifications' ); ?></option>
				</select>

				<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search logs...', 'wc-bulksmsbd-notifications' ); ?>">

				<button type="submit" class="button"><?php esc_html_e( 'Filter', 'wc-bulksmsbd-notifications' ); ?></button>
			</form>
		</div>

		<div class="alignright actions">
			<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'action', 'export' ), 'export_logs' ) ); ?>" class="button">
				<?php esc_html_e( 'Export to CSV', 'wc-bulksmsbd-notifications' ); ?>
			</a>
		</div>
	</div>

	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'ID', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Order ID', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Phone Number', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Message', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Status', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Response', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Trigger', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Sent At', 'wc-bulksmsbd-notifications' ); ?></th>
				<th><?php esc_html_e( 'Actions', 'wc-bulksmsbd-notifications' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( ! empty( $logs ) ) : ?>
				<?php foreach ( $logs as $log ) : ?>
					<tr>
						<td><?php echo esc_html( $log->id ); ?></td>
						<td>
							<?php if ( $log->order_id > 0 ) : ?>
								<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $log->order_id . '&action=edit' ) ); ?>">
									#<?php echo esc_html( $log->order_id ); ?>
								</a>
							<?php else : ?>
								<?php esc_html_e( 'N/A', 'wc-bulksmsbd-notifications' ); ?>
							<?php endif; ?>
						</td>
						<td><?php echo esc_html( $log->phone_number ); ?></td>
						<td>
							<span title="<?php echo esc_attr( $log->message ); ?>">
								<?php echo esc_html( wp_trim_words( $log->message, 10 ) ); ?>
							</span>
						</td>
						<td>
							<span class="status-badge status-<?php echo esc_attr( $log->status ); ?>">
								<?php echo esc_html( ucfirst( $log->status ) ); ?>
							</span>
						</td>
						<td>
							<span title="<?php echo esc_attr( $log->response_message ); ?>">
								<?php echo esc_html( $log->response_code ); ?>
							</span>
						</td>
						<td><?php echo esc_html( $log->trigger_event ); ?></td>
						<td><?php echo esc_html( $log->sent_at ); ?></td>
						<td>
							<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'action' => 'delete', 'log_id' => $log->id ) ), 'delete_log_' . $log->id ) ); ?>" class="button button-small" onclick="return confirm('<?php esc_attr_e( 'Are you sure you want to delete this log?', 'wc-bulksmsbd-notifications' ); ?>');">
								<?php esc_html_e( 'Delete', 'wc-bulksmsbd-notifications' ); ?>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php else : ?>
				<tr>
					<td colspan="9" style="text-align: center;">
						<?php esc_html_e( 'No logs found.', 'wc-bulksmsbd-notifications' ); ?>
					</td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>

	<?php if ( $total_pages > 1 ) : ?>
		<div class="tablenav bottom">
			<div class="tablenav-pages">
				<?php
				echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					array(
						'base'      => add_query_arg( 'paged', '%#%' ),
						'format'    => '',
						'prev_text' => '&laquo;',
						'next_text' => '&raquo;',
						'total'     => $total_pages,
						'current'   => $paged,
					)
				);
				?>
			</div>
		</div>
	<?php endif; ?>
</div>
