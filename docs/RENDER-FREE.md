# Preview WhatsJet on Render Free

Choose the **Free** web service in [render-free.yaml](../render-free.yaml). The original [render.yaml](../render.yaml) is the paid disk configuration. Check the file path before approving any Blueprint.

This option runs a single Docker service. It needs a new, empty Supabase PostgreSQL project. Render provides no persistent disk on Free. Supabase keeps database records, sessions and an encrypted form key. Render generates a private deployment key to reopen this installation after sleep. Save the original key and the database backup securely together. Losing the key can prevent access to encrypted data.

## Start the preview

1. In Render's Blueprint setup, choose the public repository `Sumitdev09/whatsjet-dev`, branch `main` and Blueprint path `render-free.yaml`. If you have a pending plan, use it instead of creating a duplicate. Check that the plan shows only a free web service and no disk or paid resources.
2. Open the intended Supabase project and select **Connect → Session pooler**. Copy its Postgres URI on port **5432**, leaving the password placeholder as shown. You can do this directly in Supabase. ChatGPT database access is optional.
3. Supply these four values privately in Render. Do not put passwords in GitHub or chat.

| Field | Value |
| --- | --- |
| `SUPABASE_SESSION_URI` | Session pooler URI on port 5432 with the password placeholder intact |
| `SUPABASE_DB_PASSWORD` | The new project's database password |
| `ADMIN_EMAIL` | Your chosen WhatsJet administrator email |
| `ADMIN_PASSWORD` | A separate strong password, 12–72 bytes |

4. Launch the free service after reviewing the plan. If the Dashboard does not prompt for the values during approval, add all four under the web service's **Environment** and save and deploy. The first startup will fail until the settings are present. Leave the generated `WHATSJET_DEPLOY_KEY` and the preview flag intact.
5. Once Live, open the service URL with `/auth/login` and sign in. Verify `/central-console` opens. Save a copy of `WHATSJET_DEPLOY_KEY` in your password manager. Replace the initial `ADMIN_PASSWORD`, `ADMIN_EMAIL` and `SUPABASE_DB_PASSWORD` settings with the word `configured` in Render after the first successful setup. Keep `SUPABASE_SESSION_URI` with its placeholder and the original deployment key. The app uses its own database role on later starts.
6. For a restart check, redeploy and sign in again. Never connect another installation to this database with a different key. The installer refuses to overwrite an existing WhatsJet database.

## Limits

Render Free sleeps after 15 minutes with no incoming traffic. A cold start can take around a minute. Scheduled campaigns and queued tasks pause during sleep. Webhooks may time out. Common outgoing SMTP ports are blocked. Files on the web server can disappear at sleep, restart or redeployment. Use test data and keep originals of uploads. Keep this preview separate from customer traffic.

See [Render Free limits](https://render.com/docs/free) for monthly compute, build, bandwidth and outbound traffic limits. Supabase has separate quotas. Free hosting does not cover Meta messaging or other paid providers. Review usage and billing on each account.
