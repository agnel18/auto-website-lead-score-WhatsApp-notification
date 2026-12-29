# Instant Lead Qualification Checklist

**Project**: auto-website-lead-score-WhatsApp-notification  
**Goal**: Capture Forminator form submissions → score against ICP → instant WhatsApp + email notification to sales in under 60 seconds.  
**Companion documents**:  
- [Setup Guide](./Setup-n8n-and-Forminator-Guide.md)  
- [README](./README.md)

> Use this checklist in a new session. Check items as you complete them.

---

## Phase 0 – Prerequisites

- [ ] n8n instance ready (self-hosted via Docker or Cloud)
- [ ] Forminator installed and a form created
- [ ] Twilio WhatsApp credentials available (sandbox is fine for testing)
- [ ] Sales WhatsApp number confirmed
- [ ] SMTP credentials ready (any provider)
- [ ] Read the README once

---

## Phase 1 – Form & Webhook Capture

- [ ] Forminator form has fields: First Name, Company, Email, Phone, Message
- [ ] Webhook integration added in Forminator pointing to n8n **Production** URL
- [ ] Workflow is Active in n8n
- [ ] Test submission appears in n8n Executions within seconds
- [ ] Test submission is stored in Forminator → Submissions

---

## Phase 2 – n8n Workflow

- [ ] Import `instant-lead-qualification-workflow.json`
- [ ] Config node keywords reviewed
- [ ] SMTP credential created and selected on both email nodes
- [ ] Twilio credential created and selected on WhatsApp node
- [ ] WhatsApp From/To numbers set
- [ ] Workflow activated
- [ ] Error path tested (bad/missing data)

---

## Phase 3 – Scoring

- [ ] Keywords in Config node match your ICP
- [ ] Hot ≥ 70, Warm ≥ 40, Cold < 40 thresholds confirmed
- [ ] Test with a clear Hot lead
- [ ] Test with a Cold / low-intent lead
- [ ] Score + reasons appear correctly in executions

---

## Phase 4 – Notifications

- [ ] Hot/Warm lead triggers WhatsApp to sales
- [ ] Hot/Warm lead triggers formatted sales email
- [ ] Qualified lead receives auto-ack email
- [ ] Cold lead does **not** trigger sales alerts or auto-ack
- [ ] End-to-end time under 60 seconds (usually < 10 s)

---

## Phase 5 – Hardening & Production

- [ ] Credentials stored in n8n Credentials (not only env vars)
- [ ] Public webhook URL uses HTTPS (not ngrok free for production)
- [ ] Error Workflow attached (optional but recommended)
- [ ] Workflow JSON committed (secrets removed)
- [ ] README and this checklist updated

---

## Success Criteria

- [ ] Hot/Warm lead → WhatsApp + sales email + auto-ack in under 60 seconds
- [ ] Cold lead does not spam sales
- [ ] Submissions visible in both Forminator and n8n
- [ ] Failures are visible in n8n Executions
