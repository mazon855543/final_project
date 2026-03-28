<?php
require_once '../includes/config.php';
if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $currentPrice = $row['discount_price'] ?: $row['price'];
        ?>
        <button onclick="closeQuickView()" class="absolute top-4 right-4 w-10 h-10 bg-gray-100 dark:bg-zinc-800 rounded-full flex items-center justify-center text-gray-500 hover:text-red-500 z-20">
            <i class="fas fa-times"></i>
        </button>
        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="h-64 md:h-[500px]">
                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="" class="w-full h-full object-cover">
            </div>
            <div class="p-8 flex flex-col justify-center">
                <span class="text-sm font-semibold text-neonPurple mb-2 uppercase"><?php echo htmlspecialchars($row['category']); ?></span>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-4"><?php echo htmlspecialchars($row['name']); ?></h2>
                <div class="flex items-center gap-4 mb-6">
                    <span class="text-3xl font-extrabold text-neonBlue">$<?php echo $currentPrice; ?></span>
                    <?php if($row['discount_price']): ?>
                        <span class="text-lg text-gray-400 line-through">$<?php echo $row['price']; ?></span>
                    <?php endif; ?>
                </div>
                <p class="text-gray-600 dark:text-gray-300 mb-8"><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
                <div class="flex gap-4">
                    <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $row['image']; ?>')" class="flex-grow bg-gradient-to-r from-neonBlue to-neonPurple text-white py-4 rounded-xl font-bold text-lg hover:opacity-90 transition-opacity">
                        Add to Cart
                    </button>
                    <a href="product-details.php?id=<?php echo $row['id']; ?>" class="px-6 py-4 bg-gray-100 dark:bg-zinc-800 text-gray-900 dark:text-white rounded-xl font-bold hover:bg-gray-200 dark:hover:bg-zinc-700 transition-colors flex items-center justify-center">
                        Details
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
}
?>
