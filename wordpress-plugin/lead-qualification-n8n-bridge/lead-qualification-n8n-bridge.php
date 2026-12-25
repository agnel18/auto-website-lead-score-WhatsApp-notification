<?php
/**
 * Plugin Name: Lead Qualification n8n Bridge
 * Description: Sends WPForms submissions to an n8n webhook for lead scoring and notifications. Hardened version.
 * Version: 1.2.0
 * Author: Project Team
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Optional constants (define in wp-config.php):
 * - ILQ_N8N_WEBHOOK_URL
 * - ILQ_N8N_WEBHOOK_SECRET
 * - ILQ_WPFORMS_TARGET_FORM_ID
 * - ILQ_WPFORMS_FIELD_MAP (JSON string)
 * - ILQ_N8N_TIMEOUT_SECONDS (default: 8)
 * - ILQ_N8N_MAX_RETRIES (default: 2)
 * - ILQ_N8N_ALLOW_INSECURE_LOCAL (default: false) — only for localhost testing
 * - ILQ_N8N_DEBUG_LOG (default: false)
 * - ILQ_N8N_RATE_LIMIT (default: 8) — max submissions per IP per window
 * - ILQ_N8N_RATE_WINDOW (default: 300) — seconds
 */

function ilq_bridge_get_field_map() {
	$default_map = array(
		'name'    => 1,
		'email'   => 2,
		'phone'   => 3,
		'company' => 4,
		'role'    => 5,
		'message' => 6,
	);

	if (!defined('ILQ_WPFORMS_FIELD_MAP')) {
		return $default_map;
	}

	$decoded_map = json_decode((string) ILQ_WPFORMS_FIELD_MAP, true);
	if (!is_array($decoded_map)) {
		return $default_map;
	}

	return array_merge($default_map, $decoded_map);
}

function ilq_bridge_is_local_host($host) {
	$host = strtolower(trim((string) $host));
	return in_array($host, array('localhost', '127.0.0.1', '::1'), true);
}

function ilq_bridge_validate_webhook_url($webhook_url) {
	$webhook_url = trim((string) $webhook_url);
	if (empty($webhook_url) || !wp_http_validate_url($webhook_url)) {
		return false;
	}

	$parts = wp_parse_url($webhook_url);
	if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
		return false;
	}

	$allow_insecure_local = defined('ILQ_N8N_ALLOW_INSECURE_LOCAL') && ILQ_N8N_ALLOW_INSECURE_LOCAL;
	$is_https = strtolower((string) $parts['scheme']) === 'https';

	if ($is_https) {
		return true;
	}

	return $allow_insecure_local && ilq_bridge_is_local_host($parts['host']);
}

function ilq_bridge_get_config() {
	$timeout = defined('ILQ_N8N_TIMEOUT_SECONDS') ? (int) ILQ_N8N_TIMEOUT_SECONDS : 8;
	$retries = defined('ILQ_N8N_MAX_RETRIES') ? (int) ILQ_N8N_MAX_RETRIES : 2;
	$rate_limit = defined('ILQ_N8N_RATE_LIMIT') ? (int) ILQ_N8N_RATE_LIMIT : 8;
	$rate_window = defined('ILQ_N8N_RATE_WINDOW') ? (int) ILQ_N8N_RATE_WINDOW : 300;

	return array(
		'webhook_url'    => defined('ILQ_N8N_WEBHOOK_URL') ? trim((string) ILQ_N8N_WEBHOOK_URL) : '',
		'webhook_secret' => defined('ILQ_N8N_WEBHOOK_SECRET') ? trim((string) ILQ_N8N_WEBHOOK_SECRET) : '',
		'target_form_id' => defined('ILQ_WPFORMS_TARGET_FORM_ID') ? (int) ILQ_WPFORMS_TARGET_FORM_ID : 0,
		'field_map'      => ilq_bridge_get_field_map(),
		'timeout'        => max(3, min(30, $timeout)),
		'max_retries'    => max(1, min(4, $retries)),
		'rate_limit'     => max(1, min(50, $rate_limit)),
		'rate_window'    => max(60, min(3600, $rate_window)),
	);
}

function ilq_bridge_field_value($fields, $field_id) {
	$field_id = (string) $field_id;
	if (!isset($fields[$field_id])) {
		return '';
	}

	if (isset($fields[$field_id]['value'])) {
		return trim((string) $fields[$field_id]['value']);
	}

	return '';
}

function ilq_bridge_clean_text($value, $max_length) {
	$text = trim((string) wp_strip_all_tags((string) $value));
	if ($text === '') {
		return '';
	}
	return mb_substr($text, 0, $max_length);
}

function ilq_bridge_clean_email($value) {
	$email = sanitize_email((string) $value);
	return is_email($email) ? $email : '';
}

function ilq_bridge_clean_phone($value) {
	$phone = trim((string) $value);
	$phone = preg_replace('/[^0-9+\-\s().]/', '', $phone);
	if (!is_string($phone)) {
		return '';
	}
	return mb_substr(trim($phone), 0, 40);
}

function ilq_bridge_log($message, $context = array(), $level = 'info') {
	$debug_enabled = (defined('ILQ_N8N_DEBUG_LOG') && ILQ_N8N_DEBUG_LOG) || (defined('WP_DEBUG') && WP_DEBUG);
	if ($level === 'info' && !$debug_enabled) {
		return;
	}

	// Never log secrets or full payloads
	$safe_context = $context;
	unset($safe_context['secret'], $safe_context['payload'], $safe_context['body']);

	$payload = !empty($safe_context) ? ' ' . wp_json_encode($safe_context) : '';
	error_log('[ILQ n8n Bridge][' . strtoupper((string) $level) . '] ' . $message . $payload);
}

function ilq_bridge_build_payload($fields, $form_id, $entry_id, $map) {
	$name = ilq_bridge_clean_text(ilq_bridge_field_value($fields, $map['name']), 120);
	$email = ilq_bridge_clean_email(ilq_bridge_field_value($fields, $map['email']));
	$phone = ilq_bridge_clean_phone(ilq_bridge_field_value($fields, $map['phone']));
	$company = ilq_bridge_clean_text(ilq_bridge_field_value($fields, $map['company']), 120);
	$role = ilq_bridge_clean_text(ilq_bridge_field_value($fields, $map['role']), 120);
	$message = ilq_bridge_clean_text(ilq_bridge_field_value($fields, $map['message']), 2000);

	return array(
		'name'         => $name,
		'email'        => $email,
		'phone'        => $phone,
		'company'      => $company,
		'role'         => $role,
		'message'      => $message,
		'source'       => 'wpforms',
		'wp_form_id'   => (int) $form_id,
		'entry_id'     => (int) $entry_id,
		'submitted_at' => gmdate('c'),
	);
}

function ilq_bridge_check_rate_limit($config) {
	$ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'unknown';
	$key = 'ilq_rl_' . md5($ip);
	$count = (int) get_transient($key);

	if ($count >= $config['rate_limit']) {
		return false;
	}

	set_transient($key, $count + 1, $config['rate_window']);
	return true;
}

function ilq_bridge_send_with_retries($config, $body_json, $headers, $request_context) {
	$last_error = '';
	for ($attempt = 1; $attempt <= $config['max_retries']; $attempt++) {
		$response = wp_remote_post(
			$config['webhook_url'],
			array(
				'method'      => 'POST',
				'timeout'     => $config['timeout'],
				'redirection' => 0,
				'blocking'    => true,
				'headers'     => $headers,
				'body'        => $body_json,
			)
		);

		if (is_wp_error($response)) {
			$last_error = $response->get_error_message();
			ilq_bridge_log('Webhook request failed.', array_merge($request_context, array('attempt' => $attempt, 'error' => $last_error)), 'error');
		} else {
			$status = (int) wp_remote_retrieve_response_code($response);
			if ($status >= 200 && $status < 300) {
				ilq_bridge_log('Webhook request succeeded.', array_merge($request_context, array('attempt' => $attempt, 'status' => $status)));
				return true;
			}

			$last_error = 'Unexpected HTTP status ' . $status;
			ilq_bridge_log('Webhook responded with non-2xx status.', array_merge($request_context, array('attempt' => $attempt, 'status' => $status)), 'error');
		}

		if ($attempt < $config['max_retries']) {
			sleep(1);
		}
	}

	ilq_bridge_log('Webhook delivery exhausted retries.', array_merge($request_context, array('error' => $last_error)), 'error');
	return false;
}

add_action(
	'wpforms_process_complete',
	function ($fields, $entry, $form_data, $entry_id) {
		$config = ilq_bridge_get_config();

		if (empty($config['webhook_url']) || empty($config['webhook_secret']) || strlen($config['webhook_secret']) < 16) {
			ilq_bridge_log('Missing or weak webhook URL/secret.', array(), 'error');
			return;
		}
		if (!ilq_bridge_validate_webhook_url($config['webhook_url'])) {
			ilq_bridge_log('Webhook URL is invalid or insecure. Use HTTPS, or allow local HTTP explicitly.', array('webhook_url' => $config['webhook_url']), 'error');
			return;
		}

		$form_id = isset($form_data['id']) ? (int) $form_data['id'] : 0;
		if (!empty($config['target_form_id']) && $form_id !== $config['target_form_id']) {
			return;
		}
		if ($form_id <= 0 || (int) $entry_id <= 0) {
			ilq_bridge_log('Invalid WPForms metadata received.', array('form_id' => $form_id, 'entry_id' => (int) $entry_id), 'error');
			return;
		}

		// Rate limiting
		if (!ilq_bridge_check_rate_limit($config)) {
			ilq_bridge_log('Rate limit exceeded.', array('form_id' => $form_id), 'error');
			return;
		}

		$map = $config['field_map'];
		$required_map_keys = array('name', 'email', 'phone', 'company', 'role', 'message');
		foreach ($required_map_keys as $required_key) {
			if (!array_key_exists($required_key, $map)) {
				ilq_bridge_log('Field mapping is missing required key.', array('missing_key' => $required_key), 'error');
				return;
			}
		}

		$idempotency_key = 'ilq-' . $form_id . '-' . (int) $entry_id;
		$dedupe_lock_key = 'ilq_bridge_sent_' . md5($idempotency_key);
		if (get_transient($dedupe_lock_key)) {
			ilq_bridge_log('Duplicate submission skipped by local idempotency lock.', array('idempotency_key' => $idempotency_key), 'error');
			return;
		}

		$payload = ilq_bridge_build_payload($fields, $form_id, (int) $entry_id, $map);
		$payload_json = wp_json_encode($payload);
		if (!is_string($payload_json) || $payload_json === '') {
			ilq_bridge_log('Payload encoding failed.', array('form_id' => $form_id, 'entry_id' => (int) $entry_id), 'error');
			return;
		}

		$timestamp = (string) time();
		$nonce = wp_generate_uuid4();
		$signature = hash_hmac('sha256', $timestamp . '.' . $payload_json, $config['webhook_secret']);

		// Only signature — never send the raw secret
		$headers = array(
			'Content-Type'        => 'application/json',
			'X-Webhook-Timestamp' => $timestamp,
			'X-Webhook-Nonce'     => $nonce,
			'X-Webhook-Signature' => $signature,
			'X-Idempotency-Key'   => $idempotency_key,
		);

		set_transient($dedupe_lock_key, 1, 10 * MINUTE_IN_SECONDS);
		$success = ilq_bridge_send_with_retries(
			$config,
			$payload_json,
			$headers,
			array(
				'form_id'         => $form_id,
				'entry_id'        => (int) $entry_id,
				'idempotency_key' => $idempotency_key,
			)
		);

		if (!$success) {
			delete_transient($dedupe_lock_key);
		}
	},
	10,
	4
);