/**
 * Admin JavaScript
 *
 * @package WC_BulkSMSBD_Notifications
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Character counter for templates
        $('.template-textarea').on('input', function() {
            var textarea = $(this);
            var count = textarea.val().length;
            var counterId = textarea.attr('id');
            $('.count[data-textarea="' + counterId + '"]').text(count);
        });

        // Test SMS character counter
        $('#test_message').on('input', function() {
            var count = $(this).val().length;
            $('#test-char-count').text(count);
        });

        // Placeholder click to copy
        $('.placeholder-code').on('click', function() {
            var placeholder = $(this).data('placeholder');

            // Copy to clipboard
            var temp = $('<input>');
            $('body').append(temp);
            temp.val(placeholder).select();
            document.execCommand('copy');
            temp.remove();

            // Show feedback
            var originalText = $(this).text();
            $(this).text('Copied!').css('background', '#d4edda');

            setTimeout(() => {
                $(this).text(originalText).css('background', '');
            }, 1000);
        });

        // Refresh balance button
        $('#refresh-balance').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            var display = $('#balance-display');

            button.prop('disabled', true).text(wcBulkSMSBD.i18n.checking);
            display.text(wcBulkSMSBD.i18n.checking);

            $.ajax({
                url: wcBulkSMSBD.ajax_url,
                type: 'POST',
                data: {
                    action: 'wc_bulksmsbd_check_balance',
                    nonce: wcBulkSMSBD.nonce
                },
                success: function(response) {
                    if (response.success) {
                        display.text(response.data.balance);
                    } else {
                        display.text('Error: ' + response.data.message);
                    }
                },
                error: function() {
                    display.text('Error: Unable to fetch balance');
                },
                complete: function() {
                    button.prop('disabled', false).text('Refresh');
                }
            });
        });

        // Auto-load balance on settings page
        if ($('#balance-display').length) {
            $('#refresh-balance').trigger('click');
        }

        // Test SMS form submission
        $('#test-sms-form').on('submit', function(e) {
            e.preventDefault();

            var form = $(this);
            var button = $('#send-test-sms');
            var result = $('#test-result');
            var phone = $('#test_phone').val();
            var message = $('#test_message').val();

            if (!phone || !message) {
                result.removeClass('success').addClass('error')
                    .html('<strong>Error:</strong> Phone number and message are required.')
                    .show();
                return;
            }

            button.prop('disabled', true).addClass('loading');
            result.hide();

            $.ajax({
                url: wcBulkSMSBD.ajax_url,
                type: 'POST',
                data: {
                    action: 'wc_bulksmsbd_test_sms',
                    nonce: wcBulkSMSBD.nonce,
                    phone: phone,
                    message: message
                },
                success: function(response) {
                    if (response.success) {
                        result.removeClass('error').addClass('success')
                            .html('<strong>Success!</strong> ' + response.data.message)
                            .show();

                        // Clear form
                        form[0].reset();
                        $('#test-char-count').text('0');
                    } else {
                        result.removeClass('success').addClass('error')
                            .html('<strong>Error:</strong> ' + response.data.message)
                            .show();
                    }
                },
                error: function(xhr) {
                    result.removeClass('success').addClass('error')
                        .html('<strong>Error:</strong> Failed to send SMS. Please try again.')
                        .show();
                },
                complete: function() {
                    button.prop('disabled', false).removeClass('loading');
                }
            });
        });

        // Confirm before deleting logs
        $('.wc-bulksmsbd-logs-page a[href*="action=delete"]').on('click', function(e) {
            if (!confirm(wcBulkSMSBD.i18n.confirm_delete)) {
                e.preventDefault();
                return false;
            }
        });
    });

})(jQuery);
