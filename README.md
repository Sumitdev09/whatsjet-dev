# WhatsJet for Oracle Cloud and Linux VPS

This separate **workspace-ui** edition is based on WhatsJet 7.2.5 at [2c64ab4](https://github.com/Sumitdev09/whatsjet-dev/commit/2c64ab4bd0f4f841dba503252d14c3a8950e0b6f). It keeps the Laravel app, green theme, mobile layouts, inbox and branding controls. A new installation starts with a new administrator and no customer records.

## Quick start

Use a fresh **Ubuntu 24.04 LTS** VM with a public IP. Choose ARM64 or x86-64. For a small installation, allow at least 2 GB RAM and 15 GB free disk space for the build and initial data. On Oracle, check that the VM, disk and IP fit your free allowance before provisioning.

1. Point a DNS A record such as `app.example.com` to the VM's public IP. Only publish an AAAA record if IPv6 works. Allow incoming TCP **80** and **443** in the cloud firewall and VM firewall. On Oracle, check the subnet security list or network security group and the VM's own firewall. Restrict SSH to your IP. Keep ports 5432 and 10000 closed to the public.
2. SSH into the VM and get the code. If you uploaded and extracted the ZIP, change into the folder containing `install.sh` and skip the download commands.

   ~~~bash
   sudo apt-get update
   sudo apt-get install -y git
   git clone --single-branch --branch workspace-ui https://github.com/Sumitdev09/whatsjet-dev.git whatsjet-vps
   cd whatsjet-vps
   ~~~

3. Run **one** installer. The simplest option creates a separate PostgreSQL 17 database on this VM automatically.

   ~~~bash
   sudo bash install.sh
   ~~~

   To keep the database on Supabase instead, create a **new, empty** [Supabase project](https://supabase.com/dashboard/new). Choose **Connect → Session pooler** and copy the PostgreSQL URI on port 5432. Run the following command on your VM. Paste the URI and the new database password at the hidden prompts. The web dashboard link cannot serve as a database URI.

   ~~~bash
   sudo bash install.sh --supabase
   ~~~

4. Enter the domain, administrator email and a new password at the prompts. The first Docker build can take several minutes. If TLS certificate issuance is still pending, run `sudo python3 vps.py status` after DNS settles.
5. Visit `https://YOUR-DOMAIN/auth/login`. Sign in with that email and password. Complete vendor product registration for this hostname if prompted. Open **Configurations → Branding** for your name and logo. Review **Website & policies** and plan prices before accepting customers.

Use a valid LivelyWorks license for the new deployment. Confirm domain and white-label rights with the seller.

## What runs on the server

- The script installs Python 3, Docker Engine and Compose v2 if missing on Ubuntu 24.04. On another Linux distribution, install them yourself first. Use a VM where ports 80 and 443 are free.
- Apache runs PHP 8.4 with the locked application dependencies. Caddy handles public HTTPS. Supervisor runs the scheduler and queue worker. No additional cron entry is needed.
- The installer creates the private `whatsjet` schema and application role. It refuses to overwrite an existing WhatsJet installation. Supabase mode uses TLS and a session pooler. Keep the schema out of the Data API. Laravel manages user accounts.
- Docker volumes keep application keys, uploads and sessions across restarts. The local PostgreSQL option uses its own data volume. The running web app uses a limited database role.

## Before inviting customers

Your Render service and data stay separate. Old brand settings, uploads, users, contacts, custom text, provider credentials and messages are installation data. They are not copied. Set up email delivery, WhatsApp Business, Meta webhooks and any payments or real-time chat services you use. Use the new HTTPS hostname for provider callback URLs. Test each integration with test accounts before sending real messages or accepting payments.

## Connect leads from a CRM

1. Sign in as the **business workspace owner** and open **Contacts → CRM sync**. Use your own HTTPS domain. The public code repository contains no preconfigured keys.
2. Select **Copy CRM prompt** and give the text to your CRM developer or coding tool. It already contains the correct workspace URL. A [generic copy](resources/crm-master-prompt.txt) is also available. Replace `WHATSJET_WEBHOOK_URL` in that copy with the URL from the settings page.
3. Select **Generate key**. Paste it directly into your CRM's secure server-side integration settings. You can copy it until you leave the page. If you lose it, rotate it and update the CRM immediately. Revoking a key stops delivery and keeps existing contacts.
4. Run the CRM connection test. A successful response says `connected` and creates no contact. Send one fictional lead to your isolated test workspace. Confirm one **CRM Leads** group, one **New Contact** label and the correct source label in Contacts. Send the same event again and verify that only one contact exists.
5. Enable live delivery only on a persistent installation with an authorized CRM. Keep the CRM's Meta connection and access tokens on its own server. WhatsJet accepts normalized leads from that CRM. Do not register this URL as the raw Meta webhook.

Each new event adds the corresponding **Meta Lead Ads**, **Website Form** or **CRM** label. Matching uses the phone number within that workspace. The bridge fills an empty name, preserves existing names, consent and blocks, and creates no outbound messages. New imports start opted out with bots disabled. No automatic marketing consent is inferred.

The page shows contact capacity and last successful delivery. Refresh it after testing. The workspace plan must include API and Webhook Access. The default free plan allows two contacts. The CRM should retain failed events until the issue is resolved. Idempotency receipts use keyed digests and expire after 30 days, with cleanup on subsequent deliveries. The API shares a 60-request-per-minute limit per originating IP. See the prompt above for the JSON format, error codes and retry rules.

### Updating an existing workspace-ui VPS

For an existing installation tracking this branch, start in the original installation directory. Check `git branch --show-current` and review local changes first. Back up Supabase separately if using it. Then run the following commands, stopping on any error.

~~~bash
sudo python3 vps.py backup
git pull --ff-only
sudo python3 vps.py update
sudo python3 vps.py status
~~~

On startup the PostgreSQL installer adds two private tables for keys, counters and deduplication. It leaves current contacts in place. Keep the same app key, volumes and environment. Do not run the fresh installer on a live database. For an older branch or ZIP installation, review and merge the workspace-ui changes into your deployment before rebuilding.

## Maintenance

Run these commands in the same project folder.

| Task | Command |
| --- | --- |
| Check containers and HTTPS | `sudo python3 vps.py status` |
| View recent logs locally | `sudo python3 vps.py logs` |
| Stop without deleting data | `sudo python3 vps.py stop` |
| Start an installed copy | `sudo python3 vps.py start` |
| Create a private backup | `sudo python3 vps.py backup` |
| Rebuild after reviewing updates | `git pull --ff-only` then `sudo python3 vps.py update` |

Keep `.env.vps` and `vps-backups` private. Use a clean GitHub ZIP for sharing code. Back up while the site is quiet and before updates. Encrypt backups, store them off the VM and test restoring to another machine. The backup contains keys, uploads and settings. Local database mode also includes a PostgreSQL dump and role definitions. In Supabase mode, back up the hosted database separately. Never run `docker compose down -v` on a site you intend to keep.

If setup stops, correct the reported issue and retry the same command in the same folder. After the admin was created, use `sudo python3 vps.py start`. Check DNS, both firewalls, Caddy logs and the system clock if HTTPS fails. A new machine needs the matching application keys, data volume and database backup to recover an old installation.

## Development

The root Compose stack is the VPS stack. The local MariaDB sandbox now uses `compose.dev.yaml` through `bash bin/dev`. Use another checkout for development. The [original documentation](README-original.md) is retained for reference. Its other hosting instructions do not apply to this VPS installation. AI coding tools can edit this source. Deployment requires a server that supports Docker and long-running processes.
