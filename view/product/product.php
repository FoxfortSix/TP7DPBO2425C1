<?php
include_once __DIR__ . '/../../class/Product.php';

$product = new Product();
$stmt = $product->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Elektronik - Daftar Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="container p-4 mx-auto max-w-7xl md:p-8">
    <h1 class="mb-4 text-4xl font-bold text-center md:text-5xl text-cyan-400">Toko Elektronik</h1>
    <p class="mb-10 text-center text-gray-400">Manajemen Data Produk Elektronik</p>

    <div class="p-6 mb-10 border bg-slate-800 rounded-2xl border-slate-700">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-2xl font-semibold text-gray-100">Daftar Produk</h2>
            <a href="?page=product_create" class="px-4 py-2 font-semibold transition rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">
                Tambah Produk
            </a>
        </div>

        <div class="overflow-hidden border bg-slate-800 rounded-2xl border-slate-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-200 bg-slate-700">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Stok</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr class="transition hover:bg-slate-700">
                                <td class="p-3 font-medium text-cyan-400"><?= htmlspecialchars($row['id']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['category']) ?></td>
                                <td class="p-3">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                                <td class="p-3"><?= htmlspecialchars($row['stock']) ?></td>
                                <td class="p-3 text-center">
                                    <a href='?page=product_edit&id=<?= $row['id'] ?>' class="mr-2 text-yellow-400 hover:text-yellow-300">Edit</a>
                                    <a href='?page=product_delete&id=<?= $row['id'] ?>' onclick="return confirm('Yakin ingin menghapus produk ini?')" class="text-red-400 hover:text-red-300">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
