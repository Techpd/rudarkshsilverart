<?php
/**
 * ACF Theme Options — SMTP / Email settings + Test Email (WP Mail SMTP alternative).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'rsa_acf_smtp_fields' );
function rsa_acf_smtp_fields(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_rsa_smtp',
			'title'                 => 'Email / SMTP Configuration',
			'fields'                => array(
				array(
					'key'           => 'field_rsa_mail_mailer',
					'label'         => 'Mailer',
					'name'          => 'rsa_mail_mailer',
					'type'          => 'select',
					'instructions'  => 'PHP mail() is disabled on this Hostinger plan. Use Other SMTP with smtp.hostinger.com (create a mailbox in hPanel first).',
					'choices'       => array(
						'smtp' => 'Hostinger / Other SMTP (required on this hosting)',
						'php'  => 'PHP mail() — only if host enables sendmail',
					),
					'default_value' => 'smtp',
					'ui'            => 1,
				),
				array(
					'key'               => 'field_rsa_smtp_host',
					'label'             => 'SMTP Host',
					'name'              => 'rsa_smtp_host',
					'type'              => 'text',
					'default_value'     => 'smtp.hostinger.com',
					'placeholder'       => 'smtp.hostinger.com',
					'instructions'      => 'Hostinger mailbox SMTP: smtp.hostinger.com',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_rsa_mail_mailer',
								'operator' => '==',
								'value'    => 'smtp',
							),
						),
					),
				),
				array(
					'key'               => 'field_rsa_smtp_port',
					'label'             => 'SMTP Port',
					'name'              => 'rsa_smtp_port',
					'type'              => 'number',
					'default_value'     => 465,
					'instructions'      => 'Hostinger SSL: 465 · TLS: 587',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_rsa_mail_mailer',
								'operator' => '==',
								'value'    => 'smtp',
							),
						),
					),
				),
				array(
					'key'               => 'field_rsa_smtp_encryption',
					'label'             => 'Encryption',
					'name'              => 'rsa_smtp_encryption',
					'type'              => 'select',
					'choices'           => array(
						'ssl'  => 'SSL',
						'tls'  => 'TLS',
						'none' => 'None',
					),
					'default_value'     => 'ssl',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_rsa_mail_mailer',
								'operator' => '==',
								'value'    => 'smtp',
							),
						),
					),
				),
				array(
					'key'               => 'field_rsa_smtp_auth',
					'label'             => 'Authentication',
					'name'              => 'rsa_smtp_auth',
					'type'              => 'true_false',
					'default_value'     => 1,
					'ui'                => 1,
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_rsa_mail_mailer',
								'operator' => '==',
								'value'    => 'smtp',
							),
						),
					),
				),
				array(
					'key'               => 'field_rsa_smtp_username',
					'label'             => 'SMTP Username',
					'name'              => 'rsa_smtp_username',
					'type'              => 'text',
					'instructions'      => 'Usually your full email address.',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_rsa_mail_mailer',
								'operator' => '==',
								'value'    => 'smtp',
							),
							array(
								'field'    => 'field_rsa_smtp_auth',
								'operator' => '==',
								'value'    => '1',
							),
						),
					),
				),
				array(
					'key'               => 'field_rsa_smtp_password',
					'label'             => 'SMTP Password',
					'name'              => 'rsa_smtp_password',
					'type'              => 'password',
					'conditional_logic' => array(
						array(
							array(
								'field'    => 'field_rsa_mail_mailer',
								'operator' => '==',
								'value'    => 'smtp',
							),
							array(
								'field'    => 'field_rsa_smtp_auth',
								'operator' => '==',
								'value'    => '1',
							),
						),
					),
				),
				array(
					'key'           => 'field_rsa_sender_email',
					'label'         => 'From Email',
					'name'          => 'rsa_sender_email',
					'type'          => 'email',
					'instructions'  => 'Must be an email on your domain for best deliverability (e.g. no-reply@rudrakshsilverart.com).',
					'default_value' => '',
				),
				array(
					'key'           => 'field_rsa_sender_name',
					'label'         => 'From Name',
					'name'          => 'rsa_sender_name',
					'type'          => 'text',
					'default_value' => 'Rudraksh Silver Art',
				),
				array(
					'key'           => 'field_rsa_force_from',
					'label'         => 'Force From Email/Name',
					'name'          => 'rsa_force_from',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'instructions'  => 'Override other plugins/forms that set a different From address.',
				),
				array(
					'key'          => 'field_rsa_admin_notify_email',
					'label'        => 'Admin Notification Email',
					'name'         => 'rsa_admin_notify_email',
					'type'         => 'email',
					'instructions' => 'Lead / inquiry form emails are sent here. Falls back to the WordPress admin email.',
				),
				array(
					'key'     => 'field_rsa_smtp_test_ui',
					'label'   => 'Send a Test Email',
					'name'    => '',
					'type'    => 'message',
					'message' => 'Use the <strong>Send Test Email</strong> box below this panel. Save settings with <strong>Update</strong> first if you changed From/Mailer values.',
					'esc_html' => 0,
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'rsa-smtp-settings',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}

/**
 * Read ACF option (options page) with fallback.
 */
function rsa_smtp_option( string $key, mixed $fallback = '' ): mixed {
	if ( function_exists( 'get_field' ) ) {
		$val = get_field( $key, 'option' );
		if ( $val !== null && $val !== false && $val !== '' ) {
			return $val;
		}
	}
	// Fallback to theme helper if present.
	if ( function_exists( 'rsa_option' ) ) {
		return rsa_option( $key, $fallback );
	}
	return $fallback;
}

/**
 * Configure PHPMailer from Theme Settings → SMTP Settings.
 * Hostinger: PHP mail() is broken ("Could not instantiate mail function"),
 * so we always use SMTP when possible.
 */
add_action( 'phpmailer_init', 'rsa_configure_smtp', 20 );
function rsa_configure_smtp( $phpmailer ): void {
	$mailer = (string) rsa_smtp_option( 'rsa_mail_mailer', 'smtp' );

	$from_email = sanitize_email( (string) rsa_smtp_option( 'rsa_sender_email', get_option( 'admin_email' ) ) );
	$from_name  = sanitize_text_field( (string) rsa_smtp_option( 'rsa_sender_name', get_bloginfo( 'name' ) ) );
	$force_from = (bool) rsa_smtp_option( 'rsa_force_from', true );

	// Always keep timeouts short to avoid nginx 504 on Hostinger.
	$phpmailer->Timeout   = 12;
	$phpmailer->Timelimit = 12;
	$phpmailer->SMTPOptions = array_replace_recursive(
		(array) $phpmailer->SMTPOptions,
		array(
			'ssl' => array(
				'verify_peer'       => false,
				'verify_peer_name'  => false,
				'allow_self_signed' => true,
			),
		)
	);

	if ( $from_email ) {
		$phpmailer->Sender = $from_email;
		if ( $force_from ) {
			$phpmailer->setFrom( $from_email, $from_name ?: get_bloginfo( 'name' ), false );
		}
		try {
			$phpmailer->clearReplyTos();
			$phpmailer->addReplyTo( $from_email, $from_name ?: get_bloginfo( 'name' ) );
		} catch ( \Exception $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch
			// Ignore reply-to failures.
		}
	}

	$host = trim( (string) rsa_smtp_option( 'rsa_smtp_host', '' ) );
	$user = (string) rsa_smtp_option( 'rsa_smtp_username', '' );
	$pass = (string) rsa_smtp_option( 'rsa_smtp_password', '' );

	// If "PHP mail" was selected but Hostinger can't send that way, auto-use SMTP.
	$use_smtp = ( $mailer === 'smtp' ) || ( $host !== '' && $pass !== '' );
	if ( ! $use_smtp ) {
		// Last resort: still try Hostinger SMTP host so we never call broken mail().
		$host = $host !== '' ? $host : 'smtp.hostinger.com';
		$use_smtp = true;
	}

	if ( ! $use_smtp || $host === '' ) {
		return;
	}

	$port       = (int) rsa_smtp_option( 'rsa_smtp_port', 465 );
	$encryption = (string) rsa_smtp_option( 'rsa_smtp_encryption', 'ssl' );
	$auth       = (bool) rsa_smtp_option( 'rsa_smtp_auth', true );
	if ( $user === '' && $from_email ) {
		$user = $from_email;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host       = $host;
	$phpmailer->Port       = $port > 0 ? $port : 465;
	$phpmailer->SMTPAuth   = $auth;
	$phpmailer->Username   = $user;
	$phpmailer->Password   = $pass;

	if ( $encryption === 'none' || $encryption === '' ) {
		$phpmailer->SMTPSecure  = '';
		$phpmailer->SMTPAutoTLS = false;
	} else {
		$phpmailer->SMTPSecure  = $encryption; // ssl|tls
		$phpmailer->SMTPAutoTLS = true;
	}
}

/**
 * Default recipient for tests: Admin Notification → WP admin email.
 */
function rsa_smtp_default_test_recipient(): string {
	$notify = sanitize_email( (string) rsa_smtp_option( 'rsa_admin_notify_email', '' ) );
	if ( $notify && is_email( $notify ) ) {
		return $notify;
	}
	$admin = sanitize_email( (string) get_option( 'admin_email' ) );
	return is_email( $admin ) ? $admin : '';
}

/**
 * Render a real test-mail box on the SMTP settings page (not inside ACF message HTML,
 * which can strip inputs/buttons).
 */
add_action( 'acf/input/admin_footer', 'rsa_smtp_render_test_box' );
add_action( 'admin_footer', 'rsa_smtp_render_test_box' );
function rsa_smtp_render_test_box(): void {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $page !== 'rsa-smtp-settings' || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	static $printed = false;
	if ( $printed ) {
		return;
	}
	$printed = true;

	$default = esc_attr( rsa_smtp_default_test_recipient() );
	?>
	<div id="rsa-smtp-test-panel" class="postbox" style="max-width:720px;margin:16px 0 24px;">
		<div class="postbox-header"><h2 class="hndle" style="cursor:default">Send a Test Email</h2></div>
		<div class="inside" style="padding:12px 16px 16px">
			<p style="margin-top:0">Sends using the <strong>saved</strong> Theme SMTP settings (click <strong>Update</strong> first if you changed them).</p>
			<p>
				<label for="rsa-smtp-test-to"><strong>Send To</strong></label><br>
				<input type="email" id="rsa-smtp-test-to" class="regular-text" style="width:100%;max-width:420px"
					value="<?php echo $default; ?>"
					data-default="<?php echo $default; ?>"
					placeholder="admin@rudrakshsilverart.com" />
			</p>
			<p>
				<button type="button" class="button button-primary" id="rsa-smtp-test-btn">Send Test Email</button>
				<span id="rsa-smtp-test-spinner" class="spinner" style="float:none;margin:0 8px;visibility:hidden"></span>
			</p>
			<div id="rsa-smtp-test-result"></div>
		</div>
	</div>
	<script>
	(function(){
		var panel = document.getElementById('rsa-smtp-test-panel');
		var anchor = document.querySelector('.acf-postbox') || document.querySelector('#poststuff') || document.querySelector('#wpbody-content .wrap');
		if (panel && anchor && anchor.parentNode) {
			anchor.parentNode.insertBefore(panel, anchor.nextSibling);
		}
	})();
	</script>
	<?php
}

/**
 * Admin assets for SMTP test button.
 */
add_action( 'admin_enqueue_scripts', 'rsa_smtp_admin_assets' );
function rsa_smtp_admin_assets( string $hook ): void {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $page !== 'rsa-smtp-settings' ) {
		return;
	}

	$default = rsa_smtp_default_test_recipient();

	wp_register_script( 'rsa-smtp-test', false, array( 'jquery' ), RSA_VERSION, true );
	wp_enqueue_script( 'rsa-smtp-test' );
	wp_localize_script(
		'rsa-smtp-test',
		'rsaSmtpTest',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'rsa_smtp_test' ),
			'default' => $default,
			'i18n'    => array(
				'sending' => __( 'Sending test email…', 'rudraksh-silver-art' ),
				'empty'   => __( 'Please enter a valid email address.', 'rudraksh-silver-art' ),
			),
		)
	);

	wp_add_inline_script(
		'rsa-smtp-test',
		<<<'JS'
(function ($) {
  function resolveTo() {
    var $to = $('#rsa-smtp-test-to');
    var email = ($to.val() || '').trim();
    if (email) return email;

    // Prefer Admin Notification Email field currently on the page.
    var $notify = $('input[type="email"]').filter(function () {
      var n = ($(this).attr('name') || '') + ' ' + ($(this).attr('id') || '');
      return /admin_notify|rsa_admin_notify/i.test(n);
    }).first();
    if ($notify.length && ($notify.val() || '').trim()) {
      email = ($notify.val() || '').trim();
      $to.val(email);
      return email;
    }

    if (typeof rsaSmtpTest !== 'undefined' && rsaSmtpTest.default) {
      $to.val(rsaSmtpTest.default);
      return rsaSmtpTest.default;
    }
    var dataDefault = $to.attr('data-default') || '';
    if (dataDefault) {
      $to.val(dataDefault);
      return dataDefault;
    }
    return '';
  }

  function bind() {
    if (typeof rsaSmtpTest === 'undefined') return;
    var $to = $('#rsa-smtp-test-to');
    if ($to.length && !$to.val()) {
      $to.val(rsaSmtpTest.default || $to.attr('data-default') || '');
    }

    $(document).off('click.rsaSmtpTest', '#rsa-smtp-test-btn').on('click.rsaSmtpTest', '#rsa-smtp-test-btn', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var $spin = $('#rsa-smtp-test-spinner');
      var $out = $('#rsa-smtp-test-result');
      var email = resolveTo();

      if (!email || email.indexOf('@') < 1) {
        $out.html('<div class="notice notice-error inline"><p>' + rsaSmtpTest.i18n.empty + '</p></div>');
        return;
      }

      $btn.prop('disabled', true);
      $spin.css('visibility', 'visible');
      $out.html('<div class="notice notice-info inline"><p>' + rsaSmtpTest.i18n.sending + '</p></div>');

      $.post(rsaSmtpTest.ajaxUrl, {
        action: 'rsa_smtp_send_test',
        nonce: rsaSmtpTest.nonce,
        to: email
      })
        .done(function (res) {
          if (res && res.success) {
            $out.html('<div class="notice notice-success inline"><p>' + (res.data && res.data.message ? res.data.message : 'Sent.') + '</p></div>');
          } else {
            var msg = (res && res.data && res.data.message) ? res.data.message : 'Failed to send test email.';
            var debug = (res && res.data && res.data.debug) ? '<pre style="white-space:pre-wrap;max-height:220px;overflow:auto">' + $('<div/>').text(res.data.debug).html() + '</pre>' : '';
            $out.html('<div class="notice notice-error inline"><p>' + msg + '</p>' + debug + '</div>');
          }
        })
        .fail(function (xhr) {
          var msg = 'Request failed';
          if (xhr && xhr.status === 504) {
            msg = 'Gateway timeout (504). Keep Mailer on PHP mail(), or use smtp.hostinger.com:465 with a Hostinger mailbox.';
          } else if (xhr && xhr.status) {
            msg += ' (HTTP ' + xhr.status + ')';
          }
          $out.html('<div class="notice notice-error inline"><p>' + msg + '</p></div>');
        })
        .always(function () {
          $btn.prop('disabled', false);
          $spin.css('visibility', 'hidden');
        });
    });
  }

  $(bind);
  if (window.acf && acf.addAction) {
    acf.addAction('ready', bind);
    acf.addAction('append', bind);
  }
})(jQuery);
JS
	);
}

/**
 * AJAX: send test email using current theme SMTP options.
 */
add_action( 'wp_ajax_rsa_smtp_send_test', 'rsa_smtp_send_test' );
function rsa_smtp_send_test(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Permission denied.', 'rudraksh-silver-art' ) ), 403 );
	}

	check_ajax_referer( 'rsa_smtp_test', 'nonce' );

	$to = isset( $_POST['to'] ) ? sanitize_email( wp_unslash( $_POST['to'] ) ) : '';
	if ( ! $to || ! is_email( $to ) ) {
		$to = rsa_smtp_default_test_recipient();
	}
	if ( ! $to || ! is_email( $to ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'rudraksh-silver-art' ) ) );
	}

	$mailer = (string) rsa_smtp_option( 'rsa_mail_mailer', 'smtp' );
	$host   = (string) rsa_smtp_option( 'rsa_smtp_host', '' );
	$pass   = (string) rsa_smtp_option( 'rsa_smtp_password', '' );
	$from   = sanitize_email( (string) rsa_smtp_option( 'rsa_sender_email', get_option( 'admin_email' ) ) );

	// Hard-block PHP mail() tests on Hostinger — they always fail with
	// "Could not instantiate mail function".
	if ( $mailer !== 'smtp' || $host === '' || $pass === '' ) {
		// Auto-fix saved mailer to SMTP defaults so the UI matches reality.
		if ( function_exists( 'update_field' ) ) {
			update_field( 'rsa_mail_mailer', 'smtp', 'option' );
			if ( $host === '' ) {
				update_field( 'rsa_smtp_host', 'smtp.hostinger.com', 'option' );
			}
			if ( ! rsa_smtp_option( 'rsa_smtp_port', '' ) ) {
				update_field( 'rsa_smtp_port', 465, 'option' );
			}
			if ( ! rsa_smtp_option( 'rsa_smtp_encryption', '' ) ) {
				update_field( 'rsa_smtp_encryption', 'ssl', 'option' );
			}
			update_field( 'rsa_smtp_auth', 1, 'option' );
			if ( ! rsa_smtp_option( 'rsa_smtp_username', '' ) && $from ) {
				update_field( 'rsa_smtp_username', $from, 'option' );
			}
		}

		wp_send_json_error(
			array(
				'message' => __( 'PHP mail() does not work on Hostinger. Switch Mailer to “Hostinger / Other SMTP”, set Host smtp.hostinger.com, Port 465, Encryption SSL, Username = your mailbox email, and SMTP Password = mailbox password. Click Update, then send the test again.', 'rudraksh-silver-art' ),
				'debug'   => 'mailer=' . $mailer . '; host=' . ( $host !== '' ? $host : '(empty)' ) . '; password=' . ( $pass !== '' ? '(set)' : '(missing)' ),
			)
		);
	}

	$debug_lines = array();
	$capture     = static function ( $wp_error ) use ( &$debug_lines ) {
		if ( is_wp_error( $wp_error ) ) {
			$debug_lines[] = $wp_error->get_error_message();
		}
	};
	add_action( 'wp_mail_failed', $capture );

	$subject = sprintf(
		/* translators: %s: site name */
		__( '[%s] Test Email from Theme SMTP Settings', 'rudraksh-silver-art' ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES )
	);

	$body  = "This is a test email from Rudraksh Silver Art theme SMTP settings.\n\n";
	$body .= 'Site: ' . home_url( '/' ) . "\n";
	$body .= 'Mailer: ' . $mailer . "\n";
	if ( $mailer === 'smtp' ) {
		$body .= 'SMTP Host: ' . $host . "\n";
		$body .= 'SMTP Port: ' . rsa_smtp_option( 'rsa_smtp_port', '' ) . "\n";
		$body .= 'Encryption: ' . rsa_smtp_option( 'rsa_smtp_encryption', '' ) . "\n";
	}
	$body .= 'From: ' . $from . "\n";
	$body .= 'Time (UTC): ' . gmdate( 'c' ) . "\n";

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( $from ) {
		$name = sanitize_text_field( (string) rsa_smtp_option( 'rsa_sender_name', get_bloginfo( 'name' ) ) );
		$headers[] = 'From: ' . sprintf( '%s <%s>', $name, $from );
	}

	$sent = wp_mail( $to, $subject, $body, $headers );
	remove_action( 'wp_mail_failed', $capture );

	if ( $sent ) {
		wp_send_json_success(
			array(
				'message' => sprintf(
					/* translators: %s: email */
					__( 'Test email was sent successfully to %s. Please check inbox/spam.', 'rudraksh-silver-art' ),
					$to
				),
			)
		);
	}

	$debug = implode( "\n", array_filter( $debug_lines ) );
	if ( $debug === '' ) {
		$debug = __( 'No detailed PHPMailer error was reported. If this hangs or fails, switch Mailer to PHP mail() or use smtp.hostinger.com on port 465.', 'rudraksh-silver-art' );
	}

	wp_send_json_error(
		array(
			'message' => __( 'Test email failed to send.', 'rudraksh-silver-art' ),
			'debug'   => $debug,
		)
	);
}

/**
 * Prefer ACF admin notify email in inquiry AJAX handler context.
 */
add_filter( 'rsa_inquiry_recipient_email', static function ( $email ) {
	$notify = rsa_smtp_option( 'rsa_admin_notify_email', '' );
	return $notify ? $notify : $email;
} );
