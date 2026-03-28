<?php
require_once '../includes/config.php';
require_once '../includes/header.php';
?>
<div class="relative py-20 bg-gray-900 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1920&q=80" alt="About Hero" class="w-full h-full object-cover filter brightness-50">
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal active">
        <h1 class="text-5xl md:text-6xl font-extrabold text-white tracking-tight mb-6">Our Story</h1>
        <p class="mt-4 text-xl text-gray-300 max-w-3xl mx-auto">
            Redefining the modern lifestyle with premium aesthetics, quality products, and an unmatched digital experience.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center mb-24 reveal">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-6">The Vision of Mazen Store</h2>
            <div class="w-20 h-1 bg-gradient-to-r from-neonBlue to-neonPurple mb-8"></div>
            <p class="text-lg text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">
                Founded with a passion for excellence, Mazen Store brings together the worlds of technology, fashion, and lifestyle. We believe that everyday items should be extraordinary. Our curated collection represents the pinnacle of design and functionality.
            </p>
            <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                Every product is selected to elevate your personal style and workflow. Whether you are upgrading your workspace with premium tech or refining your wardrobe, we provide an elite shopping experience.
            </p>
        </div>
        <div class="relative h-96 rounded-3xl overflow-hidden shadow-2xl">
            <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&q=80" alt="Office" class="w-full h-full object-cover">
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center reveal">
        <div class="p-8 bg-white dark:bg-zinc-900 rounded-2xl shadow-lg border border-gray-100 dark:border-zinc-800 hover:-translate-y-2 transition-transform">
            <div class="w-16 h-16 bg-neonBlue/10 text-neonBlue rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
                <i class="fas fa-gem"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Premium Quality</h3>
            <p class="text-gray-600 dark:text-gray-400">Only the finest materials and top-tier brands make it to our catalog.</p>
        </div>
        <div class="p-8 bg-white dark:bg-zinc-900 rounded-2xl shadow-lg border border-gray-100 dark:border-zinc-800 hover:-translate-y-2 transition-transform">
            <div class="w-16 h-16 bg-neonPurple/10 text-neonPurple rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
                <i class="fas fa-bolt"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Fast Delivery</h3>
            <p class="text-gray-600 dark:text-gray-400">Lightning fast shipping worldwide with real-time tracking.</p>
        </div>
        <div class="p-8 bg-white dark:bg-zinc-900 rounded-2xl shadow-lg border border-gray-100 dark:border-zinc-800 hover:-translate-y-2 transition-transform">
            <div class="w-16 h-16 bg-blue-500/10 text-blue-500 rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
                <i class="fas fa-headset"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">24/7 Support</h3>
            <p class="text-gray-600 dark:text-gray-400">Our elite customer service team is always ready to assist you.</p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
