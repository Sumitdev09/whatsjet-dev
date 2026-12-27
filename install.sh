#!/usr/bin/env bash
# Quick start for a fresh Ubuntu 24.04 VPS, including Oracle Cloud Ampere (arm64).
set -euo pipefail
cd "$(dirname "$0")"
if [[ $# -gt 1 ]] || [[ $# -eq 1 && $1 != --supabase ]]; then
    echo 'Usage: sudo bash install.sh [--supabase]' >&2
    exit 2
fi
if ! command -v docker >/dev/null || ! docker compose version >/dev/null 2>&1 || ! command -v python3 >/dev/null; then
    . /etc/os-release
    if [[ "$ID" != ubuntu || "$VERSION_ID" != 24.04 || "$EUID" != 0 ]]; then
        echo 'Install Python 3, Docker Engine and the Compose v2 plugin, then rerun this script.' >&2
        exit 1
    fi
    echo 'Installing Python 3 and Docker with the Ubuntu package manager.'
    apt-get update
    DEBIAN_FRONTEND=noninteractive apt-get install --no-remove -y python3 docker.io docker-compose-v2
    systemctl enable --now docker
fi
exec python3 vps.py install "$@"
