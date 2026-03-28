<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $success = true;
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 min-h-[70vh]">
    <div class="text-center max-w-2xl mx-auto mb-16 reveal active">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">Get in Touch</h1>
        <p class="text-lg text-gray-600 dark:text-gray-400">Have questions about our products, premium services, or an existing order? Our team is ready to assist.</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-5xl mx-auto reveal active">
        <div>
            <div class="bg-white dark:bg-zinc-900 p-8 rounded-3xl shadow-xl border border-gray-100 dark:border-zinc-800">
                <?php if($success): ?>
                    <div class="bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 p-6 rounded-2xl text-center mb-6">
                        <i class="fas fa-check-circle text-4xl mb-4"></i>
                        <h3 class="text-xl font-bold mb-2">Message Sent!</h3>
                        <p>We've received your query and will reply shortly.</p>
                    </div>
                <?php else: ?>
                <form action="contact.php" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                        <input type="text" name="name" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonBlue outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message</label>
                        <textarea name="message" rows="5" required class="w-full bg-gray-50 dark:bg-zinc-800 border border-gray-300 dark:border-zinc-700 rounded-xl p-3 text-gray-900 dark:text-white focus:ring-2 focus:ring-neonPurple outline-none transition-all resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-gray-900 dark:bg-white text-white dark:text-black py-4 rounded-xl font-bold text-lg hover:bg-gray-800 dark:hover:bg-gray-200 transition-colors">
                        Send Message
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="space-y-8 flex flex-col justify-center">
            <div class="flex items-start gap-6">
                <div class="w-14 h-14 bg-neonBlue/10 text-neonBlue rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Headquarters</h3>
                    <p class="text-gray-600 dark:text-gray-400">123 Premium Lane, Tech District<br>Cairo, Egypt</p>
                </div>
            </div>
            <div class="flex items-start gap-6">
                <div class="w-14 h-14 bg-neonPurple/10 text-neonPurple rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Email Us</h3>
                    <p class="text-gray-600 dark:text-gray-400">support@mazenstore.com<br>sales@mazenstore.com</p>
                </div>
            </div>
            <div class="flex items-start gap-6">
                <div class="w-14 h-14 bg-neonBlue/10 text-neonBlue rounded-2xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fas fa-phone"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Call Us</h3>
                    <p class="text-gray-600 dark:text-gray-400">+20 100 123 4567<br>Mon-Fri, 9am - 6pm</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
