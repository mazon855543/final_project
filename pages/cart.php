<?php
require_once '../includes/config.php';
require_once '../includes/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 min-h-[60vh]">
    <h1 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-8">Shopping Cart</h1>
    
    <div class="flex flex-col lg:flex-row gap-12">
        <div class="flex-grow" id="cart-container">
            <div class="text-center py-20 bg-white dark:bg-zinc-900 rounded-2xl border border-gray-100 dark:border-zinc-800 flex flex-col items-center justify-center">
                <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-neonPurple mb-4"></div>
                <p class="text-gray-500 dark:text-gray-400">Loading cart...</p>
            </div>
        </div>
        
        <aside class="w-full lg:w-96 flex-shrink-0">
            <div class="bg-white dark:bg-zinc-900 border border-gray-100 dark:border-zinc-800 rounded-3xl p-8 sticky top-24 shadow-xl">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Order Summary</h3>
                <div class="space-y-4 mb-6 text-gray-600 dark:text-gray-300">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span id="summary-subtotal" class="font-bold text-gray-900 dark:text-white">$0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Shipping</span>
                        <span class="font-bold text-neonBlue">Free</span>
                    </div>
                </div>
                <div class="border-t border-gray-200 dark:border-zinc-800 pt-6 mb-8 flex justify-between items-center">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">Total</span>
                    <span id="summary-total" class="text-3xl font-black text-neonPurple">$0.00</span>
                </div>
                <a href="checkout.php" id="checkout-btn" class="block w-full text-center bg-gray-900 dark:bg-white text-white dark:text-black py-4 rounded-xl font-bold text-lg hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors pointer-events-none opacity-50">
                    Proceed to Checkout <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', renderCart);

function renderCart() {
    const container = document.getElementById('cart-container');
    const subtotalEl = document.getElementById('summary-subtotal');
    const totalEl = document.getElementById('summary-total');
    const checkoutBtn = document.getElementById('checkout-btn');
    
    let cart = JSON.parse(localStorage.getItem('mazen_cart')) || [];
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-20 bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800 flex flex-col items-center justify-center">
                <div class="w-24 h-24 bg-gray-100 dark:bg-zinc-800 text-gray-400 rounded-full flex items-center justify-center text-5xl mb-6">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Your cart is empty</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-sm">Looks like you haven't added any products to your cart yet. Discover our premium collection!</p>
                <a href="products.php" class="inline-block bg-gradient-to-r from-neonBlue to-neonPurple text-white px-8 py-3 rounded-full font-bold shadow-lg hover:shadow-neonPurple/50 transition-all hover:-translate-y-1">Start Shopping</a>
            </div>
        `;
        subtotalEl.innerText = '$0.00';
        totalEl.innerText = '$0.00';
        checkoutBtn.classList.add('pointer-events-none', 'opacity-50');
        return;
    }
    
    checkoutBtn.classList.remove('pointer-events-none', 'opacity-50');
    
    let html = '<div class="space-y-6">';
    let total = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        html += `
            <div class="flex flex-col sm:flex-row items-center gap-6 p-6 bg-white dark:bg-zinc-900 rounded-3xl border border-gray-100 dark:border-zinc-800 shadow-sm relative reveal active group">
                <button onclick="removeItem(${index})" class="absolute top-4 right-4 text-gray-300 hover:text-red-500 transition-colors bg-white dark:bg-zinc-800 w-8 h-8 rounded-full flex items-center justify-center shadow-sm">
                    <i class="fas fa-times"></i>
                </button>
                <a href="product-details.php?id=${item.id}" class="shrink-0"><img src="${item.image}" alt="" class="w-32 h-32 object-cover rounded-2xl bg-gray-50 dark:bg-zinc-800 hover:scale-105 transition-transform"></a>
                <div class="flex-grow w-full">
                    <a href="product-details.php?id=${item.id}"><h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 hover:text-neonBlue transition-colors">${item.name}</h3></a>
                    <div class="text-neonBlue font-extrabold text-xl mb-4">$${item.price.toFixed(2)}</div>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center bg-gray-100 dark:bg-zinc-800 rounded-lg p-1">
                            <button onclick="updateQty(${index}, -1)" class="w-8 h-8 flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-zinc-700 rounded-md transition-colors">-</button>
                            <span class="w-12 text-center font-bold text-gray-900 dark:text-white">${item.quantity}</span>
                            <button onclick="updateQty(${index}, 1)" class="w-8 h-8 flex items-center justify-center text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-zinc-700 rounded-md transition-colors">+</button>
                        </div>
                        <div class="font-bold text-gray-500 dark:text-gray-400">Total: $${itemTotal.toFixed(2)}</div>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += `
        <div class="flex justify-end p-4">
            <button onclick="clearCart()" class="text-red-500 hover:text-red-600 font-bold transition-colors">
                <i class="fas fa-trash-alt mr-2"></i> Clear Cart
            </button>
        </div>
    </div>`;
    
    container.innerHTML = html;
    subtotalEl.innerText = '$' + total.toFixed(2);
    totalEl.innerText = '$' + total.toFixed(2);
}

function updateQty(index, change) {
    let cart = JSON.parse(localStorage.getItem('mazen_cart')) || [];
    if (cart[index]) {
        cart[index].quantity += change;
        if (cart[index].quantity < 1) cart[index].quantity = 1;
        localStorage.setItem('mazen_cart', JSON.stringify(cart));
        renderCart();
        updateCartCount();
    }
}

function removeItem(index) {
    let cart = JSON.parse(localStorage.getItem('mazen_cart')) || [];
    if (cart[index]) {
        cart.splice(index, 1);
        localStorage.setItem('mazen_cart', JSON.stringify(cart));
        renderCart();
        updateCartCount();
        showToast('Item removed from cart', 'info');
    }
}

function clearCart() {
    if(confirm('Are you sure you want to clear your cart?')) {
        localStorage.removeItem('mazen_cart');
        renderCart();
        updateCartCount();
        showToast('Cart cleared', 'info');
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
