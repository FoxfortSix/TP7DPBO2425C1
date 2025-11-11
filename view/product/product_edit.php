<?php
include_once __DIR__ . '/../../class/Product.php';
$product = new Product();

if (!isset($_GET['id'])) {
    header("Location: ../index.php?page=product");
    exit;
}

$product->id = $_GET['id'];
$product->readOne();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product->name = $_POST['name'];
    $product->category = $_POST['category'];
    $product->price = $_POST['price'];
    $product->stock = $_POST['stock'];

    if ($product->update()) {
    header("Location: /TP7DPBO2425C1/index.php?page=product");
        exit;
    } else {
        $error = "Gagal memperbarui data produk.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
<div class="max-w-3xl p-8 mx-auto">
    <h1 class="mb-6 text-3xl font-bold text-center text-cyan-400">Edit Produk</h1>

    <?php if (isset($error)): ?>
        <p class="mb-4 text-red-400"><?= $error ?></p>
    <?php endif; ?>

    <form action="" method="POST" class="p-6 space-y-4 border bg-slate-800 rounded-2xl border-slate-700">
        <div>
            <label class="block mb-1 text-sm text-gray-400">Nama Produk</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product->name) ?>" required
                   class="w-full p-3 text-gray-100 border rounded-lg bg-slate-700 border-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-400">
        </div>
        <div>
            <label class="block mb-1 text-sm text-gray-400">Kategori</label>
            <input type="text" name="category" value="<?= htmlspecialchars($product->category) ?>" required
                   class="w-full p-3 text-gray-100 border rounded-lg bg-slate-700 border-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-400">
        </div>
        <div>
            <label class="block mb-1 text-sm text-gray-400">Harga</label>
            <input type="number" name="price" value="<?= htmlspecialchars($product->price) ?>" required
                   class="w-full p-3 text-gray-100 border rounded-lg bg-slate-700 border-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-400">
        </div>
        <div>
            <label class="block mb-1 text-sm text-gray-400">Stok</label>
            <input type="number" name="stock" value="<?= htmlspecialchars($product->stock) ?>" required
                   class="w-full p-3 text-gray-100 border rounded-lg bg-slate-700 border-slate-600 focus:outline-none focus:ring-2 focus:ring-cyan-400">
        </div>

        <div class="flex justify-between mt-6">
            <a href="/TP7DPBO2425C1/index.php?page=product" class="px-6 py-3 font-semibold text-white bg-gray-600 rounded-full hover:bg-gray-500">Batal</a>
            <button type="submit" class="px-6 py-3 font-bold rounded-full bg-cyan-400 text-slate-900 hover:bg-cyan-500">Simpan</button>
        </div>
    </form>
</div>
</body>
</html>
