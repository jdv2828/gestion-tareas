#!/bin/bash
set -e

cd /var/www/html
LARAVEL_USER=laravel

# ── 1. Dependencias ──
if [ ! -d "vendor" ]; then
    su -l $LARAVEL_USER -c "cd /var/www/html && composer install --no-interaction --quiet"
fi

# ── 2. Configuracion ──
if [ ! -f ".env" ]; then
    cp .env.example .env
    chown $LARAVEL_USER:$LARAVEL_USER .env
    su -l $LARAVEL_USER -c "cd /var/www/html && php artisan key:generate --quiet"
fi

# ── 3. Base de datos ──
# Crear base de tests si no existe
php -r 'try {
    $pdo = new PDO("mysql:host=mysql", "root", getenv("DB_ROOT_PASSWORD"));
    $pdo->exec("CREATE DATABASE IF NOT EXISTS gestion_tareas_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("GRANT ALL PRIVILEGES ON gestion_tareas_test.* TO laravel@\"%\"");
} catch(PDOException $e) {}' 2>/dev/null || true

# Migrar y seedear
su -l $LARAVEL_USER -c "cd /var/www/html && php artisan migrate --seed --force 2>/dev/null" || true

# ── 4. Arrancar PHP-FPM ──
exec php-fpm
