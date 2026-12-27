#!/usr/bin/env bash
# Run from the project root (Git Bash): bash deploy/deploy.sh
set -euo pipefail

SERVER=root@2.28.79.172
KEY=$HOME/.ssh/id_hetzner
APP=/var/www/chat.mesiarm.sk

# the public Pusher key and cluster get built into the JavaScript
npm run build

# Pusher credentials from the local .env; the server uses them only when it creates its own .env.
grep '^PUSHER_APP_' .env | tr -d '\r' |
    ssh -i "$KEY" "$SERVER" "mkdir -p $APP && umask 077 && cat > $APP/.env.pusher"

# Tracked and new files (never .env or the local database) plus the built assets.
{ git ls-files -co --exclude-standard | while read -r f; do [ -e "$f" ] && echo "$f"; done; find public/build -type f; } |
    tar -czf - -T - |
    ssh -i "$KEY" "$SERVER" "cd $APP && rm -rf app config database resources routes public/build && tar -xzf - && bash deploy/server-setup.sh"
