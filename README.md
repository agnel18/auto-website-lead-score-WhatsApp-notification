# auto-website-lead-score-WhatsApp-notification

**Automated website lead scoring and instant WhatsApp (plus email) notification system.**

Captures form submissions, scores them against your Ideal Customer Profile (ICP), and alerts sales in under 60 seconds. Built with n8n.

---

## What This Project Achieves

When someone submits a form on your website:

1. The submission is captured via webhook
2. The lead is scored against simple ICP rules (industry, quantity, urgency, email domain, role, etc.)
3. Sales receives an **instant WhatsApp notification** (and email) with the score and summary
4. The lead receives an automatic acknowledgement
5. End-to-end time target: **under 60 seconds**

This is a reusable Speed-to-Lead / Instant Lead Qualifier system. It is intentionally generic so it can be plugged into any website that uses forms (WPForms, Typeform, custom forms, etc.).

## Features

- Rules-first ICP scoring (fast, predictable, low cost)
- Instant dual notification (WhatsApp + email)
- Optional AI enrichment (not on the critical path)
- Error workflow so failures are not silent
- Designed for n8n (self-hosted or cloud)
- Clear checklist and implementation guide included

## Project Structure

```
auto-website-lead-score-WhatsApp-notification/
├── README.md
├── Setup-n8n-and-WP-Webhooks-Guide.md
├── Instant-Lead-Qualification-Checklist.md
├── Instant-Lead-Qualification-Guide.md
├── wordpress-plugin/
│   └── lead-qualification-n8n-bridge/
├── .env.example
├── .gitignore
└── n8n/
    └── (export your workflow JSON here)
```

## Quick Start

1. Clone or download this repository
2. Copy `.env.example` to `.env` and fill in your values
3. Open **Instant-Lead-Qualification-Checklist.md** and start from Phase 0
4. Use **Instant-Lead-Qualification-Guide.md** as the reference for architecture, scoring rules, and decisions
5. Follow **Setup-n8n-and-WP-Webhooks-Guide.md** for beginner step-by-step setup
6. If WP Webhooks Pro is unavailable, use the free plugin in `wordpress-plugin/lead-qualification-n8n-bridge`
7. Test with a dummy hot lead and verify the WhatsApp alert arrives in under 60 seconds

## Prerequisites

- n8n instance (Cloud recommended for reliability, or self-hosted)
- Website form that can send a webhook (WPForms, Typeform, Gravity Forms, custom, etc.)
- WhatsApp Business API access or Twilio WhatsApp
- Email sending capability (SMTP or transactional provider)
- (Optional) OpenAI or similar API key if you want enrichment later

## Configuration

See `.env.example` for all variables.  
At minimum you need:

- Webhook secret
- WhatsApp / Twilio credentials
- Sales WhatsApp number
- Email SMTP settings

## Scoring Rules (Summary)

| Rule | Points |
|------|--------|
| Industrial / manufacturing / relevant industry keywords | +35 |
| Bulk / quantity / wholesale / specs mentioned | +20 |
| Target geography or export intent | +20 |
| Urgency keywords | +15 |
| Company domain email (not free email) | +10 |
| Relevant role (purchasing, manager, etc.) | +10 |
| Personal / consumer / low intent | −20 |

**Hot** ≥ 70 → Instant WhatsApp priority alert  
**Warm** 40–69 → Standard notification  
**Cold** < 40 → Auto-ack only

Full rules and example leads are in the Implementation Guide.

## Failure Mitigations (Built In)

- Rules-first scoring to protect the <60s target
- Dual notification (WhatsApp + email)
- Dedicated error workflow
- Phone number normalisation
- Clear guidance on webhook reliability and cache exclusions

## License

MIT (or your preferred license). Use and adapt freely for client projects or internal use.

---

**Next step**: Open `Instant-Lead-Qualification-Checklist.md` and begin Phase 0.
