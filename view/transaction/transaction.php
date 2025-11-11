<?php
include_once __DIR__ . '/../../class/Transaction.php';
$transaction = new Transaction();
$stmt = $transaction->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="container p-8 mx-auto max-w-7xl">
    <h1 class="mb-6 text-4xl font-bold text-center text-cyan-400">Data Transaksi</h1>

    <div class="flex justify-end mb-6">
        <a href="?page=transaction_create" class="px-4 py-2 font-semibold rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">Tambah Transaksi</a>
    </div>

    <div class="overflow-hidden border bg-slate-800 rounded-2xl border-slate-700">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-700">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Produk</th>
                    <th class="p-3">Jumlah</th>
                    <th class="p-3">Total Harga</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr class="hover:bg-slate-700">
                        <td class="p-3 text-cyan-400"><?= $row['id'] ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['product_name']) ?></td>
                        <td class="p-3"><?= $row['quantity'] ?></td>
                        <td class="p-3">Rp <?= number_format($row['total_price'], 0, ',', '.') ?></td>
                        <td class="p-3"><?= $row['transaction_date'] ?></td>
                        <td class="p-3"><?= ucfirst($row['status']) ?></td>
                        <td class="p-3 text-center space-x-3">
                            <a href="?page=transaction_edit&id=<?= $row['id'] ?>" 
                            class="text-cyan-400 hover:text-cyan-300 font-semibold">Edit</a>
                            <a href="?page=transaction_delete&id=<?= $row['id'] ?>" 
                            class="text-red-400 hover:text-red-300 font-semibold"
                            onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
