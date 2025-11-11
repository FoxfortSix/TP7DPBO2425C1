<?php
include_once __DIR__ . '/../../class/Product.php';
$product = new Product();

if (isset($_GET['id'])) {
    $product->id = $_GET['id'];
    $product->delete();
}

    header("Location: /TP7DPBO2425C1/index.php?page=product");
exit;
?>
