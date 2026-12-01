-- 003: Menambah 52 rasa baru dari nana.zip. Aman dijalankan berulang:
--   * menu yang sudah ada (SKU atau nama sama) tidak dibuat ganda dan TIDAK ditimpa,
--     jadi harga yang sudah Anda ubah lewat Admin > Produk tetap utuh;
--   * data lama tidak diubah/dihapus.
-- Gambar ada di uploads/products/keripik-pisang-<rasa>.jpg (ikut dalam project).
USE nana_banana;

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

-- Kemasan 100G (stok awal 50) hanya untuk menu baru; stok menu lama tidak disentuh.
INSERT IGNORE INTO product_sizes (product_id, size, stock)
SELECT id, '100G', 50 FROM products WHERE sku IN ('NC-037','NC-038','NC-039','NC-040','NC-041','NC-042','NC-043','NC-044','NC-045','NC-046','NC-047','NC-048','NC-049','NC-050','NC-051','NC-052','NC-053','NC-054','NC-055','NC-056','NC-057','NC-058','NC-059','NC-060','NC-061','NC-062','NC-063','NC-064','NC-065','NC-066','NC-067','NC-068','NC-069','NC-070','NC-071','NC-072','NC-073','NC-074','NC-075','NC-076','NC-077','NC-078','NC-079','NC-080','NC-081','NC-082','NC-083','NC-084','NC-085','NC-086','NC-087','NC-088');

UPDATE products p
SET p.stock = (SELECT COALESCE(SUM(ps.stock), 0) FROM product_sizes ps WHERE ps.product_id = p.id)
WHERE p.sku IN ('NC-037','NC-038','NC-039','NC-040','NC-041','NC-042','NC-043','NC-044','NC-045','NC-046','NC-047','NC-048','NC-049','NC-050','NC-051','NC-052','NC-053','NC-054','NC-055','NC-056','NC-057','NC-058','NC-059','NC-060','NC-061','NC-062','NC-063','NC-064','NC-065','NC-066','NC-067','NC-068','NC-069','NC-070','NC-071','NC-072','NC-073','NC-074','NC-075','NC-076','NC-077','NC-078','NC-079','NC-080','NC-081','NC-082','NC-083','NC-084','NC-085','NC-086','NC-087','NC-088');
