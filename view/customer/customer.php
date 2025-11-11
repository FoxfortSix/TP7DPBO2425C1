<?php
include_once __DIR__ . '/../../class/Customer.php';
$customer = new Customer();
$stmt = $customer->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="container max-w-6xl p-8 mx-auto">
    <h1 class="mb-6 text-4xl font-bold text-center text-cyan-400">Data Pelanggan</h1>

    <div class="flex justify-end mb-6">
        <a href="?page=customer_create" class="px-4 py-2 font-semibold rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">Tambah Pelanggan</a>
    </div>

    <div class="overflow-hidden border bg-slate-800 rounded-2xl border-slate-700">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-700">
                <tr>
                    <th class="p-3">ID</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Telepon</th>
                    <th class="p-3">Alamat</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr class="transition hover:bg-slate-700">
                        <td class="p-3 text-cyan-400"><?= $row['id'] ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['address']) ?></td>
                        <td class="p-3 text-center">
                            <a href="?page=customer_edit&id=<?= $row['id'] ?>" class="mr-2 text-yellow-400 hover:text-yellow-300">Edit</a>
                            <a href="?page=customer_delete&id=<?= $row['id'] ?>" class="text-red-400 hover:text-red-300" onclick="return confirm('Hapus pelanggan ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
