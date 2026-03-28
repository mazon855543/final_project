<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

if(!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int)$_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($sql);

if($result->num_rows === 0) {
    echo "<div class='py-20 text-center'>Product not found.</div>";
    require_once '../includes/footer.php';
    exit;
}

$product = $result->fetch_assoc();
$currentPrice = $product['discount_price'] ?: $product['price'];
$category = $product['category'];

$relatedSql = "SELECT * FROM products WHERE category = '$category' AND id != $id LIMIT 4";
$relatedResult = $conn->query($relatedSql);
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-zinc-900 rounded-3xl overflow-hidden shadow-2xl border border-gray-100 dark:border-zinc-800">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="relative h-[500px] lg:h-[700px] bg-gray-100 dark:bg-zinc-800 p-8 flex items-center justify-center group overflow-hidden">
                <img id="main-product-img" src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="max-w-full max-h-full object-contain filter drop-shadow-2xl transition-all duration-500 group-hover:scale-110">
                
                <?php if($product['image2']): ?>
                    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex gap-4 bg-white/50 dark:bg-black/50 backdrop-blur-md p-2 rounded-full border border-white/20">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" onclick="document.getElementById('main-product-img').src=this.src" class="w-16 h-16 rounded-full object-cover cursor-pointer hover:ring-2 ring-neonBlue transition-all">
                        <img src="<?php echo htmlspecialchars($product['image2']); ?>" onclick="document.getElementById('main-product-img').src=this.src" class="w-16 h-16 rounded-full object-cover cursor-pointer hover:ring-2 ring-neonPurple transition-all">
                    </div>
                <?php endif; ?>
            </div>
            <div class="p-8 lg:p-16 flex flex-col justify-center">
                <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-6 font-medium">
                    <ol class="flex items-center space-x-2">
                        <li><a href="products.php" class="hover:text-neonBlue transition-colors">Shop</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li><a href="products.php?category=<?php echo urlencode($product['category']); ?>" class="hover:text-neonPurple transition-colors"><?php echo htmlspecialchars($product['category']); ?></a></li>
                    </ol>
                </nav>
                <div class="text-xs text-neonPurple font-bold mb-2 uppercase tracking-wider"><?php echo htmlspecialchars($product['gender']); ?></div>
                <h1 class="text-4xl lg:text-5xl font-extrabold text-gray-900 dark:text-white mb-6 uppercase tracking-tight">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>
                <div class="flex items-center gap-4 mb-8">
                    <span class="text-4xl font-black text-neonBlue">$<?php echo $currentPrice; ?></span>
                    <?php if($product['discount_price']): ?>
                        <span class="text-xl text-gray-400 line-through font-bold">$<?php echo $product['price']; ?></span>
                        <span class="bg-neonPurple text-white px-3 py-1 rounded-full text-sm font-bold ml-2">SALE</span>
                    <?php endif; ?>
                </div>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-10 leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>
                <div id="main-cart-btn-container" class="flex flex-col sm:flex-row gap-4">
                    <button onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $product['image']; ?>')" class="flex-grow btn-animated bg-gradient-to-r from-neonBlue to-neonPurple text-white py-5 rounded-full font-extrabold text-xl shadow-[0_0_20px_rgba(188,19,254,0.4)] hover:shadow-[0_0_30px_rgba(0,243,255,0.6)] transition-all">
                        <i class="fas fa-shopping-cart mr-2"></i> ADD TO CART
                    </button>
                    <button onclick="toggleWishlistDetails(<?php echo $product['id']; ?>)" class="w-full sm:w-16 h-16 rounded-full bg-gray-100 dark:bg-zinc-800 text-gray-900 dark:text-white flex items-center justify-center hover:bg-red-50 hover:text-red-500 dark:hover:bg-red-500/10 transition-colors text-xl">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>
                
                <div class="mt-12 pt-8 border-t border-gray-200 dark:border-zinc-800 grid grid-cols-2 gap-4 text-sm text-gray-500 dark:text-gray-400">
                    <div class="flex items-center gap-2"><i class="fas fa-truck text-neonBlue"></i> Free Shipping worldwide</div>
                    <div class="flex items-center gap-2"><i class="fas fa-undo text-neonPurple"></i> 30-Day Returns</div>
                    <div class="flex items-center gap-2"><i class="fas fa-shield-alt text-neonBlue"></i> 2-Year Warranty</div>
                    <div class="flex items-center gap-2"><i class="fas fa-lock text-neonPurple"></i> Secure Checkout</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="sticky-cart" class="sticky-cart-bar hidden md:flex items-center justify-between px-8">
    <div class="flex items-center gap-4">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="" class="w-12 h-12 rounded object-cover">
        <div>
            <div class="font-bold text-gray-900 dark:text-white text-sm"><?php echo htmlspecialchars($product['name']); ?></div>
            <div class="text-neonBlue font-bold">$<?php echo $currentPrice; ?></div>
        </div>
    </div>
    <button onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $product['image']; ?>')" class="bg-gradient-to-r from-neonBlue to-neonPurple text-white px-8 py-2.5 rounded-full font-bold shadow-lg hover:shadow-neonPurple/50 transition-all">
        Add to Cart
    </button>
</div>

<?php if($relatedResult->num_rows > 0): ?>
<section class="py-16 bg-gray-50 dark:bg-black/20 border-t border-gray-200 dark:border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-8 reveal">Customers Also Bought</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            while($related = $relatedResult->fetch_assoc()) {
                $rPrice = $related['discount_price'] ?: $related['price'];
                ?>
                <div class="product-card bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-zinc-800 relative group transition-all">
                    <div class="relative h-64 overflow-hidden bg-gray-100 dark:bg-zinc-800 product-image-container">
                        <img src="<?php echo htmlspecialchars($related['image']); ?>" alt="" class="img-primary" loading="lazy">
                        <?php if($related['image2']): ?>
                            <img src="<?php echo htmlspecialchars($related['image2']); ?>" alt="" class="img-secondary" loading="lazy">
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4 z-20">
                            <a href="product-details.php?id=<?php echo $related['id']; ?>" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonPurple hover:text-white transition-colors">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 truncate"><?php echo htmlspecialchars($related['name']); ?></h3>
                        <div class="text-xl font-extrabold text-neonBlue">$<?php echo $rPrice; ?></div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="py-16 border-t border-gray-200 dark:border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-8 reveal">Recently Viewed</h2>
        <div id="recently-viewed-container" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    trackRecentlyViewed(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $product['image']; ?>');
    
    const stickyCart = document.getElementById('sticky-cart');
    const mainBtn = document.getElementById('main-cart-btn-container');
    
    window.addEventListener('scroll', () => {
        const btnRect = mainBtn.getBoundingClientRect();
        if(btnRect.bottom < 0) {
            stickyCart.classList.add('visible');
        } else {
            stickyCart.classList.remove('visible');
        }
    });

    renderRecentlyViewed(<?php echo $product['id']; ?>);
});

function toggleWishlistDetails(id) {
    let wishlist = JSON.parse(localStorage.getItem('mazen_wishlist')) || [];
    if(wishlist.includes(id)) {
        wishlist = wishlist.filter(item => item !== id);
        showToast('Removed from Wishlist', 'info');
    } else {
        wishlist.push(id);
        showToast('Added to Wishlist', 'success');
    }
    localStorage.setItem('mazen_wishlist', JSON.stringify(wishlist));
}

function renderRecentlyViewed(currentId) {
    let viewed = JSON.parse(localStorage.getItem('mazen_recent')) || [];
    const container = document.getElementById('recently-viewed-container');
    
    const filtered = viewed.filter(item => item.id != currentId).slice(0, 5);
    
    if(filtered.length === 0) {
        container.innerHTML = '<p class="text-gray-500 col-span-full">No recently viewed items.</p>';
        return;
    }
    
    let html = '';
    filtered.forEach(item => {
        html += `
            <a href="product-details.php?id=${item.id}" class="group block">
                <div class="bg-gray-100 dark:bg-zinc-800 rounded-xl overflow-hidden mb-3 h-48 relative">
                    <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                </div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white truncate group-hover:text-neonBlue transition-colors">${item.name}</h3>
                <div class="text-neonBlue font-bold">$${item.price}</div>
            </a>
        `;
    });
    container.innerHTML = html;
}
</script>

<?php require_once '../includes/footer.php'; ?>
