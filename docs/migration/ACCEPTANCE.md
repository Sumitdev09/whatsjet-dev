# WhatsJet acceptance plan

Use two test vendors, a restricted team member and a separate administrator on staging. Check the original and migrated apps using the same inputs. Track expected and actual results per route in [routes.csv](routes.csv) and per template in [views.csv](views.csv). These are inventories, not claims that every item passed. The route inventory comes from Laravel's application routes with package routes excluded. Also review package authentication and billing callbacks. Keep diagnostics private.

| Area | Minimum proof before launch |
| --- | --- |
| Authentication | Encrypted login, logout, failed login, password recovery, two-factor challenge, inactive account and session expiry. No public administrator signup. |
| Tenancy | Verify central and vendor dashboards, new registration, invite, permission changes and revocation. Change IDs in URLs and API calls between vendors and verify denial. |
| Contact management | Import and export a test spreadsheet. Add, edit and delete a contact with labels, groups and custom fields. Refresh and check search, time zones, opt-out and duplicate detection. |
| WhatsApp | Connect a test number. Confirm token handling, template language and approval, an outbound message, inbound reply, media, read receipts and webhook retry without duplication. |
| Shared inbox | Exercise assignment, notes, unread count, agent visibility, real-time updates, the service window and supported calling workflows. |
| Campaigns and automation | Exercise scheduled and cancelled sends, queue restarts, retries, rate limits, opt-out, flow triggers, fallback, timeouts, report counts and media storage. |
| Billing | Check currency, plans, trial, credits, manual subscriptions and configured payment providers using sandbox events. Replay an event and verify a single charge or credit. |
| Content | Compare original homepage choices, sign-in, light and dark modes, responsive navigation, branding, pages, translations, RTL and error states. No invented prices or support contact. |
| APIs and operations | Test vendor and mobile API authentication, error handling, webhook signatures, export privacy, scheduler timing, SMTP, licensing, persistent uploads, backups and a restore. |

## Reproducible local checks

Use a disposable database **before** activating the first administrator. Never point test runs at production. The additional tests wrap data changes in transactions. Auto-increment sequences can advance. The legacy feature suite includes destructive database refreshes and is not part of this check.

```sh
bash bin/check
WHATSJET_DISPOSABLE_TEST=yes php vendor/bin/phpunit tests/Local
```

The local checks cover homepage availability, representative route names, schedule discovery, encrypted administrator login, dashboard rendering, campaign list and vendor registration statistics, contact storage and separation, and HTTP responses for vendor pages. Page responses do not verify every interaction or external delivery.
