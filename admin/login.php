<?php
session_start();
require_once '../includes/config.php';

if(isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);
    
    $sql = "SELECT id FROM admin_users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - Mazen Store</title>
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
</head>
<body class="bg-gray-50 dark:bg-darkBg text-gray-900 dark:text-white font-sans flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 bg-white dark:bg-zinc-900 rounded-3xl shadow-2xl border border-gray-100 dark:border-zinc-800">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-neonBlue to-neonPurple mb-2">MAZEN STORE</h1>
            <p class="text-gray-500 dark:text-gray-400 font-medium">Admin Portal</p>
        </div>
        
        <?php if($error): ?>
            <div class="bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 p-4 rounded-xl mb-6 text-sm text-center font-bold">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Username</label>
                <input type="text" name="username" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 focus:ring-2 focus:ring-neonPurple outline-none transition-all">
            </div>
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Password</label>
                <input type="password" name="password" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 focus:ring-2 focus:ring-neonBlue outline-none transition-all">
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-neonBlue to-neonPurple text-white py-4 rounded-xl font-bold text-lg hover:shadow-[0_0_20px_rgba(188,19,254,0.4)] transition-all">
                Sign In
            </button>
        </form>
    </div>
</body>
</html>
