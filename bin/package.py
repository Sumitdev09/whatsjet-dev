"""Build the migration reference from a clean Git commit. No working-tree secrets."""
import io
import re
import subprocess
import sys
import zipfile
from pathlib import Path

root = Path(__file__).resolve().parents[1]
out = Path(sys.argv[1] if len(sys.argv) > 1 else "WhatsJet-Lovable.zip")
raw = subprocess.check_output(["git", "archive", "--format=zip", "HEAD"], cwd=root)
source = zipfile.ZipFile(io.BytesIO(raw))
prompt = source.read("docs/LOVABLE-PROMPT.txt").decode()
schema = source.read("database/postgresql.sql").decode()
# Export the table contract, not CREATE ROLE, credentials or user records.
ddl = schema[schema.index('CREATE TABLE "'):schema.index('INSERT INTO "countries"')]
reference = schema[schema.index('INSERT INTO "countries"'):schema.index('-- Activate this account')]
assert ddl.count("CREATE TABLE ") == 46 and ddl.count("ADD FOREIGN KEY") == 72
assert reference.count("INSERT INTO") == 2
intro = """# WhatsJet 7.2.5 migration reference

Read the task below before migrating. This is source for a rebuild. Preserve the original product and license requirements. The app requires server-side code. Do not substitute a marketing website.

## Source guide

- HTTP behavior is in routes, app/Yantrana/Components and app/Http/Middleware. The two CSV files in docs/migration map application routes and Blade templates. Review package routes separately.
- resources/views and the required public assets define the UI. public/dist includes distributed runtime files for which this release has no full build pipeline.
- database/structure.sql is a PostgreSQL reference, not an installer. Adapt it in a separate database. Database roles, identity provisioning, grants and client policies require deliberate implementation. database/reference.sql contains static country and role definitions only. Do not expose administrator capabilities to public signups.
- This export deliberately omits existing users, vendor dependencies, machine-specific configuration, caches, private keys, old upgrades, local development tools and server deployment SQL. The full Laravel source and server guide are at https://github.com/Sumitdev09/whatsjet-dev.
- Supabase credentials must be handled via secure inputs. Stop and report any unsupported external project connection before writing to a different backend.

## Task

"""
with zipfile.ZipFile(out, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=7) as archive:
    archive.writestr("IMPORT.md", intro + prompt)
    archive.writestr("database/structure.sql", "-- Design reference only. Do not run directly against production.\n" + ddl)
    archive.writestr("database/reference.sql", reference)
    for path in source.namelist():
        if path.endswith("/") or path.endswith(".map"):
            continue
        if not (path.startswith(("app/", "config/", "resources/", "public/", "routes/",
                                 "database/factories/", "database/seeders/", "bootstrap/",
                                 "docs/migration/", "locale/", "addons/"))
                or path in {"composer.json", "composer.lock", ".env.example", "artisan",
                            "app-boot-helper.php", "tailwind.config.js", "docs/LOVABLE-PROMPT.txt"}):
            continue
        if path.startswith(("bootstrap/cache/", "public/media-storage/")):
            continue
        if path != ".env.example" and re.search(r"(^|/)\.env|\.(?:key|pem|p12|pfx|log|zip)$", path, re.I):
            raise ValueError(path)
        data = source.read(path)
        if re.search(rb"-----BEGIN (?:[A-Z ]+ )?PRIVATE KEY-----|ghp_[A-Za-z0-9]{36}|sk_live_[a-zA-Z0-9]{20}", data):
            raise ValueError(path)
        archive.writestr(path, data)
with zipfile.ZipFile(out) as check:
    assert check.testzip() is None
    assert "public/index.php" in check.namelist() and "routes/web.php" in check.namelist()
    assert out.stat().st_size < 250_000_000
    print(out.name, len(check.namelist()), "files,", out.stat().st_size, "bytes")
