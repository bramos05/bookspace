#!/bin/sh

set -e

cd /var/www/html

echo "A preparar a configuração Laravel..."

php artisan config:cache

echo "A iniciar o servidor Apache..."

exec apache2-foreground
