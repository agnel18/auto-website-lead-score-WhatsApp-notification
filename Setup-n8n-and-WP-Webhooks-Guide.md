# Setup n8n + WP Webhooks (Beginner Step-by-Step)

This guide is for beginners and uses the project files in this repository.

---

## Part 1) Run n8n with Docker (Windows beginner)

## 1. Install prerequisites

1. Install Docker Desktop: https://docs.docker.com/get-docker/
2. Open Docker Desktop and wait until it says Docker is running.
3. Open **PowerShell**.

---

## 2. PowerShell vs Terminal/CMD (important)

- **PowerShell** is the modern Windows shell (recommended here).
- **CMD/Terminal (cmd.exe)** is older.
- The line-break character differs:
  - CMD uses `^`
  - PowerShell uses backtick `` ` ``  
  If this is confusing, use a **single-line command**.

---

## 3. Start n8n (PowerShell, single-line)

Run this:

```powershell
docker volume create n8n_data
docker run -it --rm --name n8n-local -p 5678:5678 -e GENERIC_TIMEZONE="Asia/Kolkata" -e TZ="Asia/Kolkata" -e N8N_ENFORCE_SETTINGS_FILE_PERMISSIONS=true -e N8N_BASIC_AUTH_ACTIVE=true -e N8N_BASIC_AUTH_USER=admin -e N8N_BASIC_AUTH_PASSWORD=strongpassword -v n8n_data:/home/node/.n8n n8nio/n8n
```

Then open: http://localhost:5678

Login:
- User: `admin`
- Password: `strongpassword`

> Keep this PowerShell window open while n8n is running.

---

## 4. Useful Docker commands

Open a new PowerShell window:

```powershell
docker ps
docker logs n8n-local --tail 100
docker stop n8n-local
```

---

## Part 2) Import and fix workflow if nodes look disconnected

1. In n8n, create a **new empty workflow**.
2. Import file: `n8n/instant-lead-qualification-workflow.json`
3. Save workflow.
4. If canvas still looks disconnected:
   - Delete that workflow.
   - Create a brand-new workflow again.
   - Re-import the same file.
   - Zoom to fit (`-`/`+`) to ensure lines are visible.

### Expected node chain

`Webhook Trigger -> Clean Lead Data -> Score ICP -> Hot Lead?`

True branch:
`Send WhatsApp Alert -> Email Sales Alert -> Log Execution`

False branch:
`Send Auto Ack -> Log Execution`

If needed, connect manually by dragging between nodes in exactly that order, then save and export again.

---

## Part 3) Set up Webhook trigger in n8n

1. Open node **Webhook Trigger**.
2. Method: `POST`
3. Path: `lead-qualification`
4. Use **Production URL** for real WordPress traffic.
5. Activate workflow.

Copy the Production URL. You will paste it in WordPress.

---

## Part 4) WordPress setup (free method - recommended)

If WP Webhooks shows **WPForms Form Submitted** as Pro-only, use the custom plugin bridge in this repo.

### Step-by-step

1. Copy folder:
   - `wordpress-plugin/lead-qualification-n8n-bridge`
   - to your WordPress site: `wp-content/plugins/lead-qualification-n8n-bridge`
2. Activate plugin in **WordPress Admin -> Plugins**
3. In `wp-config.php`, add:
   - `ILQ_N8N_WEBHOOK_URL` (your n8n production webhook URL)
   - `ILQ_N8N_WEBHOOK_SECRET`
   - optional form id + field mapping (see plugin README)
4. Submit a test WPForms entry.
5. Confirm n8n receives the payload in executions.

Plugin docs:
- `wordpress-plugin/lead-qualification-n8n-bridge/README.md`

---

## Part 4B) Optional WP Webhooks Pro method

If you have WP Webhooks Pro, you can still use:
- **Settings -> WP Webhooks -> Send Data**
- Trigger: **WPForms -> Form submitted**
- Add n8n production webhook URL as target

---

## Part 5) Secret key setup (simple + safe)

For your n8n endpoint, use shared secret + timestamp + signature checks:

1. Create a random secret (32+ chars).
2. Put it in WordPress `wp-config.php`:
   - `define('ILQ_N8N_WEBHOOK_SECRET', 'your-long-random-secret');`
3. Put the same value in n8n env:
   - `WEBHOOK_SECRET=your-long-random-secret`
4. In n8n, add IF checks after Webhook:
   - Left: `{{$json.headers["x-webhook-secret"]}}`
   - Operator: equals
   - Right: `{{$env.WEBHOOK_SECRET}}`
5. Add replay window check:
   - `{{ Math.abs(Math.floor(Date.now() / 1000) - Number($json.headers["x-webhook-timestamp"] || 0)) <= 300 }}`
6. Verify HMAC signature in a Code node using:
   - `hash_hmac('sha256', timestamp + '.' + rawBody, WEBHOOK_SECRET)`
7. If any check fails -> stop flow / return unauthorized response.

---

## Part 6) End-to-end test checklist

1. Submit a real test form in WordPress.
2. In n8n Executions, confirm data arrived.
3. Confirm score is calculated.
4. Confirm WhatsApp sends for hot leads.
5. Confirm sales email + auto-ack behavior.
6. Test bad input (missing phone/email).
7. Test duplicate submission behavior.

---

## Official documentation used

- n8n Docker install:
  - https://docs.n8n.io/deploy/host-n8n/install-options/install-with-docker/
- n8n Docker Compose (recommended by n8n for self-hosting setups):
  - https://docs.n8n.io/deploy/host-n8n/install-options/install-using-docker-compose/
- n8n Webhook node (test vs production URL, auth, options):
  - https://docs.n8n.io/integrations/builtin/core-nodes/n8n-nodes-base.webhook/
- WP Webhooks overview:
  - https://wp-webhooks.com/docs/knowledge-base/how-to-use-wp-webhooks/
- WP Webhooks triggers (Send Data):
  - https://wp-webhooks.com/docs/knowledge-base/what-are-wp-webhooks-triggers/
- WP Webhooks with n8n:
  - https://wp-webhooks.com/docs/knowledge-base/send-wordpress-data-to-n8n-with-wp-webhooks/
- WPForms trigger page (shows availability):
  - https://wp-webhooks.com/integrations/wpforms/triggers/wpf_submit/
