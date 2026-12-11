<?php
$host = 'localhost';
$dbName = 'service_db';
$username = 'root'; // Change to the username provided by your instructor.
$password = '';     // Change to the password provided by your instructor.
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    exit('Database connection failed. Check config.php and your MySQL service.');
}
