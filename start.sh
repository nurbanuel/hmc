#!/bin/sh
# HMC yerel sunucusu: http://localhost:8080  (yönetim paneli: /admin)
# Önce XAMPP / manager-osx üzerinden MySQL'i başlatın.
cd "$(dirname "$0")" && php artisan serve --port=8080
