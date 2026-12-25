# Lead Qualification n8n Bridge (WPForms → n8n)

Hardened free WordPress plugin that sends WPForms submissions to an n8n webhook for lead scoring and notifications.

## 1) Install plugin

Copy the folder `lead-qualification-n8n-bridge` to:

`wp-content/plugins/lead-qualification-n8n-bridge`

Then activate **Lead Qualification n8n Bridge** in WordPress → Plugins.

## 2) Add config in `wp-config.php`

```php
define('ILQ_N8N_WEBHOOK_URL', 'https://your-n8n-domain.com/webhook/lead-qualification');
define('ILQ_N8N_WEBHOOK_SECRET', 'replace-with-long-random-secret-32-chars-or-more');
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

// Optional: allow non-HTTPS only for localhost testing (default false — keep false on production)
define('ILQ_N8N_ALLOW_INSECURE_LOCAL', false);

// Optional: enable info logs (default false)
define('ILQ_N8N_DEBUG_LOG', false);

// Optional: rate limiting (default 8 submissions per IP per 300 seconds)
define('ILQ_N8N_RATE_LIMIT', 8);
define('ILQ_N8N_RATE_WINDOW', 300);