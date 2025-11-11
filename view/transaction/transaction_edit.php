<?php
include_once __DIR__ . '/../../class/Transaction.php';
$transaction = new Transaction();

if (!isset($_GET['id'])) {
    header("Location: ../../index.php?page=transaction");
    exit;
}

$transaction->id = $_GET['id'];
$transaction->readOne();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transaction->status = $_POST['status'];
    if ($transaction->updateStatus()) {
        header("Location: /TP7DPBO2425C1/index.php?page=transaction");
        exit;
    } else {
        $error = "Gagal memperbarui status transaksi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Status Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="max-w-3xl p-8 mx-auto">
    <h1 class="mb-6 text-3xl font-bold text-center text-cyan-400">Edit Status Transaksi</h1>

    <?php if (isset($error)): ?>
        <p class="mb-4 text-red-400"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" class="p-6 space-y-4 border bg-slate-800 rounded-2xl border-slate-700">
        <div>
            <label class="block mb-1 text-sm text-gray-400">Status</label>
            <select name="status" required class="w-full p-3 border rounded-lg bg-slate-700 border-slate-600">
                <option value="pending" <?= $transaction->status === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="paid" <?= $transaction->status === 'paid' ? 'selected' : '' ?>>Paid</option>
                <option value="cancelled" <?= $transaction->status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <div class="flex justify-between mt-6">
            <a href="/TP7DPBO2425C1/index.php?page=transaction" class="px-6 py-3 text-white bg-gray-600 rounded-full hover:bg-gray-500">Batal</a>
            <button type="submit" class="px-6 py-3 font-bold rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
