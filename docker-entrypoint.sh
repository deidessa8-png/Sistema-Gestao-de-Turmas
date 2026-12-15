#!/bin/sh
set -e

# O Render indica a porta através da variável PORT
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Criar/atualizar as tabelas na base de dados
php artisan migrate --force

exec apache2-foreground