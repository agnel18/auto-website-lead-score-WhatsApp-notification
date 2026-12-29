# Instant Lead Qualification Guide

**Project**: auto-website-lead-score-WhatsApp-notification  
**Goal**: Automatically score Forminator form leads against your ICP and notify sales via WhatsApp + email in under 60 seconds.  
**Companion documents**:  
- [Checklist](./Instant-Lead-Qualification-Checklist.md)  
- [Setup Guide](./Setup-n8n-and-Forminator-Guide.md)  
- [README](./README.md)

---

## What This Project Achieves

1. Forminator form submission is sent via webhook to n8n
2. The lead is cleaned, mapped, and scored with transparent keyword rules
3. Hot and Warm leads trigger instant WhatsApp + email alerts to sales
4. Qualified leads receive an automatic thank-you email
5. Typical end-to-end time: under 10 seconds

---

## Architecture

```
Forminator Form
    │
    ▼
n8n Webhook (Production URL)
    │
    ▼
Config (Keywords & Field Map)
    │
    ▼
Clean & Map Fields
    │
    ▼
Score ICP (keyword rules)
    │
    ▼
Hot or Warm?
    ├── Yes → WhatsApp + Sales Email + Auto Ack
    └── No  → Log only
```

---

## Scoring Rules

Keywords are editable in the **Config** node (format: `keyword|points`).

Default logic also adds:
- +10 for company email domain (not Gmail/Yahoo/etc.)

**Thresholds**
- Hot ≥ 70
- Warm ≥ 40
- Cold < 40

Only Hot and Warm leads trigger notifications.

---

## Key Decisions

| Decision | Choice | Reason |
|----------|--------|--------|
| Form tool | Forminator (free) | Stores entries + native webhooks |
| Scoring | Rules-first + editable keywords | Fast, transparent, non-coder friendly |
| Notifications | WhatsApp + Email for Hot/Warm only | Speed + avoids spam |
| Auto-ack | Only for qualified leads | Reduces bot noise |
| Tool | n8n | Flexible and self-hostable |

---

## Critical Failure Points & Mitigations

| Area | Risk | Mitigation |
|------|------|------------|
| Webhook | Wrong URL or workflow inactive | Use Production URL + keep workflow Active |
| Field mapping | Forminator field IDs don’t match | Edit the Config node `fieldMap` |
| Scoring | Keywords outdated | Edit the Config node keywords list |
| Notifications | Missing credentials | Create SMTP + Twilio credentials in n8n |
| Env access | “access to env vars denied” | Set `N8N_BLOCK_ENV_ACCESS_IN_NODE=false` or hard-code values |
| Local testing | localhost rejected by Forminator | Use ngrok or a public URL |

---

## Recommended Next Steps

1. Follow the [Checklist](./Instant-Lead-Qualification-Checklist.md)
2. Import the workflow and connect Forminator
3. Test Hot, Warm, and Cold submissions
4. Move to a stable public URL for production
5. Optionally add an Error Workflow and AI scoring later
