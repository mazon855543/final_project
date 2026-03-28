<?php
require_once '../includes/config.php';

if (isset($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);
    $sql = "SELECT id, name, price, discount_price, image FROM products WHERE name LIKE '%$q%' OR category LIKE '%$q%' LIMIT 5";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $currentPrice = $row['discount_price'] ? $row['discount_price'] : $row['price'];
            echo '<a href="' . BASE_URL . 'pages/product-details.php?id=' . $row['id'] . '" class="flex items-center gap-4 p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors border-b border-gray-100 dark:border-gray-800 last:border-0">';
            echo '<img src="' . htmlspecialchars($row['image']) . '" alt="" class="w-12 h-12 object-cover rounded-md">';
            echo '<div>';
            echo '<div class="text-sm font-bold text-gray-900 dark:text-white">' . htmlspecialchars($row['name']) . '</div>';
            echo '<div class="text-sm text-neonBlue">$' . $currentPrice . '</div>';
            echo '</div>';
            echo '</a>';
        }
    } else {
        echo '<div class="p-4 text-center text-gray-500 dark:text-gray-400">No products found</div>';
    }
}
?>
