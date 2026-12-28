<?php

namespace App\Database;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $dbPath = dirname(__DIR__, 2) . '/storage/database.sqlite';

            try {
                self::$pdo = new PDO('sqlite:' . $dbPath);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$pdo->exec('PRAGMA foreign_keys = ON;');

                // Avtomatik migratsiyalarni va seederlarni xavfsiz (idempotent) ishga tushirish
                Migrations::run(self::$pdo);
                Seeder::run(self::$pdo);
            } catch (PDOException $e) {
                // Tafsilot faqat logga yoziladi, foydalanuvchiga umumiy xato sahifasi chiqadi (public/index.php)
                self::$pdo = null;
                throw $e;
            }
        }

        return self::$pdo;
    }
}
