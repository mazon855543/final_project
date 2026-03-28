<?php
require_once '../includes/config.php';
require_once '../includes/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 min-h-[60vh]">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white">My Wishlist</h1>
    </div>
    <div id="wishlist-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="col-span-full py-20 text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-neonBlue mx-auto mb-4"></div>
            <p class="text-gray-500 dark:text-gray-400">Loading wishlist...</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', loadWishlist);

function loadWishlist() {
    const container = document.getElementById('wishlist-container');
    let wishlist = JSON.parse(localStorage.getItem('mazen_wishlist')) || [];
    
    if (wishlist.length === 0) {
        container.innerHTML = `
            <div class="col-span-full py-20 text-center bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800 flex flex-col items-center justify-center">
                <div class="w-24 h-24 bg-gray-100 dark:bg-zinc-800 text-gray-400 rounded-full flex items-center justify-center text-5xl mb-6">
                    <i class="far fa-heart"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Your wishlist is empty</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-sm">Save your favorite items here to review and purchase them later.</p>
                <a href="products.php" class="inline-block bg-gradient-to-r from-neonBlue to-neonPurple text-white px-8 py-3 rounded-full font-bold shadow-lg hover:shadow-neonPurple/50 transition-all hover:-translate-y-1">Discover Products</a>
            </div>
        `;
        return;
    }
    
    fetch('ajax_wishlist.php?ids=' + wishlist.join(','))
        .then(res => res.text())
        .then(html => {
            container.innerHTML = html;
        });
}

function removeFromWishlist(id) {
    let wishlist = JSON.parse(localStorage.getItem('mazen_wishlist')) || [];
    wishlist = wishlist.filter(item => item !== id);
    localStorage.setItem('mazen_wishlist', JSON.stringify(wishlist));
    loadWishlist();
    showToast('Removed from Wishlist', 'info');
}
</script>

<?php require_once '../includes/footer.php'; ?>
