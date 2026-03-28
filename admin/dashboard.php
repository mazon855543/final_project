<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$prodCount = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$custCount = $conn->query("SELECT COUNT(*) as c FROM customers")->fetch_assoc()['c'];
$orderCount = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Mazen Store</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                neonBlue: '#06b6d4',
                neonPurple: '#7c3aed',
                darkBg: '#0f172a',
            },
            fontFamily: {
                sans: ['Outfit', 'sans-serif'],
            }
        }
    }
}
</script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 dark:bg-darkBg text-gray-900 dark:text-white font-sans flex h-screen overflow-hidden">
    <aside class="w-64 bg-white dark:bg-zinc-900 border-r border-gray-200 dark:border-zinc-800 flex flex-col hidden md:flex">
        <div class="p-6 border-b border-gray-200 dark:border-zinc-800">
            <h1 class="text-2xl font-extrabold tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-neonBlue to-neonPurple">MAZEN STORE</h1>
        </div>
        <nav class="flex-1 p-4 space-y-2 relative">
            <a href="dashboard.php" class="flex items-center gap-3 bg-neonPurple/10 text-neonPurple px-4 py-3 rounded-xl font-bold">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="products.php" class="flex items-center gap-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-800 px-4 py-3 rounded-xl font-bold transition-colors">
                <i class="fas fa-box"></i> Products
            </a>
            <a href="logout.php" class="absolute bottom-4 left-4 right-4 flex items-center justify-center gap-3 text-red-500 hover:bg-red-500/10 px-4 py-3 rounded-xl font-bold transition-colors">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>
    
    <main class="flex-1 overflow-y-auto p-8">
        <h2 class="text-3xl font-extrabold mb-8">Dashboard Overview</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-gray-100 dark:border-zinc-800 shadow-sm flex items-center gap-6">
                <div class="w-16 h-16 bg-neonBlue/10 text-neonBlue rounded-2xl flex items-center justify-center text-3xl">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-1">Total Products</div>
                    <div class="text-3xl font-black"><?php echo $prodCount; ?></div>
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-gray-100 dark:border-zinc-800 shadow-sm flex items-center gap-6">
                <div class="w-16 h-16 bg-neonPurple/10 text-neonPurple rounded-2xl flex items-center justify-center text-3xl">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-1">Total Customers</div>
                    <div class="text-3xl font-black"><?php echo $custCount; ?></div>
                </div>
            </div>
            <div class="bg-white dark:bg-zinc-900 p-6 rounded-3xl border border-gray-100 dark:border-zinc-800 shadow-sm flex items-center gap-6">
                <div class="w-16 h-16 bg-green-500/10 text-green-500 rounded-2xl flex items-center justify-center text-3xl">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-1">Total Orders</div>
                    <div class="text-3xl font-black"><?php echo $orderCount; ?></div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
