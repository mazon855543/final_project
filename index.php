<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<section class="relative min-h-screen flex items-center pt-20 pb-12 overflow-hidden bg-white dark:bg-[#0a0f1a] transition-colors duration-500" id="hero-section">
   

    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute top-0 right-0 w-3/4 h-full bg-gradient-to-l from-gray-200/40 dark:from-white/10 via-transparent to-transparent opacity-60"></div>
        <div class="absolute bottom-0 left-0 w-3/4 h-full bg-gradient-to-r from-gray-100/30 dark:from-gray-500/10 via-transparent to-transparent opacity-60"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[1400px] h-[1400px] bg-gray-200/10 dark:bg-white/5 rounded-full blur-[200px] animate-pulse"></div>
       

        <div class="absolute top-1/3 left-1/4 w-1.5 h-1.5 bg-gray-400 dark:bg-white rounded-full blur-[3px] animate-ping opacity-20"></div>
        <div class="absolute bottom-1/3 right-1/4 w-3 h-3 bg-gray-300 dark:bg-gray-400 rounded-full blur-[5px] animate-bounce opacity-10"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-16">
          
            <div class="lg:w-1/2 text-left space-y-10">
                <div class="inline-flex items-center px-6 py-3 rounded-full bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 backdrop-blur-3xl animate-fade-up shadow-sm dark:shadow-[0_15px_50px_rgba(255,255,255,0.05)]">
                    <span class="w-3 h-3 rounded-full bg-gray-900 dark:bg-white mr-4 animate-pulse shadow-[0_0_10px_rgba(0,0,0,0.1)]"></span>
                    <span class="text-xs font-black text-gray-600 dark:text-gray-300 uppercase tracking-[0.35em]">Exclusive Heritage 2026</span>
                </div>
                
                <h1 class="text-6xl md:text-9xl font-black text-gray-900 dark:text-white leading-[0.9] tracking-tighter animate-fade-up stagger-1 drop-shadow-sm dark:drop-shadow-[0_25px_50px_rgba(0,0,0,1)]">
                    UPGRADE YOUR <br />
                    <span class="bg-clip-text text-transparent bg-gradient-to-b from-gray-800 via-gray-900 to-black dark:from-white dark:via-gray-300 dark:to-gray-600 bg-[length:100%_200%] animate-gradient-x">LIFESTYLE</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-gray-600 dark:text-white/50 max-w-xl leading-relaxed animate-fade-up stagger-2 font-medium tracking-wide">
                    Discover a curated selection of high-end fashion, luxury accessories, and premium pieces designed for the modern trailblazer.
                </p>
                
                <div class="flex flex-wrap gap-8 pt-6 animate-fade-up stagger-3">
                    <a href="pages/products.php" class="relative group px-16 py-8 rounded-full font-black text-2xl text-white overflow-hidden transition-all duration-500 hover:scale-110 active:scale-95 shadow-xl dark:shadow-[0_40px_80px_rgba(255,255,255,0.1)]">
                        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 to-black dark:from-gray-200 dark:to-white group-hover:opacity-90 transition-opacity"></div>
                        <span class="relative z-10 flex items-center dark:text-black">
                            Explore Archive
                            <svg class="w-8 h-8 ml-5 group-hover:translate-x-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </a>
                 
                </div>
            </div>

            <div class="lg:w-1/2 relative flex justify-center lg:justify-end animate-scale-in stagger-2">
                <div class="relative w-full max-w-xl group">
                    <div class="absolute -inset-20 bg-gradient-to-tr from-gray-200/20 dark:from-white/10 to-transparent dark:to-black rounded-full blur-[200px] opacity-40 group-hover:opacity-80 transition-opacity duration-1000"></div>
                    <div class="relative rounded-[4rem] overflow-hidden border border-gray-200/20 dark:border-white/10 shadow-2xl dark:shadow-[0_80px_150px_rgba(0,0,0,1)] floating-anim bg-white dark:bg-black">
                        <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=1200&q=80" alt="Pure Fashion Curation" class="w-full h-[700px] object-cover hover:scale-110 transition-transform duration-[4s] block contrast-[1.1] brightness-110 grayscale-[0.1]">
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-100/80 dark:from-black/95 via-transparent dark:via-black/40 to-transparent opacity-90 transition-opacity"></div>
                        
                       
                        <div class="absolute top-12 right-12 flex items-center gap-4 animate-fade-in stagger-4">
                            <div class="px-6 py-3 rounded-2xl bg-white/80 dark:bg-black/80 backdrop-blur-3xl border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white text-xs font-black uppercase tracking-[0.5em] shadow-xl">
                                Archive Pure
                            </div>
                        </div>

                     
                        <div class="absolute bottom-12 left-12 right-12">
                            <div class="glass-panel p-10 rounded-[3rem] border border-gray-200/30 dark:border-white/10 backdrop-blur-3xl bg-white/10 dark:bg-white/5 flex items-center justify-between shadow-3xl">
                                <div class="space-y-1">
                                    <p class="text-gray-900/40 dark:text-white/30 text-[10px] uppercase font-black tracking-[0.5em]">High-End Line</p>
                                    <p class="text-gray-900 dark:text-white font-black text-2xl tracking-tighter">Pure Visuals</p>
                                </div>
                                <div class="px-8 py-4 rounded-3xl bg-gray-900/5 dark:bg-white/10 border border-gray-900/10 dark:border-white/20 text-gray-900 dark:text-white text-xs font-black tracking-widest shadow-inner">
                                    VIP ONLY
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 120L60 110C120 100 240 80 360 76.7C480 73 600 87 720 90C840 93 960 87 1080 73.3C1200 60 1320 40 1380 30L1440 20V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" class="divider-fill"/>
    </svg>
</div>

<section class="py-20 bg-gray-50 dark:bg-darkBg transition-colors" id="categories">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2 reveal-on-scroll">Shop by Category</h2>
        <div class="w-20 h-1 bg-gradient-to-r from-neonBlue to-neonPurple mb-12 reveal-on-scroll"></div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="pages/products.php?gender=Men" class="group relative h-96 rounded-2xl overflow-hidden reveal-on-scroll">
                <img src="https://images.unsplash.com/photo-1512436991641-6745cdb1723f?w=800&q=80" alt="Men Fashion" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 filter brightness-75">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Men Fashion</h3>
                        <p class="text-gray-300 group-hover:text-neonBlue transition-colors">Style for him &rarr;</p>
                    </div>
                </div>
            </a>
            
            <a href="pages/products.php?gender=Women" class="group relative h-96 rounded-2xl overflow-hidden reveal-on-scroll">
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&q=80" alt="Women Fashion" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 filter brightness-75">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Women Fashion</h3>
                        <p class="text-gray-300 group-hover:text-neonPurple transition-colors">Elegance for her &rarr;</p>
                    </div>
                </div>
            </a>
            
            <a href="pages/products.php?category=Accessories" class="group relative h-96 rounded-2xl overflow-hidden reveal-on-scroll">
                <img src="https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=800&q=80" alt="Accessories" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 filter brightness-75">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent flex items-end p-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-2">Accessories</h3>
                        <p class="text-gray-300 group-hover:text-neonBlue transition-colors">The final touch &rarr;</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<div class="section-divider transform rotate-180">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 120L60 110C120 100 240 80 360 76.7C480 73 600 87 720 90C840 93 960 87 1080 73.3C1200 60 1320 40 1380 30L1440 20V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" class="divider-fill" style="fill:#0f172a;"/>
    </svg>
</div>

<!-- Men Collection Section -->
<section class="py-20 bg-white dark:bg-black/40 transition-colors" id="men-collection">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12 reveal-on-scroll">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Men Collection</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-neonBlue to-blue-500"></div>
            </div>
            <a href="pages/products.php?gender=Men" class="text-neonBlue hover:text-neonPurple transition-colors font-semibold">View All Men &rarr;</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $sql = "SELECT * FROM products WHERE gender = 'Men' ORDER BY id DESC LIMIT 4";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $price = $row['price'];
                    $discount = $row['discount_price'];
                    $currentPrice = $discount ? $discount : $price;
                    ?>
                    <div class="product-card bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-lg border border-gray-100 dark:border-zinc-800 relative reveal-on-scroll group">
                        <?php if($discount): ?>
                            <div class="absolute top-4 left-4 bg-neonPurple text-white text-xs font-bold px-3 py-1 rounded-full z-10">SALE</div>
                        <?php endif; ?>
                        <div class="relative h-64 overflow-hidden bg-gray-100 dark:bg-zinc-800 product-image-container">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="img-primary" loading="lazy">
                            <?php if($row['image2']): ?>
                                <img src="<?php echo htmlspecialchars($row['image2']); ?>" alt="" class="img-secondary" loading="lazy">
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4 z-20">
                                <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $row['image']; ?>')" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonBlue hover:text-white transition-colors">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                <a href="pages/product-details.php?id=<?php echo $row['id']; ?>" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonPurple hover:text-white transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1"><?php echo htmlspecialchars($row['category']); ?></div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 truncate"><?php echo htmlspecialchars($row['name']); ?></h3>
                            <div class="flex items-center gap-2">
                                <span class="text-xl font-extrabold text-neonBlue">$<?php echo $currentPrice; ?></span>
                                <?php if($discount): ?>
                                    <span class="text-sm text-gray-400 line-through">$<?php echo $price; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<div class="section-divider">
    <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0 120L60 110C120 100 240 80 360 76.7C480 73 600 87 720 90C840 93 960 87 1080 73.3C1200 60 1320 40 1380 30L1440 20V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" class="divider-fill" style="fill:#0f172a;"/>
    </svg>
</div>

<!-- Women Collection Section -->
<section class="py-20 bg-gray-50 dark:bg-zinc-900 transition-colors" id="women-collection">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12 reveal-on-scroll">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Women Collection</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-pink-500 to-purple-500"></div>
            </div>
            <a href="pages/products.php?gender=Women" class="text-pink-500 hover:text-purple-500 transition-colors font-semibold">View All Women &rarr;</a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $sql = "SELECT * FROM products WHERE gender = 'Women' ORDER BY id DESC LIMIT 4";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $price = $row['price'];
                    $discount = $row['discount_price'];
                    $currentPrice = $discount ? $discount : $price;
                    ?>
                    <div class="product-card bg-white dark:bg-zinc-900 rounded-2xl overflow-hidden shadow-lg border border-gray-100 dark:border-zinc-800 relative reveal-on-scroll group">
                        <?php if($discount): ?>
                            <div class="absolute top-4 left-4 bg-neonPurple text-white text-xs font-bold px-3 py-1 rounded-full z-10">SALE</div>
                        <?php endif; ?>
                        <div class="relative h-64 overflow-hidden bg-gray-100 dark:bg-zinc-800 product-image-container">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="img-primary" loading="lazy">
                            <?php if($row['image2']): ?>
                                <img src="<?php echo htmlspecialchars($row['image2']); ?>" alt="" class="img-secondary" loading="lazy">
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4 z-20">
                                <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', <?php echo $currentPrice; ?>, '<?php echo $row['image']; ?>')" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonBlue hover:text-white transition-colors">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
                                <a href="pages/product-details.php?id=<?php echo $row['id']; ?>" class="w-12 h-12 bg-white text-black rounded-full flex items-center justify-center hover:bg-neonPurple hover:text-white transition-colors">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="text-sm text-gray-500 dark:text-gray-400 mb-1"><?php echo htmlspecialchars($row['category']); ?></div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 truncate"><?php echo htmlspecialchars($row['name']); ?></h3>
                            <div class="flex items-center gap-2">
                                <span class="text-xl font-extrabold text-neonBlue">$<?php echo $currentPrice; ?></span>
                                <?php if($discount): ?>
                                    <span class="text-sm text-gray-400 line-through">$<?php echo $price; ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
