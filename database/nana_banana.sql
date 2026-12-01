CREATE DATABASE IF NOT EXISTS nana_banana
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nana_banana;

CREATE TABLE IF NOT EXISTS categories (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  icon VARCHAR(50) NOT NULL DEFAULT 'bi-tag',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  sku VARCHAR(50) NOT NULL,
  category_id INT(10) UNSIGNED DEFAULT NULL,
  name VARCHAR(150) NOT NULL,
  unit VARCHAR(30) NOT NULL DEFAULT 'pcs',
  description TEXT NULL,
  price DECIMAL(12,0) NOT NULL DEFAULT 0,
  cost DECIMAL(12,0) NOT NULL DEFAULT 0,
  stock INT(11) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_sku (sku),
  KEY idx_products_category (category_id),
  KEY idx_products_active (is_active),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_sizes (
  product_id INT(10) UNSIGNED NOT NULL,
  size VARCHAR(8) NOT NULL,
  stock INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (product_id, size),
  CONSTRAINT fk_sizes_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  address TEXT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  points INT(11) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  user_id INT(10) UNSIGNED DEFAULT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  order_type ENUM('instore','pickup','delivery','dine_in','takeaway') NOT NULL DEFAULT 'instore',
  table_no VARCHAR(10) DEFAULT NULL,
  address TEXT NULL,
  notes TEXT NULL,
  payment_method VARCHAR(30) NOT NULL DEFAULT 'kasir',
  items_total DECIMAL(14,0) NOT NULL DEFAULT 0,
  base_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
  delivery_fee DECIMAL(12,0) NOT NULL DEFAULT 0,
  discount DECIMAL(12,0) NOT NULL DEFAULT 0,
  total DECIMAL(14,0) NOT NULL DEFAULT 0,
  points_awarded INT(11) NOT NULL DEFAULT 0,
  status ENUM('pending','menunggu_konfirmasi','diproses','siap_diambil','selesai','batal') NOT NULL DEFAULT 'menunggu_konfirmasi',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_code (code),
  KEY idx_orders_user (user_id),
  KEY idx_orders_status (status),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT(10) UNSIGNED NOT NULL,
  product_id INT(10) UNSIGNED DEFAULT NULL,
  product_name VARCHAR(150) NOT NULL,
  size VARCHAR(8) DEFAULT NULL,
  price DECIMAL(12,0) NOT NULL,
  cost DECIMAL(12,0) NOT NULL DEFAULT 0,
  qty INT(11) NOT NULL,
  subtotal DECIMAL(14,0) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_items_order (order_id),
  KEY idx_items_product (product_id),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stock_audits (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id INT(10) UNSIGNED NOT NULL,
  size VARCHAR(8) NOT NULL,
  system_stock INT(11) NOT NULL,
  physical_stock INT(11) NOT NULL,
  status ENUM('draft','adjusted') NOT NULL DEFAULT 'draft',
  note VARCHAR(255) DEFAULT NULL,
  audited_by VARCHAR(100) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL,
  PRIMARY KEY (id),
  KEY idx_audit_variant (product_id, size),
  KEY idx_audit_status (status),
  CONSTRAINT fk_audit_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE products ADD COLUMN IF NOT EXISTS cost DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price;
ALTER TABLE order_items ADD COLUMN IF NOT EXISTS cost DECIMAL(12,0) NOT NULL DEFAULT 0 AFTER price;

INSERT INTO categories (id, name, slug, icon) VALUES
  (1, 'Manis', 'manis', 'bi-heart'),
  (2, 'Gurih', 'gurih', 'bi-egg-fried'),
  (3, 'Cokelat & Kopi', 'cokelat-kopi', 'bi-cup-hot'),
  (4, 'Pedas', 'pedas', 'bi-fire'),
  (5, 'Matcha & Teh', 'matcha-teh', 'bi-cup-straw')
ON DUPLICATE KEY UPDATE name = VALUES(name), icon = VALUES(icon);

INSERT INTO products (id, sku, category_id, name, unit, description, price, cost, stock, image, is_active) VALUES
  (1, 'NC-001', 1, 'Keripik Pisang Stroberi Segar', 'pack', 'Keripik pisang Nana Crunch rasa Stroberi Segar. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-stroberi-segar.jpg', 1),
  (2, 'NC-002', 1, 'Keripik Pisang Blueberry Manis', 'pack', 'Keripik pisang Nana Crunch rasa Blueberry Manis. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-blueberry-manis.jpg', 1),
  (3, 'NC-003', 1, 'Keripik Pisang Karamel Manis', 'pack', 'Keripik pisang Nana Crunch rasa Karamel Manis. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-karamel-manis.jpg', 1),
  (4, 'NC-004', 2, 'Keripik Pisang Jagung Bakar', 'pack', 'Keripik pisang Nana Crunch rasa Jagung Bakar. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 15000, 9000, 50, 'uploads/products/keripik-pisang-jagung-bakar.jpg', 1),
  (5, 'NC-005', 2, 'Keripik Pisang Telur Asin', 'pack', 'Keripik pisang Nana Crunch rasa Telur Asin. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-telur-asin.jpg', 1),
  (6, 'NC-006', 2, 'Keripik Pisang Sapi Panggang', 'pack', 'Keripik pisang Nana Crunch rasa Sapi Panggang. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-sapi-panggang.jpg', 1),
  (7, 'NC-007', 2, 'Keripik Pisang Ayam Bakar', 'pack', 'Keripik pisang Nana Crunch rasa Ayam Bakar. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-ayam-bakar.jpg', 1),
  (8, 'NC-008', 1, 'Keripik Pisang Jagung Manis', 'pack', 'Keripik pisang Nana Crunch rasa Jagung Manis. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 14000, 8400, 50, 'uploads/products/keripik-pisang-jagung-manis.jpg', 1),
  (9, 'NC-009', 2, 'Keripik Pisang Ayam Lada Hitam', 'pack', 'Keripik pisang Nana Crunch rasa Ayam Lada Hitam. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-ayam-lada-hitam.jpg', 1),
  (10, 'NC-010', 2, 'Keripik Pisang Ayam Bumbu Bali', 'pack', 'Keripik pisang Nana Crunch rasa Ayam Bumbu Bali. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-ayam-bumbu-bali.jpg', 1),
  (11, 'NC-011', 2, 'Keripik Pisang Rumput Laut', 'pack', 'Keripik pisang Nana Crunch rasa Rumput Laut. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-rumput-laut.jpg', 1),
  (12, 'NC-012', 1, 'Keripik Pisang Susu Vanila', 'pack', 'Keripik pisang Nana Crunch rasa Susu Vanila. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 15000, 9000, 50, 'uploads/products/keripik-pisang-susu-vanila.jpg', 1),
  (13, 'NC-013', 1, 'Keripik Pisang Madu Asli', 'pack', 'Keripik pisang Nana Crunch rasa Madu Asli. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-madu-asli.jpg', 1),
  (14, 'NC-014', 3, 'Keripik Pisang Coklat Kacang', 'pack', 'Keripik pisang Nana Crunch rasa Coklat Kacang. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-coklat-kacang.jpg', 1),
  (15, 'NC-015', 4, 'Keripik Pisang Cabai Hijau', 'pack', 'Keripik pisang Nana Crunch rasa Cabai Hijau. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 15000, 9000, 50, 'uploads/products/keripik-pisang-cabai-hijau.jpg', 1),
  (16, 'NC-016', 3, 'Keripik Pisang Tiramisu', 'pack', 'Keripik pisang Nana Crunch rasa Tiramisu. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 19000, 11400, 50, 'uploads/products/keripik-pisang-tiramisu.jpg', 1),
  (17, 'NC-017', 5, 'Keripik Pisang Green Tea Almond', 'pack', 'Keripik pisang Nana Crunch rasa Green Tea Almond. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 19000, 11400, 50, 'uploads/products/keripik-pisang-green-tea-almond.jpg', 1),
  (18, 'NC-018', 3, 'Keripik Pisang Coklat Mint', 'pack', 'Keripik pisang Nana Crunch rasa Coklat Mint. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-coklat-mint.jpg', 1),
  (19, 'NC-019', 1, 'Keripik Pisang Kacang Mede', 'pack', 'Keripik pisang Nana Crunch rasa Kacang Mede. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 20000, 12000, 50, 'uploads/products/keripik-pisang-kacang-mede.jpg', 1),
  (20, 'NC-020', 1, 'Keripik Pisang Durian Montong', 'pack', 'Keripik pisang Nana Crunch rasa Durian Montong. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 22000, 13200, 50, 'uploads/products/keripik-pisang-durian-montong.jpg', 1),
  (21, 'NC-021', 1, 'Keripik Pisang Nangka Madu', 'pack', 'Keripik pisang Nana Crunch rasa Nangka Madu. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-nangka-madu.jpg', 1),
  (22, 'NC-022', 4, 'Keripik Pisang Keju Pedas Manis', 'pack', 'Keripik pisang Nana Crunch rasa Keju Pedas Manis. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-keju-pedas-manis.jpg', 1),
  (23, 'NC-023', 4, 'Keripik Pisang Telur Asin Pedas', 'pack', 'Keripik pisang Nana Crunch rasa Telur Asin Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-telur-asin-pedas.jpg', 1),
  (24, 'NC-024', 4, 'Keripik Pisang Ayam Bumbu Rujak', 'pack', 'Keripik pisang Nana Crunch rasa Ayam Bumbu Rujak. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-ayam-bumbu-rujak.jpg', 1),
  (25, 'NC-025', 4, 'Keripik Pisang Jagung Bakar Pedas', 'pack', 'Keripik pisang Nana Crunch rasa Jagung Bakar Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-jagung-bakar-pedas.jpg', 1),
  (26, 'NC-026', 4, 'Keripik Pisang Rumput Laut Pedas', 'pack', 'Keripik pisang Nana Crunch rasa Rumput Laut Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-rumput-laut-pedas.jpg', 1),
  (27, 'NC-027', 2, 'Keripik Pisang Kari Ayam', 'pack', 'Keripik pisang Nana Crunch rasa Kari Ayam. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-kari-ayam.jpg', 1),
  (28, 'NC-028', 2, 'Keripik Pisang Pizza Keju', 'pack', 'Keripik pisang Nana Crunch rasa Pizza Keju. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-pizza-keju.jpg', 1),
  (29, 'NC-029', 2, 'Keripik Pisang Barbeque Madu', 'pack', 'Keripik pisang Nana Crunch rasa Barbeque Madu. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-barbeque-madu.jpg', 1),
  (30, 'NC-030', 3, 'Keripik Pisang Kopi Moka', 'pack', 'Keripik pisang Nana Crunch rasa Kopi Moka. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 19000, 11400, 50, 'uploads/products/keripik-pisang-kopi-moka.jpg', 1),
  (31, 'NC-031', 5, 'Keripik Pisang Matcha Latte', 'pack', 'Keripik pisang Nana Crunch rasa Matcha Latte. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 20000, 12000, 50, 'uploads/products/keripik-pisang-matcha-latte.jpg', 1),
  (32, 'NC-032', 4, 'Keripik Pisang Balado Pedas', 'pack', 'Keripik pisang Nana Crunch rasa Balado Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 15000, 9000, 50, 'uploads/products/keripik-pisang-balado-pedas.jpg', 1),
  (33, 'NC-033', 3, 'Keripik Pisang Coklat Classic', 'pack', 'Keripik pisang Nana Crunch rasa Coklat Classic. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 16000, 9600, 50, 'uploads/products/keripik-pisang-coklat-classic.jpg', 1),
  (34, 'NC-034', 5, 'Keripik Pisang Matcha', 'pack', 'Keripik pisang Nana Crunch rasa Matcha. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 18000, 10800, 50, 'uploads/products/keripik-pisang-matcha.jpg', 1),
  (35, 'NC-035', 1, 'Keripik Pisang Taro', 'pack', 'Keripik pisang Nana Crunch rasa Taro. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 17000, 10200, 50, 'uploads/products/keripik-pisang-taro.jpg', 1),
  (36, 'NC-036', 4, 'Keripik Pisang Balado', 'pack', 'Keripik pisang Nana Crunch rasa Balado. Renyah, gurih, bikin nagih. Kemasan 100 gram.', 14000, 8400, 50, 'uploads/products/keripik-pisang-balado.jpg', 1)
ON DUPLICATE KEY UPDATE
  category_id = VALUES(category_id),
  name = VALUES(name),
  unit = VALUES(unit),
  description = VALUES(description),
  price = VALUES(price),
  cost = VALUES(cost),
  image = VALUES(image),
  is_active = VALUES(is_active);

-- Menu tambahan (dari nana.zip)
INSERT INTO products (sku, category_id, name, unit, description, price, cost, stock, image, is_active)
SELECT v.sku, v.category_id, v.name, v.unit, v.description, v.price, v.cost, v.stock, v.image, v.is_active
FROM (
  SELECT 'NC-037' AS sku, 2 AS category_id, 'Keripik Pisang Pizza Margherita' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Pizza Margherita. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-pizza-margherita.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-038' AS sku, 2 AS category_id, 'Keripik Pisang Barbeque Korea' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Barbeque Korea. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-barbeque-korea.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-039' AS sku, 4 AS category_id, 'Keripik Pisang Udang Pedas Manis' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Udang Pedas Manis. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-udang-pedas-manis.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-040' AS sku, 1 AS category_id, 'Keripik Pisang Wijen Madu' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Wijen Madu. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-wijen-madu.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-041' AS sku, 3 AS category_id, 'Keripik Pisang Mete Coklat' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Mete Coklat. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 20000 AS price, 12000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-mete-coklat.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-042' AS sku, 3 AS category_id, 'Keripik Pisang Cookies & Cream' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Cookies & Cream. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-cookies-dan-cream.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-043' AS sku, 1 AS category_id, 'Keripik Pisang Salted Caramel' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Salted Caramel. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-salted-caramel.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-044' AS sku, 1 AS category_id, 'Keripik Pisang Red Velvet Keju' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Red Velvet Keju. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-red-velvet-keju.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-045' AS sku, 4 AS category_id, 'Keripik Pisang Ayam Saus Padang' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Ayam Saus Padang. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-ayam-saus-padang.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-046' AS sku, 4 AS category_id, 'Keripik Pisang Jagung Manis Pedas' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Jagung Manis Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 16000 AS price, 9600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-jagung-manis-pedas.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-047' AS sku, 4 AS category_id, 'Keripik Pisang Rumput Laut Wasabi' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Rumput Laut Wasabi. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-rumput-laut-wasabi.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-048' AS sku, 4 AS category_id, 'Keripik Pisang Sapi Panggang Pedas' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Sapi Panggang Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-sapi-panggang-pedas.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-049' AS sku, 1 AS category_id, 'Keripik Pisang Kacang Pistachio' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kacang Pistachio. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 24000 AS price, 14400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kacang-pistachio.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-050' AS sku, 1 AS category_id, 'Keripik Pisang Almond Panggang' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Almond Panggang. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 21000 AS price, 12600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-almond-panggang.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-051' AS sku, 1 AS category_id, 'Keripik Pisang Maple Butter' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Maple Butter. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-maple-butter.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-052' AS sku, 1 AS category_id, 'Keripik Pisang Leci Bangkok' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Leci Bangkok. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-leci-bangkok.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-053' AS sku, 1 AS category_id, 'Keripik Pisang Kelapa Bakar' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kelapa Bakar. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kelapa-bakar.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-054' AS sku, 1 AS category_id, 'Keripik Pisang Melon Madu' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Melon Madu. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-melon-madu.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-055' AS sku, 4 AS category_id, 'Keripik Pisang Ayam Taliwang' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Ayam Taliwang. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-ayam-taliwang.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-056' AS sku, 2 AS category_id, 'Keripik Pisang Sate Lilit' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Sate Lilit. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-sate-lilit.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-057' AS sku, 2 AS category_id, 'Keripik Pisang Soto Banjar' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Soto Banjar. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-soto-banjar.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-058' AS sku, 2 AS category_id, 'Keripik Pisang Gudeg Jogja' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Gudeg Jogja. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-gudeg-jogja.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-059' AS sku, 4 AS category_id, 'Keripik Pisang Sambal Roa' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Sambal Roa. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-sambal-roa.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-060' AS sku, 2 AS category_id, 'Keripik Pisang Kerang Saus Tiram' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kerang Saus Tiram. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kerang-saus-tiram.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-061' AS sku, 4 AS category_id, 'Keripik Pisang Cumi Bakar Sambal' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Cumi Bakar Sambal. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 20000 AS price, 12000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-cumi-bakar-sambal.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-062' AS sku, 2 AS category_id, 'Keripik Pisang Ikan Asar' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Ikan Asar. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-ikan-asar.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-063' AS sku, 2 AS category_id, 'Keripik Pisang Udang Telur Asin' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Udang Telur Asin. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 20000 AS price, 12000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-udang-telur-asin.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-064' AS sku, 2 AS category_id, 'Keripik Pisang Gulai Kambing' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Gulai Kambing. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 20000 AS price, 12000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-gulai-kambing.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-065' AS sku, 2 AS category_id, 'Keripik Pisang Rawon Sapi' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Rawon Sapi. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-rawon-sapi.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-066' AS sku, 2 AS category_id, 'Keripik Pisang Pecel Madiun' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Pecel Madiun. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 16000 AS price, 9600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-pecel-madiun.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-067' AS sku, 4 AS category_id, 'Keripik Pisang Rujak Cingur' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Rujak Cingur. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-rujak-cingur.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-068' AS sku, 2 AS category_id, 'Keripik Pisang Nasi Krawu' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Nasi Krawu. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-nasi-krawu.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-069' AS sku, 4 AS category_id, 'Keripik Pisang Cabai Rawit Merah' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Cabai Rawit Merah. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 15000 AS price, 9000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-cabai-rawit-merah.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-070' AS sku, 4 AS category_id, 'Keripik Pisang Mangga Muda Pedas' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Mangga Muda Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 16000 AS price, 9600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-mangga-muda-pedas.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-071' AS sku, 3 AS category_id, 'Keripik Pisang Cappuccino Cincau' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Cappuccino Cincau. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-cappuccino-cincau.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-072' AS sku, 1 AS category_id, 'Keripik Pisang Taro Keju' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Taro Keju. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-taro-keju.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-073' AS sku, 3 AS category_id, 'Keripik Pisang Coklat Hazelnut' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Coklat Hazelnut. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 21000 AS price, 12600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-coklat-hazelnut.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-074' AS sku, 1 AS category_id, 'Keripik Pisang Kacang Mete Madu' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kacang Mete Madu. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 21000 AS price, 12600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kacang-mete-madu.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-075' AS sku, 1 AS category_id, 'Keripik Pisang Durian Bakar' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Durian Bakar. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 23000 AS price, 13800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-durian-bakar.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-076' AS sku, 1 AS category_id, 'Keripik Pisang Nangka Crispy' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Nangka Crispy. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-nangka-crispy.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-077' AS sku, 4 AS category_id, 'Keripik Pisang Ayam Geprek Sambal Ijo' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Ayam Geprek Sambal Ijo. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-ayam-geprek-sambal-ijo.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-078' AS sku, 2 AS category_id, 'Keripik Pisang Bebek Betutu' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Bebek Betutu. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 20000 AS price, 12000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-bebek-betutu.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-079' AS sku, 2 AS category_id, 'Keripik Pisang Kambing Guling' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kambing Guling. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 21000 AS price, 12600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kambing-guling.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-080' AS sku, 2 AS category_id, 'Keripik Pisang Rendang Padang' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Rendang Padang. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 21000 AS price, 12600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-rendang-padang.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-081' AS sku, 2 AS category_id, 'Keripik Pisang Sapi Lada Hitam' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Sapi Lada Hitam. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 19000 AS price, 11400 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-sapi-lada-hitam.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-082' AS sku, 1 AS category_id, 'Keripik Pisang Kismis Hitam' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kismis Hitam. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kismis-hitam.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-083' AS sku, 3 AS category_id, 'Keripik Pisang Tiramisu Almond' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Tiramisu Almond. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 20000 AS price, 12000 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-tiramisu-almond.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-084' AS sku, 1 AS category_id, 'Keripik Pisang Kurma Ajwa' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Kurma Ajwa. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 22000 AS price, 13200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-kurma-ajwa.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-085' AS sku, 1 AS category_id, 'Keripik Pisang Mangga Kuweni' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Mangga Kuweni. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 18000 AS price, 10800 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-mangga-kuweni.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-086' AS sku, 1 AS category_id, 'Keripik Pisang Apel Kayu Manis' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Apel Kayu Manis. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-apel-kayu-manis.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-087' AS sku, 1 AS category_id, 'Keripik Pisang Anggur Ungu' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Anggur Ungu. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 17000 AS price, 10200 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-anggur-ungu.jpg' AS image, 1 AS is_active
  UNION ALL
  SELECT 'NC-088' AS sku, 4 AS category_id, 'Keripik Pisang Jeruk Nipis Pedas' AS name, 'pack' AS unit, 'Keripik pisang Nana Crunch rasa Jeruk Nipis Pedas. Renyah, gurih, bikin nagih. Kemasan 100 gram.' AS description, 16000 AS price, 9600 AS cost, 50 AS stock, 'uploads/products/keripik-pisang-jeruk-nipis-pedas.jpg' AS image, 1 AS is_active
) v
WHERE NOT EXISTS (
  SELECT 1 FROM products p
  WHERE p.sku = v.sku COLLATE utf8mb4_unicode_ci OR p.name = v.name COLLATE utf8mb4_unicode_ci
);

INSERT IGNORE INTO product_sizes (product_id, size, stock)
SELECT id, '100G', 50 FROM products;

UPDATE product_sizes SET stock = 50 WHERE size = '100G';

UPDATE products p
SET p.stock = (SELECT COALESCE(SUM(ps.stock), 0) FROM product_sizes ps WHERE ps.product_id = p.id);

ALTER TABLE users MODIFY role ENUM('admin','manager','kasir','customer','gudang') NOT NULL DEFAULT 'customer';
ALTER TABLE users ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role;
ALTER TABLE users ADD COLUMN IF NOT EXISTS last_login DATETIME DEFAULT NULL AFTER created_at;

CREATE TABLE IF NOT EXISTS role_permissions (
  role ENUM('admin','manager','kasir','customer','gudang') NOT NULL,
  permission VARCHAR(80) NOT NULL,
  allowed TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (role, permission)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO role_permissions (role, permission, allowed) VALUES
  ('admin',   'kasir.access',       1), ('admin',   'laporan.view',       1), ('admin',   'opname.manage',      1),
  ('admin',   'pengguna.manage',    1), ('admin',   'pelanggan.manage',   1), ('admin',   'riwayat.manage',     1),
  ('admin',   'produk.manage',      1), ('admin',   'diskon.override',    1), ('admin',   'shift.manage',       1),
  ('admin',   'retur.process',      1),
  ('manager', 'kasir.access',       1), ('manager', 'laporan.view',       1), ('manager', 'opname.manage',      1),
  ('manager', 'pengguna.manage',    0), ('manager', 'pelanggan.manage',   1), ('manager', 'riwayat.manage',     1),
  ('manager', 'produk.manage',      1), ('manager', 'diskon.override',    1), ('manager', 'shift.manage',       1),
  ('manager', 'retur.process',      1),
  ('kasir',   'kasir.access',       1), ('kasir',   'laporan.view',       0), ('kasir',   'opname.manage',      0),
  ('kasir',   'pengguna.manage',    0), ('kasir',   'pelanggan.manage',   0), ('kasir',   'riwayat.manage',     1),
  ('kasir',   'produk.manage',      0), ('kasir',   'diskon.override',    0), ('kasir',   'shift.manage',       1),
  ('kasir',   'retur.process',      0),
  ('customer','kasir.access',       0), ('customer','laporan.view',       0), ('customer','opname.manage',      0),
  ('customer','pengguna.manage',    0), ('customer','pelanggan.manage',   0), ('customer','riwayat.manage',     0),
  ('customer','produk.manage',      0), ('customer','diskon.override',    0), ('customer','shift.manage',       0),
  ('customer','retur.process',      0),
  ('gudang',  'kasir.access',       0), ('gudang',  'laporan.view',       1), ('gudang',  'opname.manage',      1),
  ('gudang',  'pengguna.manage',    0), ('gudang',  'pelanggan.manage',   0), ('gudang',  'riwayat.manage',     0),
  ('gudang',  'produk.manage',      1), ('gudang',  'diskon.override',    0), ('gudang',  'shift.manage',       0),
  ('gudang',  'retur.process',      0);

CREATE TABLE IF NOT EXISTS store_settings (
  setting_key VARCHAR(80) NOT NULL,
  setting_value VARCHAR(255) NOT NULL DEFAULT '',
  label VARCHAR(150) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  updated_at DATETIME DEFAULT NULL,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO store_settings (setting_key, setting_value, label, description) VALUES
  ('max_kasir_discount_percent', '10', 'Batas Diskon Kasir', 'Maksimal diskon persentase yang boleh diberikan kasir tanpa persetujuan manager.');

CREATE TABLE IF NOT EXISTS promos (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(150) NOT NULL,
  type ENUM('percent','nominal') NOT NULL DEFAULT 'percent',
  value DECIMAL(12,0) NOT NULL DEFAULT 0,
  min_transaction DECIMAL(14,0) NOT NULL DEFAULT 0,
  max_discount DECIMAL(14,0) NOT NULL DEFAULT 0,
  quota INT(11) NOT NULL DEFAULT 0,
  used INT(11) NOT NULL DEFAULT 0,
  starts_at DATETIME DEFAULT NULL,
  ends_at DATETIME DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_promos_code (code),
  KEY idx_promos_active (is_active, ends_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO promos (id, code, name, type, value, min_transaction, max_discount, quota, used, starts_at, ends_at, is_active) VALUES
  (1, 'WELCOME10', 'Diskon Member Baru 10%', 'percent', 10, 100000, 25000, 500, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
  (2, 'GILDED15',  'Promo Gilded 15%',       'percent', 15, 300000, 50000, 200, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1),
  (3, 'CELANA20',  'Celana Pilihan 20%',     'percent', 20, 250000, 60000, 150, 0, '2026-01-01 00:00:00', '2026-12-31 23:59:59', 1);

CREATE TABLE IF NOT EXISTS returns (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  return_no VARCHAR(30) NOT NULL,
  order_id INT(10) UNSIGNED NOT NULL,
  order_item_id INT(10) UNSIGNED DEFAULT NULL,
  product_id INT(10) UNSIGNED DEFAULT NULL,
  type ENUM('tukar_ukuran','refund_dana') NOT NULL,
  size_from VARCHAR(8) DEFAULT NULL,
  size_to VARCHAR(8) DEFAULT NULL,
  qty INT(11) NOT NULL DEFAULT 1,
  amount DECIMAL(14,0) NOT NULL DEFAULT 0,
  reason VARCHAR(255) DEFAULT NULL,
  status ENUM('diproses','selesai') NOT NULL DEFAULT 'selesai',
  processed_by VARCHAR(100) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_returns_no (return_no),
  KEY idx_returns_order (order_id),
  KEY idx_returns_type (type, created_at),
  CONSTRAINT fk_returns_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_returns_item FOREIGN KEY (order_item_id) REFERENCES order_items (id) ON DELETE SET NULL,
  CONSTRAINT fk_returns_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cashier_shifts (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT(10) UNSIGNED DEFAULT NULL,
  user_name VARCHAR(100) NOT NULL,
  opening_cash DECIMAL(14,0) NOT NULL DEFAULT 0,
  closing_cash DECIMAL(14,0) DEFAULT NULL,
  total_sales DECIMAL(14,0) NOT NULL DEFAULT 0,
  opened_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  closed_at DATETIME DEFAULT NULL,
  status ENUM('open','closed') NOT NULL DEFAULT 'open',
  PRIMARY KEY (id),
  KEY idx_shifts_user (user_id, opened_at),
  KEY idx_shifts_status (status),
  CONSTRAINT fk_shifts_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW product_variants AS
SELECT product_id, size, stock FROM product_sizes;

INSERT IGNORE INTO users (id, name, username, email, phone, password, role, is_active, points, created_at) VALUES
  (1, 'Administrator', 'admin',   'admin@nanacrunch.test',   '081200000001', '$2y$10$rj6bALRr2XXfeT5W76b3muOG3XwP.Uu6AM.SZUgQ.KtYp.qmJ5fNu', 'admin',   1, 0, NOW()),
  (2, 'Manajer Toko',  'manager', 'manager@nanacrunch.test', '081200000002', '$2y$10$H2Gj.DbVgn3PHttMMlicTOIy9cSd5nXfKT7jLdJWMr8VEbElp2blK', 'manager', 1, 0, NOW()),
  (3, 'Kasir Satu',    'kasir',   'kasir@nanacrunch.test',   '081200000003', '$2y$10$W./EW6aJ1BNqQGfUJBWLkuEsEbzO.yGYTGE/KnNyCbx4RkSi.hRH6', 'kasir',   1, 0, NOW()),
  (10, 'Andi Pratama',  'andi',    'andi@nanacrunch.test',    '081310000010', '$2y$10$f/43z5fiwBIGUPuIChih9uhUUlKmo6XiYHElJsPr7zXAEyl94vb2G', 'customer',1, 340, NOW()),
  (11, 'Budi Santoso',  'budi',    'budi@nanacrunch.test',    '081310000011', '$2y$10$f/43z5fiwBIGUPuIChih9uhUUlKmo6XiYHElJsPr7zXAEyl94vb2G', 'customer',1, 120, NOW()),
  (12, 'Rizky Ramadhan','rizky',   'rizky@nanacrunch.test',   '081310000012', '$2y$10$f/43z5fiwBIGUPuIChih9uhUUlKmo6XiYHElJsPr7zXAEyl94vb2G', 'customer',0, 40,  NOW());

CREATE TABLE IF NOT EXISTS wa_receipts (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT(10) UNSIGNED NOT NULL,
  invoice_no VARCHAR(30) NOT NULL,
  phone VARCHAR(20) NOT NULL DEFAULT '',
  status ENUM('pending','sending','sent','failed') NOT NULL DEFAULT 'pending',
  attempts INT(11) NOT NULL DEFAULT 0,
  wa_message_id VARCHAR(120) DEFAULT NULL,
  delivery_status VARCHAR(20) DEFAULT NULL,
  last_error VARCHAR(255) DEFAULT NULL,
  claimed_at DATETIME DEFAULT NULL,
  sent_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_wa_receipts_order (order_id),
  UNIQUE KEY uq_wa_receipts_invoice (invoice_no),
  KEY idx_wa_receipts_msg (wa_message_id),
  CONSTRAINT fk_wa_receipts_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wa_receipt_logs (
  id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT(10) UNSIGNED NOT NULL,
  invoice_no VARCHAR(30) NOT NULL,
  phone VARCHAR(20) NOT NULL DEFAULT '',
  status ENUM('sent','failed') NOT NULL,
  http_status INT(11) NOT NULL DEFAULT 0,
  error_code VARCHAR(30) DEFAULT NULL,
  error_message VARCHAR(500) DEFAULT NULL,
  wa_message_id VARCHAR(120) DEFAULT NULL,
  media_id VARCHAR(80) DEFAULT NULL,
  delivery_status VARCHAR(20) DEFAULT NULL,
  delivery_error VARCHAR(255) DEFAULT NULL,
  response_body TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_wa_logs_order (order_id),
  KEY idx_wa_logs_msg (wa_message_id),
  CONSTRAINT fk_wa_logs_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
