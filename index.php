<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Elektronik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-gray-300 bg-slate-900">
    <!-- NAVBAR -->
    <nav class="p-4 border-b bg-slate-800 border-slate-700">
        <div class="flex items-center justify-between mx-auto max-w-7xl">
            <h1 class="text-xl font-bold text-cyan-400">🛒 Toko Elektronik</h1>
            <div class="space-x-4">
                <a href="index.php?page=product" class="hover:text-cyan-400">Produk</a>
                <a href="index.php?page=customer" class="hover:text-cyan-400">Pelanggan</a>
                <a href="index.php?page=transaction" class="hover:text-cyan-400">Transaksi</a>
            </div>
        </div>
    </nav>

    <main class="p-6 mx-auto max-w-7xl">
        <?php
        switch ($page) {
            // PRODUCT
            case 'product':
                include 'view/product/product.php';
                break;
            case 'product_create':
                include 'view/product/product_create.php';
                break;
            case 'product_edit':
                include 'view/product/product_edit.php';
                break;
            case 'product_delete':
                include 'view/product/product_delete.php';
                break;

            // CUSTOMER
            case 'customer':
                include 'view/customer/customer.php';
                break;
            case 'customer_create':
                include 'view/customer/customer_create.php';
                break;
            case 'customer_edit':
                include 'view/customer/customer_edit.php';
                break;
            case 'customer_delete':
                include 'view/customer/customer_delete.php';
                break;

            // TRANSACTION
            case 'transaction':
                include 'view/transaction/transaction.php';
                break;
            case 'transaction_create':
                include 'view/transaction/transaction_create.php';
                break;
            case 'transaction_edit':
                include 'view/transaction/transaction_edit.php';
                break;
            case 'transaction_delete':
                include 'view/transaction/transaction_delete.php';
                break;

            // HOME PAGE
            default:
                echo '<div class="mt-10 text-center">
                        <h2 class="mb-4 text-3xl font-bold text-cyan-400">Selamat Datang di Toko Elektronik</h2>
                        <p class="text-gray-400">Gunakan menu di atas untuk mengelola produk, pelanggan, dan transaksi.</p>
                      </div>';
                break;
        }
        ?>
    </main>
</body>
</html>
