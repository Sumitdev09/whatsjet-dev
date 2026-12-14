# Using WhatsJet with Lovable

The WhatsJet Deployment Hub chat reported zero credits, a failed attempt to enable Lovable Cloud, a placeholder number and example prices. A landing page does not contain the purchased app. Keep it separate from the migration.

## Choose the backend first

**For the original features and interface**, use [Laravel with Supabase PostgreSQL](SUPABASE.md) and edit the GitHub source with an agent that runs PHP and Bash. The app continues to authenticate users and enforce roles itself. There is no dependency on Lovable credits for this path.

**For editing within Lovable**, use a separate project. [Lovable's ZIP import](https://docs.lovable.dev/features/projects/import-project) rebuilds the application with TanStack Start, its built-in backend and a different authentication system. Its import wizard may not offer external Supabase. A native conversion requires implementation and acceptance testing. Do not connect it directly to the live Laravel database or expect existing sessions to transfer.

1. Check Lovable workspace usage first. Restore enough build credits or wait for a reset. An external database has separate billing and does not provide AI credits.
2. For your own Supabase, link the organization under **Connectors → Supabase**. From the new-project prompt select **+ → Databases → Supabase** and select a separate empty project. In an existing project look under **Settings → General → External Supabase**. [Connection guide](https://docs.lovable.dev/integrations/supabase).
3. For the guided ZIP migration, use **+ → Import project to Lovable → Upload code** and select `WhatsJet-Lovable.zip` from the release. Do not submit the seller's nested ZIP as an ordinary chat attachment. If the wizard requires the built-in backend, cancel before starting if external Supabase is required. Use the separate Supabase-connected project and share the source as reference if supported. Otherwise use the PHP path above. Connecting Supabase to the marketing page alone does not import any code.
4. Read the migration report. Paste [the prompt](LOVABLE-PROMPT.txt) in the project chat when it accepts instructions. The bundle includes the same instructions. Verify the assistant has access to the inventories. Do not accept a simulated inbox or made-up prices. Test each group in [the acceptance plan](migration/ACCEPTANCE.md).
5. If GitHub says “No installations available,” use **Install on new account** in Lovable and authorize the Lovable GitHub app for the intended account. This is independent of the ChatGPT GitHub connector. Use a new repository for Lovable sync to avoid replacing the Laravel source. [GitHub guide](https://docs.lovable.dev/integrations/github).

## What the import contains

The release ZIP is a source reference for migration. It contains the application and required distributed browser assets, schema structure, reference lists, feature inventories and a prompt. It excludes vendor dependencies, local settings, credentials, server state, historical upgrades and the default administrator insert. It is not the deployable PHP ZIP. Use the full source archive for PHP.

The SQL structure describes a fresh installation. No customer records or account passwords are supplied. A migration of real data requires a separate backup and an approved mapping. Do not upload live secrets or a SQL dump of user records to chat.
