CREATE DATABASE IF NOT EXISTS nexcore_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE nexcore_db;
CREATE TABLE IF NOT EXISTS categories (
  id        INT          UNSIGNED NOT NULL AUTO_INCREMENT,
  name      VARCHAR(60)  NOT NULL,
  slug      VARCHAR(60)  NOT NULL UNIQUE,
  icon      VARCHAR(10)  NOT NULL DEFAULT '🖥️',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (name, slug, icon) VALUES
  ('GPU',  'gpu',  '🎮'),
  ('CPU',  'cpu',  '⚡'),
  ('RAM',  'ram',  '💾'),
  ('Storage', 'storage', '💿'),
  ('Motherboard', 'motherboard', '🔧');

CREATE TABLE IF NOT EXISTS users (
  id            INT          UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, email, password_hash, role) VALUES
  ('admin', 'admin@nexcore.dev',
   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

CREATE TABLE IF NOT EXISTS products (
  id           INT           UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id  INT           UNSIGNED NOT NULL,
  name         VARCHAR(120)  NOT NULL,
  brand        VARCHAR(60)   NOT NULL,
  description  TEXT,
  price        DECIMAL(10,2) UNSIGNED NOT NULL,
  stock        INT           UNSIGNED NOT NULL DEFAULT 0,
  image_url    VARCHAR(255)  NOT NULL DEFAULT 'assets/placeholder.png',
  specs        JSON,
  created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_product_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  INDEX idx_category (category_id),
  INDEX idx_brand    (brand),
  FULLTEXT INDEX ft_search (name, brand, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (category_id, name, brand, description, price, stock, image_url, specs) VALUES
(1, 'RTX 4090 Founders Edition', 'NVIDIA',
 'Flagship Ada Lovelace GPU with 24 GB GDDR6X. Dominates 4K gaming and AI workloads.',
 1599.99, 12, 'assets/rtx4090.png',
 '{"vram":"24 GB GDDR6X","boost_clock":"2.52 GHz","tdp":"450 W","ports":"3× DP 1.4a, 1× HDMI 2.1"}'),

(1, 'RX 7900 XTX', 'AMD',
 'RDNA 3 powerhouse with 24 GB GDDR6. Excellent 4K rasterisation at a lower price.',
 949.99, 8, 'assets/rx7900xtx.png',
 '{"vram":"24 GB GDDR6","boost_clock":"2.5 GHz","tdp":"355 W","ports":"2× DP 2.1, 1× HDMI 2.1"}'),

(1, 'RTX 4070 Super', 'NVIDIA',
 '1440p champion with 12 GB GDDR6X and DLSS 3 Frame Generation.',
 599.99, 25, 'assets/rtx4070s.png',
 '{"vram":"12 GB GDDR6X","boost_clock":"2.475 GHz","tdp":"220 W","ports":"3× DP 1.4a, 1× HDMI 2.1"}'),


(2, 'Core i9-14900K', 'Intel',
 '24-core (8P+16E) flagship for gaming and content creation, up to 6.0 GHz.',
 549.99, 20, 'assets/i9-14900k.png',
 '{"cores":"24 (8P+16E)","threads":"32","base_clock":"3.2 GHz","boost_clock":"6.0 GHz","tdp":"125 W","socket":"LGA1700"}'),

(2, 'Ryzen 9 7950X', 'AMD',
 '16-core Zen 4 beast. The professional creator\'s top pick with AM5 longevity.',
 699.99, 15, 'assets/r9-7950x.png',
 '{"cores":"16","threads":"32","base_clock":"4.5 GHz","boost_clock":"5.7 GHz","tdp":"170 W","socket":"AM5"}'),

(2, 'Core i5-14600K', 'Intel',
 'The sweet-spot gaming CPU. 14 cores, great overclocking headroom, unbeatable value.',
 299.99, 40, 'assets/i5-14600k.png',
 '{"cores":"14 (6P+8E)","threads":"20","base_clock":"3.5 GHz","boost_clock":"5.3 GHz","tdp":"125 W","socket":"LGA1700"}'),

-- RAM
(3, 'Trident Z5 RGB DDR5-6400 32 GB', 'G.Skill',
 'Dual-channel DDR5 kit tuned for Intel XMP 3.0. Blazing bandwidth for heavy workloads.',
 189.99, 30, 'assets/tridentz5.png',
 '{"capacity":"32 GB (2×16 GB)","speed":"DDR5-6400","latency":"CL32","voltage":"1.4 V","rgb":"yes"}'),

(3, 'Fury Beast DDR5-5600 64 GB', 'Kingston',
 'High-capacity DDR5 kit ideal for video editing and virtualization rigs.',
 229.99, 18, 'assets/furybeast.png',
 '{"capacity":"64 GB (2×32 GB)","speed":"DDR5-5600","latency":"CL36","voltage":"1.25 V","rgb":"no"}'),

-- Storage
(4, '990 Pro 2TB NVMe SSD', 'Samsung',
 'PCIe 4.0 NVMe SSD reaching 7 450 MB/s sequential read. The benchmark king.',
 179.99, 35, 'assets/990pro.png',
 '{"capacity":"2 TB","interface":"PCIe 4.0 NVMe M.2","seq_read":"7450 MB/s","seq_write":"6900 MB/s","tbw":"1200 TBW"}'),

-- Motherboard
(5, 'ROG STRIX Z790-E Gaming WiFi', 'ASUS',
 'Premium Z790 ATX board with PCIe 5.0, DDR5 support, and 18+1 power stages.',
 499.99, 10, 'assets/z790e.png',
 '{"socket":"LGA1700","form_factor":"ATX","memory_slots":"4","max_memory":"192 GB","pcie":"PCIe 5.0 x16","wifi":"WiFi 6E"}');


CREATE TABLE IF NOT EXISTS orders (
  id          INT      UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT      UNSIGNED NOT NULL,
  total       DECIMAL(10,2) UNSIGNED NOT NULL,
  status      ENUM('pending','paid','shipped','cancelled') NOT NULL DEFAULT 'pending',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_order_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS order_items (
  id          INT      UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id    INT      UNSIGNED NOT NULL,
  product_id  INT      UNSIGNED NOT NULL,
  quantity    SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  unit_price  DECIMAL(10,2) UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_item_order   FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
