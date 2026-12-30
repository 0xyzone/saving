#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# Saving Portal Production Smart Deploy Script
# Connects via SSH alias `sumn` (or falls back to `suminshr@69.57.172.153`),
# activates the `saving` shell alias (Node 24 + /home/suminshr/saving), pulls
# `main`, inspects changed files between OLD_HEAD and NEW_HEAD, and runs only
# the required Composer, migration, and Vite build steps, finishing with
# `optimize:clear`, `optimize`, Reverb watchdog/restart, and maintenance off.
#
# Exit codes:
#   0 = Deployed successfully (or already up to date)
#   1 = Deployment command error
#   2 = SSH key authentication not configured on this device
#
# Usage:
#   ./scripts/deploy.sh                   # Auto-detect steps (with 10s client countdown)
#   ./scripts/deploy.sh --with-build      # Force npm run build on server
#   ./scripts/deploy.sh --skip-build      # Skip npm run build even if UI changed
#   ./scripts/deploy.sh --countdown=30    # Custom pre-deploy client countdown (seconds)
#   ./scripts/deploy.sh --skip-countdown  # Activate maintenance wall immediately
# ==============================================================================

FALLBACK_SSH_TARGET="suminshr@69.57.172.153"
BRANCH="${DEPLOY_BRANCH:-main}"
COUNTDOWN_SECONDS="${DEPLOY_COUNTDOWN_SECONDS:-10}"

FORCE_BUILD=false
SKIP_BUILD=false

for arg in "$@"; do
    case "$arg" in
        --with-build) FORCE_BUILD=true ;;
        --skip-build) SKIP_BUILD=true ;;
        --skip-countdown) COUNTDOWN_SECONDS=0 ;;
        --countdown=*)
            RAW_COUNTDOWN="${arg#*=}"
            if ! [[ "$RAW_COUNTDOWN" =~ ^[0-9]+$ ]]; then
                echo "Invalid --countdown value: ${RAW_COUNTDOWN} (must be non-negative integer)" >&2
                exit 1
            fi
            COUNTDOWN_SECONDS="$RAW_COUNTDOWN"
            ;;
        -h|--help)
            sed -n '3,22p' "$0"
            exit 0
            ;;
        *)
            echo "Unknown option: $arg" >&2
            exit 1
            ;;
    esac
done

info()  { printf "\033[1;34m[deploy]\033[0m %s\n" "$*"; }
ok()    { printf "\033[1;32m[  ok  ]\033[0m %s\n" "$*"; }
warn()  { printf "\033[1;33m[ warn ]\033[0m %s\n" "$*"; }

# Resolve SSH target: env override -> ~/.ssh/config `sumn` alias -> direct user@ip
if [ -n "${DEPLOY_SSH_HOST:-}" ]; then
    SSH_HOST="$DEPLOY_SSH_HOST"
else
    RESOLVED_HOST=$(ssh -G sumn 2>/dev/null | awk '/^hostname /{print $2; exit}' || true)
    if [ -n "$RESOLVED_HOST" ] && [ "$RESOLVED_HOST" != "sumn" ]; then
        SSH_HOST="sumn"
    else
        SSH_HOST="$FALLBACK_SSH_TARGET"
    fi
fi

# Verify non-interactive SSH key auth before running deploy
if ! ssh -o BatchMode=yes -o ConnectTimeout=8 "$SSH_HOST" true 2>/dev/null; then
    warn "SSH key authentication failed for '${SSH_HOST}' on this device."
    echo ""
    echo "To enable automatic deployment from this device:"
    echo "  1. If you don't have an SSH key yet, generate one:"
    echo "       ssh-keygen -t ed25519"
    echo "  2. Authorize your public key (~/.ssh/id_ed25519.pub or ~/.ssh/*.pub) on the server:"
    echo "       ssh-copy-id ${FALLBACK_SSH_TARGET}"
    echo "     (Or paste your .pub key in cPanel -> SSH Access -> Manage SSH Keys -> Authorize)"
    echo "  3. Optionally add this to ~/.ssh/config:"
    echo "       Host sumn"
    echo "           HostName 69.57.172.153"
    echo "           User suminshr"
    echo ""
    exit 2
fi

MAINTENANCE_ACTIVE=false

deactivate_maintenance_on_failure() {
    local EXIT_CODE=$?
    if [ "$EXIT_CODE" -ne 0 ] && [ "$MAINTENANCE_ACTIVE" = true ]; then
        warn "Deployment failed (exit ${EXIT_CODE}) — clearing maintenance wall on ${SSH_HOST}..."
        ssh -o BatchMode=yes -o ConnectTimeout=8 "$SSH_HOST" bash -s <<'EOF' || true
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc
if type saving >/dev/null 2>&1; then saving; else source /home/suminshr/nodevenv/saving/24/bin/activate && cd /home/suminshr/saving; fi
php artisan deploy:maintenance off || true
EOF
    fi
    exit "$EXIT_CODE"
}

if [ "$COUNTDOWN_SECONDS" -gt 0 ]; then
    cancel_countdown_on_abort() {
        printf "\n"
        warn "Deployment aborted during countdown — clearing client warning banner..."
        ssh -o BatchMode=yes -o ConnectTimeout=8 "$SSH_HOST" bash -s <<'EOF' || true
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc
if type saving >/dev/null 2>&1; then saving; else source /home/suminshr/nodevenv/saving/24/bin/activate && cd /home/suminshr/saving; fi
php artisan deploy:maintenance off || true
EOF
        exit 130
    }
    trap cancel_countdown_on_abort INT TERM

    info "Broadcasting ${COUNTDOWN_SECONDS}s pre-deployment countdown to clients on ${SSH_HOST}..."
    ssh -o BatchMode=yes -o ConnectTimeout=10 "$SSH_HOST" bash -s -- "$COUNTDOWN_SECONDS" <<'EOF' || true
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc
if type saving >/dev/null 2>&1; then saving; else source /home/suminshr/nodevenv/saving/24/bin/activate && cd /home/suminshr/saving; fi
php artisan deploy:maintenance countdown --seconds="$1" --message="Please save any unsaved changes." || true
EOF

    for ((rem=COUNTDOWN_SECONDS; rem>0; rem--)); do
        printf "\r\033[1;33m[deploy]\033[0m Starting update in %2ds (Ctrl+C to abort)... " "$rem"
        sleep 1
    done
    printf "\r\033[1;32m[deploy]\033[0m Countdown finished — activating maintenance wall...       \n"
    trap - INT TERM
fi

MAINTENANCE_ACTIVE=true
trap deactivate_maintenance_on_failure EXIT

info "Activating live WebSocket maintenance wall on ${SSH_HOST}..."
ssh -o BatchMode=yes -o ConnectTimeout=10 "$SSH_HOST" bash -s <<'EOF' || true
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc
if type saving >/dev/null 2>&1; then saving; else source /home/suminshr/nodevenv/saving/24/bin/activate && cd /home/suminshr/saving; fi
php artisan deploy:maintenance on --message="Deploying a new update to Saving Portal. Please wait..." || true
EOF

info "Connecting to ${SSH_HOST} (alias: saving, branch: ${BRANCH})..."

REMOTE_META=$(ssh -o BatchMode=yes -o ConnectTimeout=15 "$SSH_HOST" bash -s -- "$BRANCH" <<'EOF'
set -eo pipefail
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc
if type saving >/dev/null 2>&1; then saving; else source /home/suminshr/nodevenv/saving/24/bin/activate && cd /home/suminshr/saving; fi
set -u

BRANCH="$1"
OLD_HEAD=$(git rev-parse HEAD)
git fetch origin "$BRANCH" --quiet
NEW_HEAD=$(git rev-parse "origin/$BRANCH")

if [ "$OLD_HEAD" != "$NEW_HEAD" ]; then
    git pull --ff-only origin "$BRANCH"
    CHANGED_FILES=$(git diff --name-only "$OLD_HEAD" "$NEW_HEAD")
else
    CHANGED_FILES=""
fi

echo "OLD_HEAD=$OLD_HEAD"
echo "NEW_HEAD=$NEW_HEAD"
echo "---CHANGED_FILES_START---"
printf "%s\n" "$CHANGED_FILES"
echo "---CHANGED_FILES_END---"
EOF
)

OLD_HEAD=$(printf "%s\n" "$REMOTE_META" | awk -F= '/^OLD_HEAD=/{print $2}')
NEW_HEAD=$(printf "%s\n" "$REMOTE_META" | awk -F= '/^NEW_HEAD=/{print $2}')
CHANGED_FILES=$(printf "%s\n" "$REMOTE_META" | sed -n '/^---CHANGED_FILES_START---$/,/^---CHANGED_FILES_END---$/{//!p;}' | sed '/^$/d')

if [ "$OLD_HEAD" = "$NEW_HEAD" ]; then
    ok "Server already up to date at ${NEW_HEAD:0:7}."
else
    ok "Pulled ${OLD_HEAD:0:7} -> ${NEW_HEAD:0:7}"
fi

# Detect required steps from changed files
NEED_COMPOSER=false
NEED_FILAMENT_ASSETS=false
NEED_MIGRATE=false
NEED_NPM_INSTALL=false
NEED_VITE_BUILD=false
NEED_REVERB_RESTART=false

if [ -n "$CHANGED_FILES" ]; then
    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^composer\.(json|lock)$'; then
        NEED_COMPOSER=true
        if printf "%s\n" "$CHANGED_FILES" | grep -qE '^composer\.lock$'; then
            NEED_FILAMENT_ASSETS=true
            NEED_REVERB_RESTART=true
        fi
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^database/migrations/'; then
        NEED_MIGRATE=true
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^package(-lock)?\.json$'; then
        NEED_NPM_INSTALL=true
        NEED_VITE_BUILD=true
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^(resources/(css|js|views)/|app/(Filament|Livewire)/|vite\.config\.|postcss\.config\.|tailwind\.config\.)'; then
        NEED_VITE_BUILD=true
    fi

    if printf "%s\n" "$CHANGED_FILES" | grep -qE '^(config/(reverb|broadcasting)\.php|routes/channels\.php|scripts/run_reverb\.sh)$'; then
        NEED_REVERB_RESTART=true
    fi
fi

if [ "$FORCE_BUILD" = true ]; then
    NEED_VITE_BUILD=true
fi
if [ "$SKIP_BUILD" = true ]; then
    NEED_VITE_BUILD=false
fi

info "Executing required server tasks..."
ssh -o BatchMode=yes "$SSH_HOST" bash -s -- \
    "$NEED_COMPOSER" \
    "$NEED_FILAMENT_ASSETS" \
    "$NEED_MIGRATE" \
    "$NEED_NPM_INSTALL" \
    "$NEED_VITE_BUILD" \
    "$NEED_REVERB_RESTART" <<'EOF'
set -eo pipefail
shopt -s expand_aliases
[ -f ~/.bashrc ] && source ~/.bashrc
if type saving >/dev/null 2>&1; then saving; else source /home/suminshr/nodevenv/saving/24/bin/activate && cd /home/suminshr/saving; fi
set -u

NEED_COMPOSER="$1"
NEED_FILAMENT_ASSETS="$2"
NEED_MIGRATE="$3"
NEED_NPM_INSTALL="$4"
NEED_VITE_BUILD="$5"
NEED_REVERB_RESTART="$6"

if [ "$NEED_COMPOSER" = "true" ]; then
    echo "-> composer install --no-dev --optimize-autoloader"
    composer install --no-dev --optimize-autoloader --no-interaction
else
    echo "-> [skip] composer unchanged"
fi

if [ "$NEED_FILAMENT_ASSETS" = "true" ]; then
    echo "-> php artisan filament:assets"
    php artisan filament:assets --no-interaction
fi

if [ "$NEED_MIGRATE" = "true" ]; then
    echo "-> php artisan migrate --force"
    php artisan migrate --force --no-interaction
else
    echo "-> [skip] no migration changes"
fi

if [ "$NEED_NPM_INSTALL" = "true" ]; then
    if [ -L node_modules ]; then
        echo "-> npm install --no-audit --no-fund (preserving CloudLinux node_modules symlink)"
        npm install --no-audit --no-fund
    else
        echo "-> npm ci --no-audit --no-fund"
        npm ci --no-audit --no-fund
    fi
fi

if [ "$NEED_VITE_BUILD" = "true" ]; then
    echo "-> npm run build"
    npm run build
else
    echo "-> [skip] no frontend/asset changes"
fi

if [ ! -L public/storage ]; then
    echo "-> php artisan storage:link"
    php artisan storage:link --no-interaction || true
fi

echo "-> php artisan optimize:clear"
php artisan optimize:clear

echo "-> php artisan optimize"
php artisan optimize

if [ -f scripts/run_reverb.sh ]; then
    if [ "$NEED_REVERB_RESTART" = "true" ]; then
        echo "-> bash scripts/run_reverb.sh restart"
        bash scripts/run_reverb.sh restart || true
    else
        echo "-> bash scripts/run_reverb.sh watchdog"
        bash scripts/run_reverb.sh watchdog || true
    fi
fi

echo "-> php artisan deploy:maintenance off"
php artisan deploy:maintenance off || true
EOF

MAINTENANCE_ACTIVE=false
trap - EXIT

ok "Deployment complete! (${NEW_HEAD:0:7})"
