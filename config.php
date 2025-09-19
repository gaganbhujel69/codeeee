<?php
$host = 'ums-database.cr42wq20ovsh.us-east-1.rds.amazonaws.com';
$dbname = 'inventorymanagement';
$username = 'admin';
$password = 'gagan123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>