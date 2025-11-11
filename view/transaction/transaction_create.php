<?php
include_once __DIR__ . '/../../class/Transaction.php';
include_once __DIR__ . '/../../class/Product.php';
include_once __DIR__ . '/../../class/Customer.php';

$transaction = new Transaction();
$product = new Product();
$customer = new Customer();

// Ambil data produk dan customer untuk dropdown
$products = $product->readAll();
$customers = $customer->readAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transaction->customer_id = $_POST['customer_id'];
    $transaction->product_id = $_POST['product_id'];
    $transaction->quantity = $_POST['quantity'];
    $transaction->status = $_POST['status'];

    // Hitung total harga berdasarkan harga produk
    $product->id = $_POST['product_id'];
    $product->readOne();
    $transaction->total_price = $product->price * $_POST['quantity'];

    if ($transaction->create()) {
        header("Location: /TP7DPBO2425C1/index.php?page=transaction");
        exit;
    } else {
        $error = "Gagal menambah transaksi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="max-w-4xl p-8 mx-auto">
    <h1 class="mb-6 text-3xl font-bold text-center text-cyan-400">Tambah Transaksi Baru</h1>

    <?php if (isset($error)): ?>
        <p class="mb-4 text-red-400"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="p-6 space-y-5 border bg-slate-800 rounded-2xl border-slate-700">
        <!-- PILIH CUSTOMER -->
        <div>
            <label class="block mb-1 text-sm text-gray-400">Pelanggan</label>
            <select name="customer_id" required class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
                <option value="">-- Pilih Pelanggan --</option>
                <?php while ($row = $customers->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- PILIH PRODUK -->
        <div>
            <label class="block mb-1 text-sm text-gray-400">Produk</label>
            <select name="product_id" required class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
                <option value="">-- Pilih Produk --</option>
                <?php while ($row = $products->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?> (Rp <?= number_format($row['price'], 0, ',', '.') ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- JUMLAH -->
        <div>
            <label class="block mb-1 text-sm text-gray-400">Jumlah</label>
            <input type="number" name="quantity" min="1" required
                   class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
        </div>

        <!-- STATUS OTOMATIS -->
        <div>
            <label class="block mb-1 text-sm text-gray-400">Status Transaksi</label>
            <select name="status" class="w-full p-3 text-gray-100 border rounded-lg bg-slate-700 border-slate-600">
                <option value="pending" selected>Pending</option>
                <option value="paid">Paid</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <!-- TOMBOL -->
        <div class="flex justify-between mt-6">
            <a href="/TP7DPBO2425C1/index.php?page=transaction" class="px-6 py-3 text-white bg-gray-600 rounded-full hover:bg-gray-500">Batal</a>
            <button type="submit" class="px-6 py-3 font-bold rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">Simpan Transaksi</button>
        </div>
    </form>
</div>
</body>
</html>
