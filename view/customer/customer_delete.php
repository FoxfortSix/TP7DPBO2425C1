<?php
include_once __DIR__ . '/../../class/Customer.php';
$customer = new Customer();

if (isset($_GET['id'])) {
    $customer->id = $_GET['id'];
    $customer->delete();
}

        header("Location: /TP7DPBO2425C1/index.php?page=customer");
exit;
?>
