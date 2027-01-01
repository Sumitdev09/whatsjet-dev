#!/bin/bash
set -euo pipefail
# Never start queue or schedule processes until the temporary database is available.
until [[ -e /run/whatsjet-review-ready ]]; do sleep 1; done
exec "$@"
