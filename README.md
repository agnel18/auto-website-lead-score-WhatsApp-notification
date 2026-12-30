# Instant Lead Qualification

**Forminator → n8n → Instant scoring + WhatsApp + Email alerts**

Qualify website leads in under 10 seconds. Hot and Warm leads trigger immediate WhatsApp + email alerts to sales, plus an automatic thank-you email to the prospect.

Workflow file: `instant-lead-qualification-workflow.json`

**Typical result**: Form submitted → sales email + WhatsApp + auto-reply delivered in under 10 seconds.

## 🎥 Project Demo

### Watch the automation in action

[![Instant Lead Qualification – n8n WhatsApp Automation](https://img.youtube.com/vi/V3HxVZlvJ8g/maxresdefault.jpg)](https://www.youtube.com/watch?v=V3HxVZlvJ8g)

▶ **[Watch the Full Demo on YouTube](https://youtu.be/V3HxVZlvJ8g)**

See how a website enquiry triggers lead scoring, instant WhatsApp and email notifications, and an automatic customer acknowledgement — all in under 10 seconds.

## Why Forminator?

We use **Forminator** (free) because it:

- Stores every submission inside WordPress (unlike WPForms Lite)
- Has a native Webhook integration (no paid add-on required)
- Is actively maintained and easy for non-technical users
- Lets you design multi-field forms without coding

---

## Quick Start (Docker)

### 1. Start n8n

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
  -e TWILIO_ACCOUNT_SID=ACxxxxxxxx `
  -e TWILIO_AUTH_TOKEN=your_auth_token `
  -e TWILIO_WHATSAPP_FROM=whatsapp:+14155238886 `
  -e SALES_WHATSAPP_NUMBER=whatsapp:+971531547719 `
  -v n8n_data:/home/node/.n8n `
  n8nio/n8n
```

> Replace the placeholder values (`strongpassword`, `32characterlongpasswordforsafety`, `ACxxxxxxxx`, `your_auth_token`, and the WhatsApp numbers) with your own.

### 2. Import the workflow

1. Open http://localhost:5678
2. Import `instant-lead-qualification-workflow.json`
3. Open the **Config (Keywords & Field Map)** node and adjust keywords if needed
4. Create / select your SMTP and Twilio credentials inside the email and WhatsApp nodes

### 3. Connect Forminator

1. In Forminator → your form → Integrations → Webhook
2. Paste the **Production** webhook URL from the n8n Webhook node
3. Save and test

---

## Secrets & Credentials Explained

| Secret / Credential | Where to get it | Why it matters | Where it is used |
|---------------------|-----------------|----------------|------------------|
| **N8N_BASIC_AUTH_USER / PASSWORD** | You choose | Protects the n8n editor | Docker `-e` flags |
| **WEBHOOK_SECRET** | Generate a long random string | Extra protection for the webhook | Docker `-e` |
| **TWILIO_ACCOUNT_SID** | Twilio Console → Account Info | Identifies your Twilio account | Docker `-e` or n8n Credential |
| **TWILIO_AUTH_TOKEN** | Twilio Console → Account Info | Authenticates API calls | Docker `-e` or n8n Credential |
| **TWILIO_WHATSAPP_FROM** | Twilio WhatsApp Sandbox or approved number | The number that sends alerts | Docker `-e` or hard-coded in node |
| **SALES_WHATSAPP_NUMBER** | Your WhatsApp number | Where alerts are delivered | Docker `-e` or hard-coded in node |
| **SMTP credentials** | Your email provider (Hostinger, Gmail, SendGrid, etc.) | Sends sales alerts and auto-replies | Email nodes → Credentials |

### Email provider note
This project was tested with **Hostinger** SMTP.  
You can use any provider you are comfortable with. Just create an SMTP credential in n8n and select it on both email nodes.

### How to create credentials in n8n
1. Go to **Credentials** → **New**
2. Choose **SMTP** or **Twilio**
3. Fill in the details
4. Select the credential inside the corresponding nodes

> Prefer storing Twilio and SMTP secrets in the n8n Credentials UI rather than environment variables when possible.  
> Never commit real secrets to GitHub.

---

## Workflow Steps Explained

| Step | Node | Purpose | Why it matters |
|------|------|---------|----------------|
| 1 | **Webhook Trigger** | Receives the form submission from Forminator | Entry point of the entire automation |
| 2 | **Config (Keywords & Field Map)** | Holds editable keywords (`keyword|score`) and field mapping | Non-coders can change scoring rules and form field names without touching code |
| 3 | **Clean & Map Fields** | Maps Forminator fields and normalizes phone numbers | Makes the rest of the workflow reliable |
| 4 | **Has Mapping Error?** | Stops bad/incomplete submissions early | Prevents garbage data from being scored or emailed |
| 5 | **Score ICP** | Applies keyword rules and calculates Hot / Warm / Cold | Core qualification logic |
| 6 | **Hot or Warm?** | Routes only qualified leads to notifications | Avoids spamming on low-quality submissions |
| 7 | **Email Sales Alert** | Sends a formatted email to the sales team | Sales sees the lead + score within seconds |
| 8 | **Send WhatsApp Alert** | Sends a WhatsApp message to sales | Fastest notification channel |
| 9 | **Send Auto Ack (Qualified Only)** | Sends a thank-you email to the prospect | Professional follow-up only for real leads |
| 10 | **Log Execution / Log Error** | Records the outcome | Debugging and audit trail |

---

## Customizing Scoring

Edit the **Config** node. One keyword per line:

```
manufacturing|35
industrial|35
6203|20
bulk|20
urgent|15
procurement|10
```

---

## Production Recommendations

- Replace ngrok with a real domain + HTTPS
- Attach an Error Workflow that emails you on failure
- Prefer n8n Credentials over environment variables for Twilio/SMTP
- Consider an optional AI scoring step later

---

## Troubleshooting

| Problem | Likely cause | Fix |
|---------|--------------|-----|
| Webhook returns 404 | Workflow is not Active, or you’re using the Test URL | Activate the workflow and use the **Production** URL in Forminator |
| “access to env vars denied” | `N8N_BLOCK_ENV_ACCESS_IN_NODE` is true | Add `-e N8N_BLOCK_ENV_ACCESS_IN_NODE=false` and restart the container, or hard-code the values in the node |
| WhatsApp not received | Sandbox not joined, or wrong From/To number | Join the Twilio sandbox from your phone and double-check the numbers |
| Email not sending | SMTP credential missing or wrong | Create/select a valid SMTP credential on both email nodes |
| Score is always 0 or Cold | Field mapping doesn’t match Forminator field IDs | Check the Config node `fieldMap` and the actual keys in the webhook body |
| Forminator says “invalid Webhook URL” | Using `localhost` | Use a public URL (ngrok or real domain) |

---

## Need something similar?

If you need custom automations like this (lead scoring, instant WhatsApp/email alerts, CRM workflows, etc.), feel free to reach out.

---

**Status**: Demo-ready