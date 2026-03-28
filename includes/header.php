<html lang="en" class="scroll-smooth">
<head>
    <script>
        if (localStorage.getItem('mazen_theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mazen Store</title>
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
                glassWhite: 'rgba(255, 255, 255, 0.1)',
                glassDark: 'rgba(0, 0, 0, 0.6)'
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
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body class="bg-gray-50 dark:bg-darkBg text-gray-900 dark:text-white transition-colors duration-300 antialiased font-sans flex flex-col min-h-screen">
<div id="loader" class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-[#0f172a]">
    <div class="relative">
        <div class="h-24 w-24 rounded-full border-t-2 border-b-2 border-neonPurple animate-spin"></div>
        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 text-center text-xs font-black tracking-tighter text-white">MAZEN</div>
    </div>
    <div class="mt-4 text-neonBlue text-sm font-bold tracking-widest animate-pulse">LOADING EXPERIENCE</div>
</div>
<div id="custom-cursor" class="hidden md:block fixed top-0 left-0 w-8 h-8 pointer-events-none z-[10000] border border-neonBlue rounded-full mix-blend-difference transition-transform duration-100 ease-out -translate-x-1/2 -translate-y-1/2 origin-center"></div>
<div id="custom-cursor-dot" class="hidden md:block fixed top-0 left-0 w-1.5 h-1.5 pointer-events-none z-[10000] bg-neonPurple rounded-full mix-blend-difference -translate-x-1/2 -translate-y-1/2 origin-center"></div>
<nav class="sticky top-0 z-50 backdrop-blur-md bg-white/70 dark:bg-black/50 border-b border-gray-200 dark:border-white/10 transition-all duration-300">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex items-center justify-between h-20">
<div class="flex items-center">
<a href="<?php echo BASE_URL; ?>index.php" class="text-2xl font-extrabold tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-neonBlue to-neonPurple">
MAZEN STORE
</a>
<div class="hidden md:block ml-10">
<div class="flex items-baseline space-x-8">
<a href="<?php echo BASE_URL; ?>index.php" class="hover:text-neonBlue transition-colors px-3 py-2 rounded-md text-sm font-medium">Home</a>
<a href="<?php echo BASE_URL; ?>pages/products.php" class="hover:text-neonPurple transition-colors px-3 py-2 rounded-md text-sm font-medium">Shop</a>
<a href="<?php echo BASE_URL; ?>pages/about.php" class="hover:text-neonBlue transition-colors px-3 py-2 rounded-md text-sm font-medium">About</a>
<a href="<?php echo BASE_URL; ?>pages/contact.php" class="hover:text-neonPurple transition-colors px-3 py-2 rounded-md text-sm font-medium">Contact</a>
</div>
</div>
</div>
<div class="flex items-center gap-4">
<div class="relative hidden sm:block w-64">
<input type="text" id="live-search" placeholder="Search..." class="w-full bg-gray-100 dark:bg-white/5 border border-transparent dark:border-white/10 rounded-full py-2 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-neonPurple transition-all text-sm">
<button id="voice-search-btn" class="absolute right-3 top-2.5 text-gray-400 hover:text-neonBlue transition-colors">
<i class="fas fa-microphone"></i>
</button>
<div id="search-results" class="absolute top-12 left-0 w-full bg-white dark:bg-gray-900 border border-gray-200 dark:border-white/10 rounded-lg shadow-xl hidden z-50 max-h-96 overflow-y-auto"></div>
</div>
<a href="<?php echo BASE_URL; ?>pages/wishlist.php" class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-white/10 transition-colors">
<i class="fas fa-heart text-gray-900 dark:text-gray-200"></i>
</a>
<button id="theme-toggle" class="p-2 rounded-full hover:bg-gray-200 dark:hover:bg-white/10 transition-all duration-300 hover:scale-110 active:scale-95" title="Toggle Theme">
    <i class="fas fa-sun hidden dark:block text-yellow-400 text-lg transition-transform duration-500"></i>
    <i class="fas fa-moon dark:hidden text-gray-700 text-lg transition-transform duration-500"></i>
</button>
<a href="<?php echo BASE_URL; ?>pages/cart.php" class="relative p-2 rounded-full hover:bg-gray-200 dark:hover:bg-white/10 transition-colors">
<i class="fas fa-shopping-bag"></i>
<span id="cart-count" class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-neonPurple rounded-full pb-[2px]">0</span>
</a>
</div>
</div>
</div>
</nav>
<main class="flex-grow">
