# Instant Lead Qualification Guide

**Project**: auto-website-lead-score-WhatsApp-notification  
**Goal**: Automatically score website form leads against your ICP and notify sales via WhatsApp + email in under 60 seconds.  
**Companion documents**:  
- [Checklist](./Instant-Lead-Qualification-Checklist.md)  
- [README](./README.md)

This guide explains the architecture, scoring rules, decisions, and failure mitigations. Use the Checklist for step-by-step execution.

---

## What This Project Achieves

It turns any website form into an Instant Lead Qualifier:

1. Form submission is captured via webhook
2. The lead is scored against simple, transparent ICP rules
3. Sales receives an instant WhatsApp alert (and email) with score + summary
4. The lead receives an automatic acknowledgement
5. Target end-to-end time: under 60 seconds

This fixes the “leaky front of the funnel” and is designed to be reusable across different websites and industries.

---

## Architecture

```
Website Form
    │
    ▼
Webhook (Production URL + Secret Key)
    │
    ▼
n8n Workflow
    ├── Extract & normalise fields
    ├── Score (Rules-first Code node)
    ├── [Optional] AI enrichment (non-blocking)
    ├── IF Hot / Warm / Cold
    ├── WhatsApp notification (primary)
    ├── Email notification + auto-ack (parallel)
    ├── Optional logging (Google Sheet / CRM)
    └── Error Workflow → Admin alert
```

**Recommended MVP**: Rules-only scoring + dual notification. Add enrichment later once the core path is reliable.

---

## Scoring Rules

Implement these in an n8n Code node.

| Rule | Points | Notes |
|------|--------|-------|
| Industrial / manufacturing / target industry keywords or company | +35 | Core fit |
| Bulk / quantity / wholesale / specs / custom mentioned | +20 | Higher value |
| Target geography or export intent | +20 | Adjust to your market |
| Urgency keywords (urgent, ASAP, downtime, production stop) | +15 | Time-sensitive |
| Company domain email (not free providers) | +10 | Serious buyer signal |
| Relevant role (purchasing, procurement, manager, engineer, owner) | +10 | Decision maker |
| Personal / consumer / hobby / very low quantity | −20 | Deprioritise |

**Thresholds**
- Hot ≥ 70 → Instant WhatsApp priority alert
- Warm 40–69 → Standard notification
- Cold < 40 → Auto-ack only

**Example hot lead** (should score 85–100):  
“Need 500 units for factory, urgent, company email, procurement role, target region mentioned.”

---

## Key Decisions

| Decision | Choice | Reason |
|----------|--------|--------|
| Scoring | Rules-first | Fast, predictable, cheap, easy to debug |
| Notification | Dual (WhatsApp + email) | Higher delivery reliability |
| Enrichment | Optional / non-blocking | Protects the <60s target |
| Tool | n8n | Flexible, self-hostable or cloud |
| Error handling | Dedicated Error Workflow | Prevents silent failures |

---

## Critical Failure Points & Mitigations

| Area | Risk | Mitigation |
|------|------|------------|
| Webhook | Wrong URL, secret mismatch, workflow not active | Always use Production URL, exact secret match, activate workflow |
| Duplicate submissions | Same lead is resent or retried and triggers multiple alerts | Add idempotency / dedupe checks before notification |
| Data quality | Blank fields, bad phone/email, malformed payloads break processing | Validate required fields before scoring and before sending messages |
| Notification | WhatsApp delivery issues or sales not monitoring | Dual channel + phone normalisation + failure alert |
| Latency | Enrichment or AI slows the flow | Rules-first; make enrichment optional |
| Provider limits | WhatsApp or SMTP rate limits / outages prevent delivery | Add retry logic, fallback recipient, and admin alert |
| Caching | Cache plugins block real-time hooks | Exclude form and webhook paths |
| Spam / bots | Fake or low-quality leads create noise | Basic anti-bot checks, rate limits, and validation |
| Reliability | Silent failures | Error Workflow + retries + monitoring |

---

## Recommended n8n Node Sequence

1. Webhook / Form Trigger (Production URL + Secret)
2. Set / Edit Fields (clean data, extract domain, normalise phone)
3. Code node (scoring rules)
4. (Optional) AI node with error continue
5. IF node (score ≥ 70)
6. WhatsApp node
7. Email nodes (sales alert + lead auto-ack)
8. Optional Google Sheets log
9. Separate Error Workflow

---

## How to Start

1. Open the [Checklist](./Instant-Lead-Qualification-Checklist.md)
2. Complete Phase 0
3. Build the workflow following the sequence above
4. Test with dummy hot and cold leads
5. Measure latency and adjust

---

## Next Steps After MVP

- Review real leads and refine scoring rules
- Add enrichment if needed
- Connect to a CRM
- Export and version the n8n workflow JSON

---

**Companion files**:  
- [Checklist](./Instant-Lead-Qualification-Checklist.md) – step-by-step  
- [README](./README.md) – overview and setup
