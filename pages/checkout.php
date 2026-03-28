<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $city = $conn->real_escape_string($_POST['city']);
    $cartData = $_POST['cart_data'];
    $total = (float)$_POST['cart_total'];
    
    echo '<div class="max-w-3xl mx-auto px-4 py-20 text-center min-h-[60vh] flex flex-col items-center justify-center">';
    echo '<div class="w-24 h-24 bg-green-100 dark:bg-green-900/30 text-green-500 rounded-full flex items-center justify-center text-5xl mb-6 mx-auto"><i class="fas fa-check"></i></div>';
    echo '<h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-4">Order Confirmed!</h1>';
    echo '<p class="text-gray-600 dark:text-gray-300 mb-8">Thank you for your purchase, ' . htmlspecialchars($name) . '. Your order is being processed.</p>';
    echo '<a href="products.php" class="bg-gradient-to-r from-neonBlue to-neonPurple text-white px-8 py-3 rounded-full font-bold inline-block" onclick="localStorage.removeItem(\'mazen_cart\');">Continue Shopping</a>';
    echo '</div>';
    require_once '../includes/footer.php';
    exit;
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 min-h-[60vh]">
    <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-8">Checkout</h1>
    
    <div class="flex flex-col lg:flex-row gap-12">
        <div class="flex-grow">
            <div class="bg-white dark:bg-zinc-900 rounded-3xl p-8 border border-gray-100 dark:border-zinc-800 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Shipping Information</h2>
                <form action="checkout.php" method="POST" id="checkout-form">
                    <input type="hidden" name="cart_data" id="cart_data">
                    <input type="hidden" name="cart_total" id="cart_total">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name</label>
                            <input type="text" name="name" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple focus:border-transparent transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                            <input type="email" name="email" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple focus:border-transparent transition-all outline-none">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone Number</label>
                        <input type="tel" name="phone" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple focus:border-transparent transition-all outline-none">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Shipping Address</label>
                        <input type="text" name="address" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple focus:border-transparent transition-all outline-none">
                    </div>
                    
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City</label>
                        <input type="text" name="city" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple focus:border-transparent transition-all outline-none">
                    </div>
                    
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Payment Method</h2>
                    <div class="p-4 border border-gray-200 dark:border-zinc-700 rounded-xl mb-8 flex items-center gap-4 bg-gray-50 dark:bg-zinc-800/50">
                        <input type="radio" checked class="text-neonPurple focus:ring-neonPurple">
                        <span class="text-gray-900 dark:text-white font-medium">Cash on Delivery</span>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-neonBlue to-neonPurple text-white py-4 rounded-xl font-bold text-lg hover:shadow-[0_0_20px_rgba(188,19,254,0.4)] transition-all">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
        
        <aside class="w-full lg:w-96 flex-shrink-0">
            <div class="bg-gray-50 dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 rounded-3xl p-8 sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Order Items</h3>
                <div id="checkout-items" class="space-y-4 mb-6 max-h-64 overflow-y-auto pr-2">
                </div>
                <div class="border-t border-gray-200 dark:border-zinc-800 pt-6">
                    <div class="flex justify-between items-center mb-2 text-gray-600 dark:text-gray-400">
                        <span>Subtotal</span>
                        <span id="checkout-subtotal" class="font-medium">$0.00</span>
                    </div>
                    <div class="flex justify-between items-center mb-4 text-gray-600 dark:text-gray-400">
                        <span>Shipping</span>
                        <span class="text-neonBlue font-medium">Free</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-zinc-800">
                        <span class="text-xl font-bold text-gray-900 dark:text-white">Total</span>
                        <span id="checkout-total" class="text-2xl font-black text-neonPurple">$0.00</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    let cart = JSON.parse(localStorage.getItem('mazen_cart')) || [];
    if(cart.length === 0) {
        window.location.href = 'cart.php';
        return;
    }
    
    const itemsContainer = document.getElementById('checkout-items');
    let total = 0;
    let html = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `
            <div class="flex items-center gap-4 relative py-2">
                <div class="relative">
                    <img src="${item.image}" alt="" class="w-16 h-16 object-cover rounded-lg bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700">
                    <span class="absolute -top-2 -right-2 bg-gray-900 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full font-bold">${item.quantity}</span>
                </div>
                <div class="flex-grow">
                    <div class="text-sm font-medium text-gray-900 dark:text-white line-clamp-2">${item.name}</div>
                </div>
                <div class="text-sm font-bold text-gray-900 dark:text-white whitespace-nowrap">$${itemTotal.toFixed(2)}</div>
            </div>
        `;
    });
    
    itemsContainer.innerHTML = html;
    document.getElementById('checkout-subtotal').innerText = '$' + total.toFixed(2);
    document.getElementById('checkout-total').innerText = '$' + total.toFixed(2);
    document.getElementById('cart_data').value = JSON.stringify(cart);
    document.getElementById('cart_total').value = total.toFixed(2);
});
</script>

<?php require_once '../includes/footer.php'; ?>
