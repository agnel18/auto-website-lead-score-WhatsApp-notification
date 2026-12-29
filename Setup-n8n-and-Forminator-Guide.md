# Setup n8n + Forminator Webhooks (Beginner Step-by-Step)

This guide is for beginners and uses the project files in this repository.

---

## Part 1) Run n8n with Docker (Windows beginner)

### 1. Install prerequisites

1. Install Docker Desktop: https://docs.docker.com/get-docker/
2. Open Docker Desktop and wait until it says Docker is running.
3. Open **PowerShell**.

### 2. Start n8n (PowerShell)

```powershell
docker run -it --rm --name n8n-local `
  -p 5678:5678 `
  -e GENERIC_TIMEZONE="Asia/Kolkata" `
  -e TZ="Asia/Kolkata" `
  -e N8N_BASIC_AUTH_ACTIVE=true `
  -e N8N_BASIC_AUTH_USER=admin `
  -e N8N_BASIC_AUTH_PASSWORD=strongpassword `
  -e WEBHOOK_SECRET=32characterlongpasswordforsafety `
  -e N8N_BLOCK_ENV_ACCESS_IN_NODE=false `
  -v n8n_data:/home/node/.n8n `
  n8nio/n8n
```

Then open: http://localhost:5678

Login:
- User: `admin`
- Password: `strongpassword`

> Keep this PowerShell window open while n8n is running.

### 3. Useful Docker commands

```powershell
docker ps
docker logs n8n-local --tail 100
docker stop n8n-local
```

---

## Part 2) Import the workflow

1. In n8n, create a **new empty workflow**.
2. Import file: `n8n/instant-lead-qualification-workflow.json`
3. Save the workflow.
4. Open the **Config (Keywords & Field Map)** node and review/adjust keywords if needed.
5. Create SMTP and Twilio credentials, then select them on the Email and WhatsApp nodes.
6. Activate the workflow.

### Expected node chain

`Webhook Trigger → Config → Clean & Map Fields → Has Mapping Error? → Score ICP → Hot or Warm?`

Qualified (Hot/Warm) branch:
`Email Sales Alert + Send WhatsApp Alert → Send Auto Ack → Log Execution`

---

## Part 3) Set up the Webhook in n8n

1. Open the **Webhook Trigger** node.
2. Method: `POST`
3. Path: `lead-qualification`
4. Copy the **Production URL**.
5. Make sure the workflow is **Active**.

---

## Part 4) Forminator setup (recommended)

1. Install and activate **Forminator** (free) on your WordPress site.
2. Create or edit your form.
3. Go to **Integrations → Webhook**.
4. Paste the n8n **Production URL**.
5. Save.
6. Submit a test entry.
7. Confirm it appears in n8n Executions and in Forminator → Submissions.

### Why Forminator?
- Free and stores all submissions inside WordPress
- Native webhook support (no paid add-on)
- Easy for non-technical users

---

## Part 5) End-to-end test checklist

1. Submit a real test form in Forminator.
2. In n8n Executions, confirm data arrived.
3. Confirm score is calculated (Hot / Warm / Cold).
4. Confirm WhatsApp + sales email fire for Hot/Warm leads.
5. Confirm the lead receives the auto-ack email.
6. Test a low-quality / cold submission (should not spam sales).

---

## Official documentation

- n8n Docker: https://docs.n8n.io/hosting/installation/docker/
- n8n Webhook node: https://docs.n8n.io/integrations/builtin/core-nodes/n8n-nodes-base.webhook/
- Forminator Webhooks: https://wpmudev.com/docs/wpmu-dev-plugins/forminator/#webhooks
