<?php
include_once __DIR__ . '/../../class/Customer.php';
$customer = new Customer();

if (!isset($_GET['id'])) {
    header("Location: ../../index.php?page=customer");
    exit;
}

$customer->id = $_GET['id'];
$customer->readOne();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer->name = $_POST['name'];
    $customer->email = $_POST['email'];
    $customer->phone = $_POST['phone'];
    $customer->address = $_POST['address'];

    if ($customer->update()) {
        header("Location: /TP7DPBO2425C1/index.php?page=customer");
        exit;
    } else {
        $error = "Gagal memperbarui data pelanggan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="max-w-3xl p-8 mx-auto">
    <h1 class="mb-6 text-3xl font-bold text-center text-cyan-400">Edit Data Pelanggan</h1>

    <?php if (isset($error)): ?>
        <p class="mb-4 text-red-400"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="p-6 space-y-4 border bg-slate-800 rounded-2xl border-slate-700">
        <div>
            <label class="block mb-1 text-sm text-gray-400">Nama</label>
            <input name="name" value="<?= htmlspecialchars($customer->name) ?>" required class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
        </div>
        <div>
            <label class="block mb-1 text-sm text-gray-400">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($customer->email) ?>" required class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
        </div>
        <div>
            <label class="block mb-1 text-sm text-gray-400">Telepon</label>
            <input name="phone" value="<?= htmlspecialchars($customer->phone) ?>" class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
        </div>
        <div>
            <label class="block mb-1 text-sm text-gray-400">Alamat</label>
            <textarea name="address" rows="3" class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600"><?= htmlspecialchars($customer->address) ?></textarea>
        </div>

        <div class="flex justify-between mt-6">
            <a href="/TP7DPBO2425C1/index.php?page=customer" class="px-6 py-3 text-white bg-gray-600 rounded-full hover:bg-gray-500">Batal</a>
            <button type="submit" class="px-6 py-3 font-bold rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
