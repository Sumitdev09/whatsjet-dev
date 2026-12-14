# Put WhatsJet online

This setup keeps the original Laravel app. Supabase stores your database. Render runs the app and gives you an HTTPS address. You can close the Lovable prompt. If you want to answer it, choose **Host it elsewhere**.

## 1. Create one empty database

[Create a new Supabase project](https://supabase.com/dashboard/new). Name it **whatsjet**, choose a nearby region and save the generated database password in a password manager. Wait until the project is ready. Open **Connect → Session pooler**. Copy the **URI** with port **5432**. Leave the password placeholder unchanged.

The installer sets up the tables inside this project. Skip the SQL editor. Keep this database separate from any existing app.

## 2. Start the web app

[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/Sumitdev09/whatsjet-dev)

Sign in to Render. If prompted for a Blueprint name, use **whatsjet**. The source is the public development repository, `Sumitdev09/whatsjet-dev`, branch `main`. Render reads `render.yaml`. Leave the service settings as supplied.

Enter the following values **only in Render**. Keep passwords out of GitHub, chat, screenshots and the ZIP.

| Field | What to paste |
| --- | --- |
| `SUPABASE_SESSION_URI` | The Session pooler URI you copied. It looks like `postgresql://postgres.PROJECTREF:[YOUR-PASSWORD]@aws-0-REGION.pooler.supabase.com:5432/postgres`. |
| `SUPABASE_DB_PASSWORD` | The database password you saved in step 1, exactly as generated. |
| `ADMIN_EMAIL` | Your email address for signing in to WhatsJet. |
| `ADMIN_PASSWORD` | A different password for WhatsJet. Generate a unique 20-character password and save it. |

Review the price of the **Starter** web service and **1 GB persistent disk** before confirming. Supabase has its own plan limits and billing. Deploy only if you accept these costs.

## 3. Sign in

When the web service shows **Live**, open its HTTPS address and add `/auth/login`. Sign in with your WhatsJet email and password. Your public homepage is the same address without that path.

After signing in, replace the four initial values in Render's **Environment** settings with the word `configured` and save together. This keeps the field names while removing the bootstrap passwords. The app uses a generated database login and keys on its persistent disk. Changing these four fields later does not reset the admin password. Keep your original database password in a password manager.

Before inviting customers, complete vendor license activation if required, configure email delivery, connect WhatsApp Business through Meta, verify the webhook and test a message in both directions. Configure and test payment providers if you use them. Check plan limits and backups. External accounts and permissions require their owners.

## What happens on startup

- The installer creates a separate `whatsjet_app` login and a private `whatsjet` schema with 46 tables, reference data, roles and the first administrator. Laravel manages sign-in. Leave this schema out of Supabase's exposed API schemas.
- Render starts Apache, a Laravel scheduler and a database queue worker. Uploads, local files, translations and keys use the persistent disk. A restart can end browser sessions.
- Back up **both** the Supabase database and the disk at `/var/lib/whatsjet` securely. The disk contains private encryption keys. Keep the service and disk together. A deployment with a blank disk refuses to overwrite an existing WhatsJet installation.
- Code changes in the public development repository require a manual deployment in Render. Review and test changes first. Keep private data, customer exports and service keys outside the repository.

## If startup stops

Read the first **WhatsJet startup failed** message in Render logs. Check that Supabase is active, the URI is for the Session pooler on port 5432 and the database password is correct. Save corrected values and retry with the same disk. An existing installation requires its matching disk or a supported migration. Never delete existing data to retry. For a custom domain, set `APP_URL` in Render to the new HTTPS origin after connecting the domain.
