<?php
include_once __DIR__ . '/../../class/Transaction.php';

$transaction = new Transaction();

if (isset($_GET['id'])) {
    $transaction->id = $_GET['id'];
    $transaction->delete();
}

// Setelah dihapus, kembali ke halaman daftar transaksi
        header("Location: /TP7DPBO2425C1/index.php?page=transaction");
exit;
?>
