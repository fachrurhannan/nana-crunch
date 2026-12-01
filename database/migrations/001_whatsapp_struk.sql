-- Fitur struk otomatis WhatsApp. Aman dijalankan berulang; data lama tidak diubah.
USE nana_banana;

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
