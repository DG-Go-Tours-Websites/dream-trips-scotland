#!/usr/bin/env bash
# Build locally, upload to Hostinger and publish. Run from Git Bash in the project folder.
# SSH asks for the password; nothing secret is stored here.
#
#   DEPLOY_HOST=user@server DEPLOY_PORT=65002 DEPLOY_DOMAIN=example.com bash deploy/hostinger/deploy.sh [--seed]
#
# Add --seed on the first publish to load the starting content.
set -euo pipefail

: "${DEPLOY_HOST:?set DEPLOY_HOST=user@server}"
: "${DEPLOY_DOMAIN:?set DEPLOY_DOMAIN}"
PORT="${DEPLOY_PORT:-65002}"
SEED="${1:-}"

cd "$(git rev-parse --show-toplevel)"
npm run build

# Everything git would track (so never .env, vendor or node_modules) plus the built assets.
{ git ls-files --cached --others --exclude-standard -z; find public/build -type f -print0; } |
    while IFS= read -r -d '' file; do
        if [ -f "$file" ]; then printf '%s\0' "$file"; fi
    done |
    tar --null -czf - --files-from=- |
    ssh -p "$PORT" "$DEPLOY_HOST" 'mkdir -p ~/apps/dream-trips-scotland && tar -xzf - -C ~/apps/dream-trips-scotland'

ssh -p "$PORT" "$DEPLOY_HOST" "bash ~/apps/dream-trips-scotland/deploy/hostinger/remote.sh '$DEPLOY_DOMAIN' $SEED"
