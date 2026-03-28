<?php
require_once '../includes/config.php';

if(isset($_GET['ids']) && !empty($_GET['ids'])) {
    $idsRaw = explode(',', $_GET['ids']);
    $ids = [];
    foreach($idsRaw as $id) {
        if(is_numeric($id)) $ids[] = (int)$id;
    }
    
    if(count($ids) > 0) {
        $idList = implode(',', $ids);
        $sql = "SELECT * FROM products WHERE id IN ($idList)";
        $result = $conn->query($sql);
        
        while($row = $result->fetch_assoc()) {
            $currentPrice = $row['discount_price'] ?: $row['price'];
            ?>
            <div class="product-card bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-zinc-800 relative group transition-all">
                <button onclick="removeFromWishlist(<?php echo $row['id']; ?>)" class="absolute top-4 right-4 z-10 w-8 h-8 bg-white/70 dark:bg-black/50 backdrop-blur rounded-full flex items-center justify-center text-red-500 hover:text-gray-900 transition-colors">
                    <i class="fas fa-heart text-red-500"></i>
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
                        <a href="product-details.php?id=<?php echo $row['id']; ?>" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonPurple hover:text-white transition-colors transform translate-y-4 group-hover:translate-y-0 delay-75">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <a href="product-details.php?id=<?php echo $row['id']; ?>" class="block">
                        <div class="text-xs text-neonPurple font-bold mb-1 uppercase tracking-wider"><?php echo htmlspecialchars($row['gender']); ?></div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 truncate hover:text-neonBlue transition-colors"><?php echo htmlspecialchars($row['name']); ?></h3>
                    </a>
                    <div class="text-xl font-extrabold text-neonBlue">$<?php echo $currentPrice; ?></div>
                </div>
            </div>
            <?php
        }
    }
}
?>
