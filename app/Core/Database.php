<?php
namespace App\Core;

class Database {
    private static ?\PDO $connection = null;

    public static function getConnection(): \PDO {
        if (self::$connection === null) {
            $host = 'localhost';
            $db   = 'clinic_crm_db'; // Tên database của bạn
            $user = 'root';
            $pass = ''; // Mặc định XAMPP để trống
            $charset = 'utf8mb4';
            
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            
            self::$connection = new \PDO($dsn, $user, $pass, [
                \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION, // Yêu cầu T15
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,       // Yêu cầu T15
                \PDO::ATTR_EMULATE_PREPARES   => false,                  // Yêu cầu T15: Bắt buộc để an toàn
            ]);
        }
        return self::$connection;
    }
}