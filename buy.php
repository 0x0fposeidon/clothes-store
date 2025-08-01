<?php
include 'config.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // التأكد إن في كمية
    $result = $conn->query("SELECT quantity FROM products WHERE id=$id");
    $row = $result->fetch_assoc();

    if ($row && $row['quantity'] > 0) {
        $conn->query("UPDATE products SET quantity = quantity - 1 WHERE id=$id");
        echo "<script>alert('Purchase successful!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Out of stock!'); window.location.href='index.php';</script>";
    }
}
?>