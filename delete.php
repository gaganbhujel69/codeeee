<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: index.php?message=Product+deleted+successfully");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>