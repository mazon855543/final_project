CREATE DATABASE IF NOT EXISTS mazen_store_db;
USE mazen_store_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2) DEFAULT NULL,
    image VARCHAR(500) NOT NULL,
    image2 VARCHAR(500) DEFAULT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    gender VARCHAR(50) DEFAULT 'Unisex',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(50) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin_users (username, password) VALUES ('admin', '21232f297a57a5a743894a0e4a801fc3');

INSERT INTO products (name, price, discount_price, image, image2, description, category, gender) VALUES
('Men\'s Premium Urban Tee', 45.00, 35.00, 'https://images.unsplash.com/photo-1552642986-ccb41e7059e7?w=800', NULL, 'High-end cotton tee with a structured fit.', 'Fashion', 'Men'),
('Men\'s Noir Minimalist Tee', 38.00, NULL, 'https://images.unsplash.com/photo-1626806851009-c98659eb1af0?w=800', NULL, 'Versatile black tee for a sleek urban look.', 'Fashion', 'Men'),
('Men\'s Slate Heritage Tee', 42.00, 32.00, 'https://images.unsplash.com/photo-1622445275463-afa2ab738c34?w=800', NULL, 'Vintage-feel gray cotton with premium texture.', 'Fashion', 'Men'),
('Men\'s Cobalt Signature Tee', 35.00, NULL, 'https://images.unsplash.com/photo-1574180566232-aaad1b5b8450?w=800', NULL, 'Standout blue tee for a bold statement.', 'Fashion', 'Men'),
('Men\'s Essential Gray Hoodie', 85.00, 70.00, 'https://images.unsplash.com/photo-1537006664250-53dc386a3a1b?w=800', NULL, 'Heavyweight fleece for ultimate comfort.', 'Fashion', 'Men'),
('Men\'s Stealth Obsidian Hoodie', 95.00, 80.00, 'https://images.unsplash.com/photo-1706067107607-b604fb5605bc?w=800', NULL, 'Matte black tech hoodie with a modern silhouette.', 'Fashion', 'Men'),
('Men\'s Ivory Comfort Hoodie', 80.00, NULL, 'https://images.unsplash.com/photo-1620911014470-a7b48583dcb4?w=800', NULL, 'Crisp white hoodie for clean layering.', 'Fashion', 'Men'),
('Men\'s Heritage Navy Hoodie', 75.00, 60.00, 'https://images.unsplash.com/photo-1616866459202-734d843a15ee?w=800', NULL, 'Classic navy blue comfort item.', 'Fashion', 'Men'),
('Men\'s Tailored Sand Chinos', 78.00, 65.00, 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=800', NULL, 'Sharp tailored chinos for a professional edge.', 'Fashion', 'Men'),
('Men\'s Straight Indigo Denim', 120.00, NULL, 'https://images.unsplash.com/photo-1584865288642-42078afe6942?w=800', NULL, 'Premium raw denim with straight-cut elegance.', 'Fashion', 'Men'),
('Men\'s Slate Cargo Trousers', 90.00, 75.00, 'https://images.unsplash.com/photo-1548883354-7622d03aca27?w=800', NULL, 'Functional utility pants with a tailored fit.', 'Fashion', 'Men'),
('Men\'s Modern Khaki Pants', 85.00, 70.00, 'https://images.unsplash.com/photo-1552903905-5e39e774e375?w=800', NULL, 'Contemporary khaki trousers for daily movement.', 'Fashion', 'Men'),
('Men\'s Ace White Sneakers', 150.00, 120.00, 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=800', NULL, 'Minimalist white leather low-tops.', 'Fashion', 'Men'),
('Men\'s Maverick Court Shoes', 165.00, NULL, 'https://images.unsplash.com/photo-1600269452121-4f2416e55c28?w=800', NULL, 'Bold multi-color lifestyle sneakers.', 'Fashion', 'Men'),
('Men\'s Vector Tech Trainers', 140.00, 115.00, 'https://images.unsplash.com/photo-1556906781-9a412961c28c?w=800', NULL, 'High-performance sole for urban exploration.', 'Fashion', 'Men'),
('Men\'s Lunar Runner Shoes', 135.00, 110.00, 'https://images.unsplash.com/photo-1586525198428-225f6f12cff5?w=800', NULL, 'Modern athletic footwear for all-day support.', 'Fashion', 'Men'),
('Men\'s Artisanal Denim Jacket', 145.00, 120.00, 'https://images.unsplash.com/photo-1611312449408-fcece27cdbb7?w=800', NULL, 'Fitted denim jacket with artisanal washing.', 'Fashion', 'Men'),
('Men\'s Slate Commuter Jacket', 180.00, NULL, 'https://images.unsplash.com/photo-1675877879221-871aa9f7c314?w=800', NULL, 'Water-resistant lightweight outer layer.', 'Fashion', 'Men'),
('Men\'s Arctic Winter Bomber', 220.00, 180.00, 'https://images.unsplash.com/photo-1714114658323-04cfe3214f21?w=800', NULL, 'Insulated bomber for winter extremes.', 'Fashion', 'Men'),
('Men\'s Signature Biker Leather', 380.00, 320.00, 'https://images.unsplash.com/photo-1657349038547-b18a07fb4329?w=800', NULL, 'Supremely soft leather in a classic silhouette.', 'Fashion', 'Men'),
('Men\'s Executive Chronograph', 349.00, 299.00, 'https://images.unsplash.com/photo-1615368144592-44708889c926?w=800', NULL, 'Precision timepiece with a rich leather strap.', 'Accessories', 'Men'),
('Men\'s Stealth Obsidian Watch', 280.00, NULL, 'https://images.unsplash.com/photo-1618215649872-6e3143a716ec?w=800', NULL, 'Matte black minimalist metal watch.', 'Accessories', 'Men'),
('Men\'s Monarch Silver Watch', 420.00, 380.00, 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=800', NULL, 'Luxury silver links with a sapphire face.', 'Accessories', 'Men'),
('Men\'s Navigator Divers Watch', 310.00, NULL, 'https://images.unsplash.com/photo-1456444029056-7dfaeeb83a19?w=800', NULL, 'Robust steel watch for aquatic adventures.', 'Accessories', 'Men'),
('Men\'s Horizon Copper Watch', 195.00, 160.00, 'https://images.unsplash.com/photo-1623998021446-45cd9b269056?w=800', NULL, 'Vintage-feel watch with copper accents.', 'Accessories', 'Men'),
('Men\'s Stellar Aviator Shades', 150.00, 125.00, 'https://images.unsplash.com/photo-1714356590155-f896e15d21c9?w=800', NULL, 'Iconic wire-frame aviators with polarized lenses.', 'Accessories', 'Men'),
('Men\'s Tortoise Modern Shades', 140.00, NULL, 'https://images.unsplash.com/photo-1590526599411-42bcd63d50fe?w=800', NULL, 'Contemporary wayfarers in a tortoise finish.', 'Accessories', 'Men'),
('Men\'s Noir Sport Sunglasses', 115.00, 95.00, 'https://images.unsplash.com/photo-1732139637229-4be95d41cce8?w=800', NULL, 'Matte black frames for active lifestyles.', 'Accessories', 'Men'),
('Men\'s Heritage Bifold Wallet', 75.00, 55.00, 'https://images.unsplash.com/photo-1611099024089-7f57ca9aca7f?w=800', NULL, 'Hand-stitched leather wallet in cognac.', 'Accessories', 'Men'),
('Men\'s Ultra-Slim Card Case', 45.00, NULL, 'https://images.unsplash.com/photo-1675668409093-244704d3ba93?w=800', NULL, 'Minimalist card holder for the essential traveler.', 'Accessories', 'Men'),
('Women\'s Velvet Evening Gown', 320.00, 260.00, 'https://images.unsplash.com/photo-1671848633245-79cc98b0dbe8?w=800', NULL, 'Elegant floor-length velvet for galas.', 'Fashion', 'Women'),
('Women\'s Midnight Silk Slip', 165.00, 135.00, 'https://images.unsplash.com/photo-1602010069450-0a62034f235c?w=800', NULL, 'Glossy silk dress with delicate straps.', 'Fashion', 'Women'),
('Women\'s Aria Floral Midi', 190.00, NULL, 'https://images.unsplash.com/photo-1495385794356-15371f348c31?w=800', NULL, 'Botanical print midi for a feminine touch.', 'Fashion', 'Women'),
('Women\'s Ethereal White Gown', 245.00, 199.00, 'https://images.unsplash.com/photo-1614786269829-d24616faf56d?w=800', NULL, 'Flowing romantic dress in pure ivory.', 'Fashion', 'Women'),
('Women\'s Signature Party Dress', 180.00, NULL, 'https://images.unsplash.com/photo-1599662875272-64de8289f6d8?w=800', NULL, 'Stunning cocktail attire for a standout night.', 'Fashion', 'Women'),
('Women\'s Boho Summer Maxi', 130.00, 110.00, 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=800', NULL, 'Breezy multi-layered dress for warm days.', 'Fashion', 'Women'),
('Women\'s Luxe Emerald Gown', 295.00, NULL, 'https://images.unsplash.com/photo-1534875756527-5e8e4392005f?w=800', NULL, 'Deep emerald satin for a royal aesthetic.', 'Fashion', 'Women'),
('Women\'s Ribbed Knit Crop', 48.00, 38.00, 'https://images.unsplash.com/photo-1596596866830-f01857e2ac4f?w=800', NULL, 'Soft-stretch ribbed knit for daily style.', 'Fashion', 'Women'),
('Women\'s Linen Blend Crop', 55.00, NULL, 'https://images.unsplash.com/photo-1760551600405-54c70e6d7f42?w=800', NULL, 'Breathable linen top in a natural hue.', 'Fashion', 'Women'),
('Women\'s Seamless Silk Camisole', 65.00, 52.00, 'https://images.unsplash.com/photo-1760551601753-9bc58cecdb4f?w=800', NULL, 'Smooth silk crop for high-end layering.', 'Fashion', 'Women'),
('Women\'s Aero Sport Crop', 60.00, NULL, 'https://images.unsplash.com/photo-1760552069014-78ff72ee7cac?w=800', NULL, 'Athletic-inspired crop for active grace.', 'Fashion', 'Women'),
('Women\'s Zenith Classic Crop', 35.00, 25.00, 'https://images.unsplash.com/photo-1760509370911-b134eaa23d5a?w=800', NULL, 'Essential minimalist crop for every day.', 'Fashion', 'Women'),
('Women\'s Satin Night Crop', 75.00, 60.00, 'https://images.unsplash.com/photo-1760044567401-393a152ead5e?w=800', NULL, 'Sophisticated satin crop for evening wear.', 'Fashion', 'Women'),
('Women\'s Bohemian Lace Crop', 68.00, NULL, 'https://images.unsplash.com/photo-1537223419767-a8e6d78e27b8?w=800', NULL, 'Delicate lace detailing on a loose cotton base.', 'Fashion', 'Women'),
('Women\'s Aria Flowing Trousers', 115.00, 95.00, 'https://images.unsplash.com/photo-1768289222413-2ed4528bee86?w=800', NULL, 'High-waisted silk wide-leg pants for grace.', 'Fashion', 'Women'),
('Women\'s Tailored Charcoal Pants', 140.00, NULL, 'https://images.unsplash.com/photo-1767785829193-191aae29045b?w=800', NULL, 'Sharp pleated trousers in refined wool.', 'Fashion', 'Women'),
('Women\'s Linen Breeze Wide-Leg', 95.00, 75.00, 'https://images.unsplash.com/photo-1768289222309-23f768607538?w=800', NULL, 'Cool cooling linen for summer elegance.', 'Fashion', 'Women'),
('Women\'s Urban Slate Wide-Leg', 125.00, NULL, 'https://images.unsplash.com/photo-1768803968289-3b01745ab74c?w=800', NULL, 'Modern loose-fit trousers for a city look.', 'Fashion', 'Women'),
('Women\'s Pleated Ivory Trousers', 130.00, 110.00, 'https://images.unsplash.com/photo-1764764860028-fd5bee169217?w=800', NULL, 'Stunningly textured ivory wide-leg pants.', 'Fashion', 'Women'),
('Women\'s Orchid Flowing Pants', 115.00, 95.00, 'https://images.unsplash.com/photo-1767077281212-1b786ddf28c1?w=800', NULL, 'Soft pastel tones for a fluid silhouette.', 'Fashion', 'Women'),
('Women\'s Petite Leather Crossbody', 165.00, 135.00, 'https://images.unsplash.com/photo-1656396795249-8efb9bdebf51?w=800', NULL, 'Sleek grain leather bag with gold hardware.', 'Accessories', 'Women'),
('Women\'s Signature Luxe Tote', 290.00, NULL, 'https://images.unsplash.com/photo-1751522937993-46b83342398b?w=800', NULL, 'Spacious designer tote for the high-end professional.', 'Accessories', 'Women'),
('Women\'s Artisan Leather Handbag', 240.00, 199.00, 'https://images.unsplash.com/photo-1751522925876-79bfeae6fbfb?w=800', NULL, 'Hand-stitched leather in rich burgundy.', 'Accessories', 'Women'),
('Women\'s Midnight Evening Clutch', 120.00, 95.00, 'https://images.unsplash.com/photo-1691480288782-142b953cf664?w=800', NULL, 'Minimalist black clutch for formal nights.', 'Accessories', 'Women'),
('Women\'s Stellar Leather Shoulder', 180.00, NULL, 'https://images.unsplash.com/photo-1691480150204-66dd1eb77391?w=800', NULL, 'Chic leather shoulder bag with a modern strap.', 'Accessories', 'Women'),
('Women\'s Pearl & Rose Watch', 245.00, 210.00, 'https://images.unsplash.com/photo-1451290337906-ac938fc89bce?w=800', NULL, 'Mother-of-pearl face with a rose gold mesh.', 'Accessories', 'Women'),
('Women\'s Celestial Silver Watch', 210.00, NULL, 'https://images.unsplash.com/photo-1590736969955-71cc94801759?w=800', NULL, 'Classic silver design for timeless style.', 'Accessories', 'Women'),
('Women\'s Monarch Gold Watch', 270.00, 235.00, 'https://images.unsplash.com/photo-1653651460770-73513a4b25a5?w=800', NULL, 'Stunning gold casing for a jewelry-like feel.', 'Accessories', 'Women'),
('Women\'s Vintage Cat-Eye Shades', 175.00, 145.00, 'https://images.unsplash.com/photo-1531335843837-11353e3c87c5?w=800', NULL, 'Retro inspired frames with UV protection.', 'Accessories', 'Women'),
('Women\'s Oversized Glamour Shades', 195.00, NULL, 'https://images.unsplash.com/photo-1620743364130-8a1669f00b64?w=800', NULL, 'Bold oversized sunglasses for a chic statement.', 'Accessories', 'Women');
