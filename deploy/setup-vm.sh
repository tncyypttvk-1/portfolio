#!/usr/bin/env bash
# Installs and publishes the Laravel portfolio on a fresh Ubuntu 24.04 VM
# (Google Cloud Compute Engine, e2-micro). Run as a normal user with sudo:
#   bash setup-vm.sh https://github.com/<user>/<repo>.git
set -euo pipefail

REPO_URL="${1:?Git repo URL is required}"
APP_DIR=/var/www/portfolio

echo "==> 1/7 Swap (e2-micro has 1 GB RAM; composer needs more)"
if ! swapon --show | grep -q /swapfile; then
  sudo fallocate -l 2G /swapfile
  sudo chmod 600 /swapfile
  sudo mkswap /swapfile >/dev/null
  sudo swapon /swapfile
fi

echo "==> 2/7 Packages: Nginx, PHP 8.3-FPM and extensions, Git"
sudo apt-get update -y
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y \
  nginx git unzip curl \
  php8.3-fpm php8.3-cli php8.3-mbstring php8.3-xml php8.3-curl \
  php8.3-zip php8.3-sqlite3 php8.3-bcmath php8.3-intl

echo "==> 3/7 Composer"
if ! command -v composer >/dev/null; then
  curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
  sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
fi

echo "==> 4/7 Code from Git"
sudo mkdir -p "$APP_DIR"
sudo chown "$USER":www-data "$APP_DIR"
if [ -d "$APP_DIR/.git" ]; then
  git -C "$APP_DIR" pull --ff-only
else
  git clone "$REPO_URL" "$APP_DIR"
fi
cd "$APP_DIR"

echo "==> 5/7 Dependencies and production .env"
composer install --no-dev --optimize-autoloader --no-interaction
[ -f .env ] || cp .env.example .env
EXTERNAL_IP=$(curl -s -H "Metadata-Flavor: Google" \
  http://metadata.google.internal/computeMetadata/v1/instance/network-interfaces/0/access-configs/0/external-ip || true)
sed -i "s|^APP_ENV=.*|APP_ENV=production|; s|^APP_DEBUG=.*|APP_DEBUG=false|; s|^APP_URL=.*|APP_URL=http://${EXTERNAL_IP:-localhost}|; s|^LOG_LEVEL=.*|LOG_LEVEL=warning|" .env
HOST_LABEL='PORTFOLIO_HOST="Google Cloud Compute Engine (Ubuntu 24.04, Nginx, PHP-FPM)"'
if grep -q '^PORTFOLIO_HOST=' .env; then sed -i "s|^PORTFOLIO_HOST=.*|${HOST_LABEL}|" .env; else echo "$HOST_LABEL" >> .env; fi
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> 6/7 Permissions"
sudo chown -R "$USER":www-data "$APP_DIR"
sudo chmod -R ug+rwX storage bootstrap/cache
chmod 640 .env

echo "==> 7/7 Nginx: web root -> $APP_DIR/public"
sudo cp deploy/nginx-portfolio.conf /etc/nginx/sites-available/portfolio
sudo ln -sf /etc/nginx/sites-available/portfolio /etc/nginx/sites-enabled/portfolio
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx

echo
echo "Done. Open: http://${EXTERNAL_IP:-<external-ip>}/"
curl -s http://localhost/api/health; echo
