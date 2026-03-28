<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$gender = isset($_GET['gender']) ? $conn->real_escape_string($_GET['gender']) : '';
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $conn->real_escape_string($_GET['sort']) : '';

$whereStr = "WHERE 1=1";
if ($category) $whereStr .= " AND category = '$category'";
if ($gender === 'Men') {
    $whereStr .= " AND gender = 'Men'";
} elseif ($gender === 'Women') {
    $whereStr .= " AND gender = 'Women'";
}
if ($search) $whereStr .= " AND name LIKE '%$search%'";

$orderStr = "ORDER BY id DESC";
if ($sort == 'price_asc') $orderStr = "ORDER BY IFNULL(discount_price, price) ASC";
if ($sort == 'price_desc') $orderStr = "ORDER BY IFNULL(discount_price, price) DESC";

$sql = "SELECT * FROM products $whereStr $orderStr";
$result = $conn->query($sql);
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row gap-8">
        <aside class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-2xl p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Filters</h3>
                <form action="products.php" method="GET">
                    <?php if($search): ?>
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <?php endif; ?>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</label>
                        <select name="category" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-lg p-2.5 text-gray-900 dark:text-white focus:ring-neonPurple focus:border-neonPurple" onchange="this.form.submit()">
                            <option value="">All Categories</option>
<option value="Fashion" <?php if($category == 'Fashion') echo 'selected'; ?>>Fashion</option>
<option value="Accessories" <?php if($category == 'Accessories') echo 'selected'; ?>>Accessories</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gender</label>
                        <select name="gender" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-lg p-2.5 text-gray-900 dark:text-white focus:ring-neonPurple focus:border-neonPurple" onchange="this.form.submit()">
                            <option value="">All Genders</option>
                            <option value="Men" <?php if($gender == 'Men') echo 'selected'; ?>>Men</option>
                            <option value="Women" <?php if($gender == 'Women') echo 'selected'; ?>>Women</option>
                        </select>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Sort By</label>
                        <select name="sort" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-lg p-2.5 text-gray-900 dark:text-white focus:ring-neonPurple focus:border-neonPurple" onchange="this.form.submit()">
                            <option value="">Newest</option>
                            <option value="price_asc" <?php if($sort == 'price_asc') echo 'selected'; ?>>Price: Low to High</option>
                            <option value="price_desc" <?php if($sort == 'price_desc') echo 'selected'; ?>>Price: High to Low</option>
                        </select>
                    </div>
                </form>
            </div>
        </aside>
        
        <div class="flex-grow">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                    <?php echo $category ? htmlspecialchars($category) : 'All Products'; ?>
                    <?php echo $gender ? ' &bull; ' . htmlspecialchars($gender) : ''; ?>
                </h1>
                <span class="text-gray-500 dark:text-gray-400"><?php echo $result->num_rows; ?> Results</span>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $currentPrice = $row['discount_price'] ?: $row['price'];
                        ?>
                        <div class="product-card bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-zinc-800 relative group transition-all">
                            <?php if($row['discount_price']): ?>
                                <div class="absolute top-4 left-4 bg-neonPurple text-white text-xs font-bold px-3 py-1 rounded-full z-10">SALE</div>
                            <?php endif; ?>
                            <button onclick="toggleWishlist(<?php echo $row['id']; ?>)" class="absolute top-4 right-4 z-10 w-8 h-8 bg-white/70 dark:bg-black/50 backdrop-blur rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors">
                                <i class="fas fa-heart"></i>
                            </button>
                            <div class="relative h-64 overflow-hidden bg-gray-100 dark:bg-zinc-800 product-image-container">
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="img-primary" loading="lazy">
                                <?php if($row['image2']): ?>
                                    <img src="<?php echo htmlspecialchars($row['image2']); ?>" alt="" class="img-secondary" loading="lazy">
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4 z-20">
                                    <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $row['image']; ?>')" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonBlue hover:text-white transition-colors transform translate-y-4 group-hover:translate-y-0">
                                        <i class="fas fa-shopping-cart"></i>
                                    </button>
                                    <button onclick="openQuickView(<?php echo $row['id']; ?>)" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonPurple hover:text-white transition-colors transform translate-y-4 group-hover:translate-y-0 delay-75">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="p-6">
                                <a href="product-details.php?id=<?php echo $row['id']; ?>" class="block">
                                    <div class="text-xs text-neonPurple font-bold mb-1 uppercase tracking-wider"><?php echo htmlspecialchars($row['gender']); ?></div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 truncate hover:text-neonBlue transition-colors"><?php echo htmlspecialchars($row['name']); ?></h3>
                                </a>
                                <div class="flex items-center gap-2">
                                    <span class="text-xl font-extrabold text-neonBlue">$<?php echo $currentPrice; ?></span>
                                    <?php if($row['discount_price']): ?>
                                        <span class="text-sm text-gray-400 line-through">$<?php echo $row['price']; ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '
                    <div class="col-span-full py-20 text-center bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800 mt-4">
                        <div class="text-6xl mb-6 text-gray-300 dark:text-gray-600"><i class="fas fa-search"></i></div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">No products found</h2>
                        <a href="products.php" class="inline-block bg-gradient-to-r from-neonBlue to-neonPurple text-white px-8 py-3 rounded-full font-bold">Clear Filters</a>
                    </div>
                    ';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div id="quick-view-modal" class="fixed inset-0 z-[100] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeQuickView()"></div>
    <div class="bg-white dark:bg-zinc-900 w-full max-w-4xl rounded-2xl shadow-2xl relative z-10 overflow-hidden transform transition-all" id="quick-view-content"></div>
</div>

<script>
function openQuickView(id) {
    const modal = document.getElementById('quick-view-modal');
    const content = document.getElementById('quick-view-content');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    content.innerHTML = '<div class="p-20 text-center"><div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-neonPurple mx-auto"></div></div>';
    
    fetch('ajax_quick_view.php?id=' + id)
        .then(res => res.text())
        .then(html => {
            content.innerHTML = html;
        });
}
function closeQuickView() {
    const modal = document.getElementById('quick-view-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
function toggleWishlist(id) {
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
</script>

<?php require_once '../includes/footer.php'; ?>
