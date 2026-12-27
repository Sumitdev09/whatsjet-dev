#!/usr/bin/env python3
"""WhatsJet production deployment for one Linux VM. Python 3 stdlib only."""
import argparse
import getpass
import json
import os
from pathlib import Path
import re
import secrets
import subprocess
import sys
import time
from datetime import datetime, timezone
from urllib import request, error

ROOT = Path(__file__).resolve().parent
CONFIG = ROOT / ".env.vps"
PROJECT = "whatsjet-vps"


def hostname(value):
    value = re.sub(r"^https://", "", value.strip().lower()).rstrip("/")
    if len(value) > 253 or not re.fullmatch(
            r"(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}", value):
        raise ValueError("Enter a public hostname such as app.example.com with no port or path.")
    return value


def pooler(value):
    # Keep just the connection target. A pasted URI password is never stored.
    match = re.fullmatch(
        r"postgres(?:ql)?://postgres\.([a-z0-9]{10,40})(?::[^@\r\n]*)?"
        r"@([a-z0-9-]+\.pooler\.supabase\.com):5432/postgres(?:\?[^\s]*)?", value.strip())
    if not match:
        raise ValueError("Use the Session pooler URI on port 5432 from a NEW Supabase project.")
    return "postgresql://postgres." + match[1] + "@" + match[2] + ":5432/postgres"


def credentials(settings):
    if not sys.stdin.isatty():
        raise ValueError("Run install from an interactive SSH terminal to keep passwords hidden.")
    uri, password = "", settings.get("WJ_PG_ROOT", "")
    if settings["WJ_DATABASE"] == "supabase":
        print("Use a new, empty Supabase project. Open Connect and select Session pooler.")
        uri = pooler(getpass.getpass("Paste the Session pooler URI (hidden): "))
        password = getpass.getpass("New Supabase database password (hidden): ")
    email = input("New WhatsJet admin email: ").strip()
    if not re.fullmatch(r"[^@\s]+@[^@\s]+\.[^@\s]+", email):
        raise ValueError("Enter a valid email address.")
    admin = getpass.getpass("New WhatsJet admin password (12–72 bytes): ")
    if not password or not 12 <= len(admin.encode()) <= 72 or admin == password:
        raise ValueError("Use separate database and admin passwords, with 12–72 bytes for the admin.")
    if admin != getpass.getpass("Repeat admin password: "):
        raise ValueError("The admin passwords did not match.")
    return {"ADMIN_EMAIL": email, "ADMIN_PASSWORD": admin, "SUPABASE_DB_PASSWORD": password,
            "SUPABASE_SESSION_URI": uri}


def save(settings):
    tmp = CONFIG.with_suffix(".vps.pending")
    with tmp.open("x", encoding="ascii") as f:
        for k, v in settings.items():
            print(k + "=" + v, file=f)
    tmp.replace(CONFIG)


def read_settings():
    if not CONFIG.is_file():
        raise ValueError("Missing .env.vps. For a new installation run python3 vps.py install.")
    values = dict(line.split("=", 1) for line in CONFIG.read_text().splitlines() if line)
    if (set(values) - {"WJ_DOMAIN", "WJ_DATABASE", "WJ_PG_ROOT", "WJ_READY"}
            or values.get("WJ_DATABASE") not in ("local", "supabase")
            or values.get("WJ_READY") not in ("yes", "no")
            or hostname(values.get("WJ_DOMAIN", "")) != values.get("WJ_DOMAIN")
            or (values["WJ_DATABASE"] == "local" and not re.fullmatch("[a-f0-9]{64}", values.get("WJ_PG_ROOT", "")))):
        raise ValueError("Invalid .env.vps. Restore the original file from your private backup.")
    return values


def compose(settings, *args, **options):
    files = ["-f", "docker-compose.yml"]
    if settings["WJ_DATABASE"] == "local":
        files.extend(["-f", "compose.postgres.yaml"])
    env = {k: v for k, v in os.environ.items() if not k.startswith(("WJ_", "COMPOSE_"))}
    return subprocess.run(["docker", "compose", "--env-file", str(CONFIG), "-p", PROJECT,
                           *files, *args], env=env, cwd=ROOT, check=True, **options)


def verify(domain):
    url = "https://" + domain
    print("Checking the public HTTPS site…", flush=True)
    for wait in (0, 2, 4, 8, 10):
        time.sleep(wait)
        try:
            for path, token in [("/up", b""), ("/", b"<html"), ("/auth/login", b"password")]:
                with request.urlopen(url+path, timeout=8) as r:
                    if r.status != 200 or not r.url.startswith(url+"/") or token not in r.read(1500000).lower():
                        raise ValueError("Unexpected response")
            print("Verified " + url + " and " + url + "/auth/login")
            return
        except (error.URLError, OSError, ValueError):
            pass
    raise ValueError("Containers started but HTTPS is unverified. Check DNS, VM firewall, Oracle ingress "
                     "and ports 80/443. Run python3 vps.py status after DNS propagates.")


def backup(settings):
    folder = ROOT / "vps-backups" / datetime.now(timezone.utc).strftime("%Y%m%d-%H%M%S")
    folder.mkdir(parents=True, mode=0o700)
    (folder / ".env.vps").write_bytes(CONFIG.read_bytes())
    if settings["WJ_DATABASE"] == "local":
        with (folder / "postgres.dump").open("xb") as out:
            compose(settings, "exec", "-T", "db", "pg_dump", "-U", "postgres", "-Fc", "postgres", stdout=out)
        with (folder / "roles.sql").open("xb") as out:
            compose(settings, "exec", "-T", "db", "pg_dumpall", "-U", "postgres", "--roles-only", stdout=out)
    else:
        print("Take a separate Supabase database backup. This archive contains only VPS state.")
    with (folder / "state.tar.gz").open("xb") as out:
        compose(settings, "exec", "-T", "app", "tar", "-czf", "-", "-C", "/var/lib/whatsjet", ".", stdout=out)
    print("Private files written to", folder, "— encrypt and store off the server.")


def main():
    os.umask(0o077)
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("command", choices=("install", "start", "status", "logs", "stop", "update", "backup"))
    parser.add_argument("--supabase", action="store_true", help="use a new Supabase project at first install")
    options = parser.parse_args()
    action = options.command
    if options.supabase and action != "install":
        parser.error("--supabase applies only to install")
    subprocess.run(["docker", "compose", "version"], check=True)
    subprocess.run(["docker", "info", "--format", "{{.ServerVersion}}"], check=True)
    if action == "install" and not CONFIG.exists():
        volumes = subprocess.check_output(["docker", "volume", "ls", "--format", "{{.Name}}"], text=True)
        if set(volumes.splitlines()) & {PROJECT+"_state", PROJECT+"_postgres"}:
            raise ValueError("Found existing VPS data. Restore .env.vps from its original folder. Nothing was reset.")
        settings = {"WJ_DOMAIN": hostname(input("Your public domain (example app.example.com): ")),
                    "WJ_DATABASE": "supabase" if options.supabase else "local", "WJ_READY": "no"}
        if not options.supabase:
            settings["WJ_PG_ROOT"] = secrets.token_hex(32)
        save(settings)
    settings = read_settings()
    print("Site:", settings["WJ_DOMAIN"], " Database:", settings["WJ_DATABASE"], flush=True)
    if options.supabase and settings["WJ_DATABASE"] != "supabase":
        raise ValueError("Existing setup uses local PostgreSQL. Refusing to switch database.")
    if action == "install" and settings["WJ_READY"] == "yes":
        raise ValueError("Already installed. Run python3 vps.py start or status. Existing users are unchanged.")
    if action in ("start", "update", "backup") and settings["WJ_READY"] != "yes":
        raise ValueError("Run install to finish initial setup.")
    compose(settings, "config", "--quiet")
    if action == "logs":
        compose(settings, "logs", "--tail", "80")
    elif action == "stop":
        compose(settings, "stop")
    elif action == "backup":
        backup(settings)
    elif action == "status":
        compose(settings, "ps", "--all")
        verify(settings["WJ_DOMAIN"])
    else:
        if action in ("install", "update"):
            compose(settings, "build", "app")
        if action == "install":
            data = credentials(settings)
            if settings["WJ_DATABASE"] == "local":
                compose(settings, "up", "-d", "--wait", "db")
            compose(settings, "run", "--rm", "-T", "--no-deps", "--entrypoint", "php",
                    "app", "deploy/vps-install.php", input=json.dumps(data).encode())
            del data
            settings["WJ_READY"] = "yes"
            save(settings)
        compose(settings, "up", "-d", "--wait")
        verify(settings["WJ_DOMAIN"])


if __name__ == "__main__":
    try:
        main()
    except (OSError, ValueError, subprocess.CalledProcessError, KeyboardInterrupt, EOFError) as exc:
        sys.exit("Setup stopped. " + (str(exc) or "No changes to existing accounts were requested."))
