<?php
session_start();
require_once '../includes/config.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: products.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $price = (float)$_POST['price'];
    $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : "NULL";
    $image = $conn->real_escape_string($_POST['image']);
    $image2 = !empty($_POST['image2']) ? "'" . $conn->real_escape_string($_POST['image2']) . "'" : "NULL";
    $description = $conn->real_escape_string($_POST['description']);
    $category = $conn->real_escape_string($_POST['category']);
    $gender = $conn->real_escape_string($_POST['gender']);
    
    if(isset($_POST['id']) && !empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $sql = "UPDATE products SET name='$name', price=$price, discount_price=$discount_price, image='$image', image2=$image2, description='$description', category='$category', gender='$gender' WHERE id=$id";
    } else {
        $sql = "INSERT INTO products (name, price, discount_price, image, image2, description, category, gender) VALUES ('$name', $price, $discount_price, '$image', $image2, '$description', '$category', '$gender')";
    }
    $conn->query($sql);
    header("Location: products.php");
    exit;
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
$editProduct = null;
if(isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editProduct = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products - Admin</title>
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
            <a href="dashboard.php" class="flex items-center gap-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-zinc-800 px-4 py-3 rounded-xl font-bold transition-colors">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="products.php" class="flex items-center gap-3 bg-neonBlue/10 text-neonBlue px-4 py-3 rounded-xl font-bold">
                <i class="fas fa-box"></i> Products
            </a>
            <a href="logout.php" class="absolute bottom-4 left-4 right-4 flex items-center justify-center gap-3 text-red-500 hover:bg-red-500/10 px-4 py-3 rounded-xl font-bold transition-colors">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>
    
    <main class="flex-1 overflow-y-auto p-8 relative">
        <h2 class="text-3xl font-extrabold mb-8">Manage Products</h2>
        
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <div class="xl:col-span-2 bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 dark:border-zinc-800 flex justify-between items-center">
                    <h3 class="text-xl font-bold">Product List</h3>
                    <span class="text-gray-500 dark:text-gray-400 text-sm"><?php echo $products->num_rows; ?> total</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-zinc-800/50 text-gray-500 dark:text-gray-400 text-sm uppercase tracking-wider">
                                <th class="p-4 font-semibold">Image</th>
                                <th class="p-4 font-semibold">Product</th>
                                <th class="p-4 font-semibold">Price</th>
                                <th class="p-4 font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-zinc-800">
                            <?php while($row = $products->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800/20 transition-colors">
                                <td class="p-4 flex gap-2">
                                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="" class="w-12 h-12 rounded-lg object-cover">
                                    <?php if($row['image2']): ?>
                                    <img src="<?php echo htmlspecialchars($row['image2']); ?>" alt="" class="w-12 h-12 rounded-lg object-cover opacity-50 hover:opacity-100 transition-opacity">
                                    <?php endif; ?>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-gray-900 dark:text-white"><?php echo htmlspecialchars($row['name']); ?></div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($row['category']); ?> &bull; <?php echo htmlspecialchars($row['gender']); ?></div>
                                </td>
                                <td class="p-4 font-medium text-neonBlue">
                                    $<?php echo $row['price']; ?>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <a href="products.php?edit=<?php echo $row['id']; ?>" class="text-gray-400 hover:text-neonBlue transition-colors"><i class="fas fa-edit"></i></a>
                                        <a href="products.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')" class="text-gray-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800 shadow-sm p-6 h-fit sticky top-8 flex-shrink-0">
                <h3 class="text-xl font-bold mb-6"><?php echo $editProduct ? 'Edit Product' : 'Add New Product'; ?></h3>
                <form action="products.php" method="POST" class="space-y-4">
                    <?php if($editProduct): ?>
                    <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                        <input type="text" name="name" required value="<?php echo $editProduct ? htmlspecialchars($editProduct['name']) : ''; ?>" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price</label>
                            <input type="number" step="0.01" name="price" required value="<?php echo $editProduct ? $editProduct['price'] : ''; ?>" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Discount (Optional)</label>
                            <input type="number" step="0.01" name="discount_price" value="<?php echo $editProduct ? $editProduct['discount_price'] : ''; ?>" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                            <select name="category" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                                <option value="Tech" <?php echo ($editProduct && $editProduct['category']=='Tech')?'selected':''; ?>>Tech</option>
                                <option value="Fashion" <?php echo ($editProduct && $editProduct['category']=='Fashion')?'selected':''; ?>>Fashion</option>
                                <option value="Accessories" <?php echo ($editProduct && $editProduct['category']=='Accessories')?'selected':''; ?>>Accessories</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender</label>
                            <select name="gender" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                                <option value="Unisex" <?php echo ($editProduct && $editProduct['gender']=='Unisex')?'selected':''; ?>>Unisex</option>
                                <option value="Men" <?php echo ($editProduct && $editProduct['gender']=='Men')?'selected':''; ?>>Men</option>
                                <option value="Women" <?php echo ($editProduct && $editProduct['gender']=='Women')?'selected':''; ?>>Women</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Main Image URL</label>
                        <input type="url" name="image" required value="<?php echo $editProduct ? htmlspecialchars($editProduct['image']) : ''; ?>" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hover Image URL (Optional)</label>
                        <input type="url" name="image2" value="<?php echo $editProduct ? htmlspecialchars($editProduct['image2']) : ''; ?>" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                        <textarea name="description" required rows="4" class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-2.5 outline-none focus:ring-2 focus:ring-neonPurple resize-none"><?php echo $editProduct ? htmlspecialchars($editProduct['description']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-neonBlue to-neonPurple text-white py-3 rounded-xl font-bold hover:shadow-[0_0_15px_rgba(188,19,254,0.4)] transition-all">
                        <?php echo $editProduct ? 'Update Product' : 'Add Product'; ?>
                    </button>
                    
                    <?php if($editProduct): ?>
                        <a href="products.php" class="block text-center mt-2 text-sm text-gray-500 hover:text-gray-900 dark:hover:text-white transition-colors">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
