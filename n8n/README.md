# n8n Workflow Imports

Import the JSON files in this folder into your n8n instance.

1. Import `instant-lead-qualification-workflow.json` as the main workflow.
2. Set the webhook path and secret in the Webhook node.
3. Configure the Twilio and SMTP credentials in n8n.
4. Import `error-workflow.json` as a separate workflow and attach it as the Error Workflow in the main workflow settings.
5. Copy `.env.example` to `.env` and fill in the required values.

Keep the workflow in production mode and ensure the form is excluding the webhook route from cache.
