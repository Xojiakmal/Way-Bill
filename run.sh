#!/usr/bin/env bash

# WayBill Platform - Ishga tushirish skripti
set -e

PORT=8000

echo "=============================================="
echo "    WayBill Platform — Ishga tushirish        "
echo "=============================================="

# Storage katalogi huquqlari
mkdir -p storage
chmod -R 777 storage

if command -v php >/dev/null 2>&1; then
    echo "Lokal PHP topildi. PHP built-in server ishga tushirilmoqda..."
    echo "Platforma manzili: http://localhost:${PORT}"
    php -S 0.0.0.0:${PORT} -t public
elif command -v docker >/dev/null 2>&1; then
    echo "PHP o'rnatilmagan, lekin Docker topildi."
    echo "Docker konteyner ishga tushirilmoqda..."
    docker compose up -d
    echo ""
    echo "Muvaffaqiyatli ishga tushdi!"
    echo "Platforma manzili: http://localhost:${PORT}"
    echo "To'xtatish uchun: docker compose down"
else
    echo "Xatolik: Tizimda PHP ham, Docker ham topilmadi."
    echo "Iltimos, PHP yoki Docker o'rnating."
    exit 1
fi
