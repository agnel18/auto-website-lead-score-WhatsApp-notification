# Instant Lead Qualification Checklist

**Project**: auto-website-lead-score-WhatsApp-notification  
**Goal**: Capture website form submissions → score against ICP → instant WhatsApp + email notification to sales in under 60 seconds.  
**Companion documents**:  
- [Implementation Guide](./Instant-Lead-Qualification-Guide.md)  
- [README](./README.md)

> Use this checklist in a new VS Code session. Check items as you complete them. Refer to the Implementation Guide for architecture, scoring rules, and decisions.

---

## Phase 0 – Prerequisites

- [ ] n8n instance ready (Cloud recommended, or self-hosted)
- [ ] Website form that can send a webhook (WPForms, Typeform, Gravity Forms, custom, etc.)
- [ ] WhatsApp Business API or Twilio WhatsApp credentials available
- [ ] Sales WhatsApp number(s) confirmed
- [ ] Email sending capability ready (SMTP or transactional)
- [ ] Copy `.env.example` to `.env` and fill in values
- [ ] Read the Implementation Guide once

---

## Phase 1 – Form & Webhook Capture

- [ ] Decide which form will trigger the workflow
- [ ] Ensure required fields exist: Name, Email, Phone, Company, Message (Role optional)
- [ ] Configure webhook to point to n8n Production URL
- [ ] Set matching Secret Key in both form and n8n
- [ ] Exclude form / webhook paths from any caching (important on LiteSpeed, Cloudflare, etc.)
- [ ] Add a duplicate-submission guard or idempotency check for retries/resends
- [ ] Validate required fields and reject malformed phone/email / blank spam submissions safely
- [ ] Add basic spam/bot protection (honeypot, rate limit, or form validation where possible)
- [ ] Test a real form submission and confirm it appears in n8n within seconds

---

## Phase 2 – n8n Workflow Foundation

- [ ] Create new workflow named “Instant Lead Qualification”
- [ ] Add Webhook or WPForms Trigger node
- [ ] Use **Production** webhook URL (not Test)
- [ ] Activate the workflow
- [ ] Create a separate Error Workflow that notifies you when something fails
- [ ] Add basic Set / Edit Fields node to clean incoming data
- [ ] Add idempotency / dedupe logic so webhook retries do not trigger duplicate WhatsApp emails
- [ ] Verify credentials and API tokens are valid and scheduled for rotation if needed
- [ ] Document fallback behavior if n8n is temporarily unavailable or workflow is disabled

---

## Phase 3 – Scoring Logic

- [ ] Add Code node with ICP scoring rules (see Guide)
- [ ] Implement thresholds:
  - Hot ≥ 70
  - Warm 40–69
  - Cold < 40
- [ ] Normalise phone numbers to E.164
- [ ] Extract email domain
- [ ] Test with a dummy hot lead
- [ ] Test with a dummy cold lead
- [ ] Log score + reasons for debugging

---

## Phase 4 – Notifications

- [ ] Configure WhatsApp node (Twilio or WhatsApp Business Cloud)
- [ ] Send priority alert for Hot leads to sales number
- [ ] Add parallel email notification to sales
- [ ] Add automatic acknowledgement email to the lead
- [ ] Test end-to-end latency (target < 60 seconds)
- [ ] Add fallback alert if primary notification fails
- [ ] Confirm fallback recipient(s) and sales contact mapping for wrong-number / missed lead cases
- [ ] Check provider rate limits and retry behavior for WhatsApp + SMTP failures
- [ ] Verify notification payload does not break when a field is missing or malformed

---

## Phase 5 – Optional Enrichment & Logging

- [ ] (Optional) Add AI enrichment node (make it non-blocking)
- [ ] (Optional) Log every execution to Google Sheets or simple CRM
- [ ] Ensure enrichment failures do not stop the notification

---

## Phase 6 – Testing & Hardening

- [ ] Hot lead test → WhatsApp arrives quickly with correct score
- [ ] Cold lead test → does not create false priority alerts
- [ ] Incomplete / spam submission handled safely
- [ ] Error workflow fires when you deliberately break something
- [ ] Review n8n execution logs
- [ ] Document the sales process for handling Hot alerts
- [ ] Test duplicate webhook retries and confirm only one sales alert is sent
- [ ] Test provider outage / rate limit behavior and confirm alerting still surfaces the issue
- [ ] Test malformed data (missing phone, bad email, empty message) and ensure safe fallback handling

---

## Phase 7 – Production Ready

- [ ] Credentials stored in n8n Credentials (not hardcoded)
- [ ] Workflow JSON exported and saved in the `n8n/` folder
- [ ] Basic monitoring in place
- [ ] Runbook written (who to contact if alerts stop)
- [ ] Scoring rules reviewed with sales after first real leads

---

## Success Criteria

- [ ] Hot lead triggers WhatsApp alert in under 60 seconds
- [ ] Lead receives automatic acknowledgement
- [ ] Dual notification (WhatsApp + email) works
- [ ] Failures are visible (error workflow)
- [ ] System is reusable on other websites

---

**Next**: Open the [Implementation Guide](./Instant-Lead-Qualification-Guide.md) for architecture and detailed rules.
