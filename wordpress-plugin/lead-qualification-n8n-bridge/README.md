# Lead Qualification n8n Bridge (WPForms -> n8n)

Free WordPress plugin bridge for WPForms submissions to n8n.

## 1) Install plugin

Copy folder `lead-qualification-n8n-bridge` to:

`wp-content/plugins/lead-qualification-n8n-bridge`

Then activate **Lead Qualification n8n Bridge** in WordPress Plugins.

## 2) Add config in `wp-config.php`

```php
define('ILQ_N8N_WEBHOOK_URL', 'https://your-n8n-domain.com/webhook/lead-qualification');
define('ILQ_N8N_WEBHOOK_SECRET', 'replace-with-long-random-secret');
define('ILQ_WPFORMS_TARGET_FORM_ID', 0); // 0 = all forms, or set exact form id
define('ILQ_N8N_TIMEOUT_SECONDS', 8); // 3..30
define('ILQ_N8N_MAX_RETRIES', 2); // 1..4

// Optional: change WPForms field IDs if your form uses different IDs
define('ILQ_WPFORMS_FIELD_MAP', wp_json_encode(array(
	'name'    => 1,
	'email'   => 2,
	'phone'   => 3,
	'company' => 4,
	'role'    => 5,
	'message' => 6,
)));

// Optional: allow non-HTTPS for localhost-only testing (default false)
define('ILQ_N8N_ALLOW_INSECURE_LOCAL', true);

// Optional: info logs in production (default false)
define('ILQ_N8N_DEBUG_LOG', false);
```

## 3) n8n security check

In n8n, verify these headers after Webhook trigger:

- Header: `x-webhook-secret`
- Expected: your `ILQ_N8N_WEBHOOK_SECRET`
- Header: `x-webhook-timestamp`
- Header: `x-webhook-signature`
- Header: `x-idempotency-key`

Expression examples:

`{{$json.headers["x-webhook-secret"] === $env.WEBHOOK_SECRET}}`

`{{ Math.abs(Math.floor(Date.now() / 1000) - Number($json.headers["x-webhook-timestamp"] || 0)) <= 300 }}`

Recompute HMAC in a Code node (using raw body + timestamp + secret) and compare to `x-webhook-signature`.

## 4) Test

1. Submit WPForms entry.
2. Check n8n execution history.
3. Confirm score + notifications.
