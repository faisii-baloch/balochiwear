-- seed_products.sql
-- Creates products table and inserts sample products for Balochi Wear

CREATE TABLE IF NOT EXISTS `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`name`, `slug`, `description`, `price`, `image`, `status`) VALUES
('Signature Balochi Dress', 'signature-balochi-dress', 'Handcrafted signature Balochi dress with fine embroidery.', 199.00, 'service-balochi-clothing.jpg', 'active'),
('Custom Tailoring Package', 'custom-tailoring-package', 'Full tailoring package including fittings and alterations.', 79.00, 'service-tailoring.jpg', 'active'),
('Artisan Embroidery Piece', 'artisan-embroidery-piece', 'Delicate handmade embroidery to accent your garments.', 149.00, 'service-embroidery.jpg', 'active'),
('Bridal Luxury Gown', 'bridal-luxury-gown', 'Bridal collection gown with premium finishing.', 499.00, 'service-bridal.jpg', 'active'),
('Worldwide Shipping Service', 'worldwide-shipping', 'Reliable international shipping for your orders.', 25.00, 'service-shipping.jpg', 'active'),
('Returns & Exchanges', 'returns-exchanges', 'Seamless return and exchange service policy.', 0.00, 'service-returns.jpg', 'active');

-- You can run this file via the MySQL client or phpMyAdmin, or create a small migration script to execute it.
