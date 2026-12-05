CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','vendor','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE categories (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name_ar VARCHAR(100) NOT NULL,slug VARCHAR(120) NOT NULL UNIQUE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE cities (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name_ar VARCHAR(100) NOT NULL,slug VARCHAR(120) NOT NULL UNIQUE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE vendors (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL UNIQUE,store_name VARCHAR(150) NOT NULL,phone VARCHAR(30) NOT NULL,whatsapp VARCHAR(30) NULL,city_id BIGINT UNSIGNED NULL,description TEXT NULL,status ENUM('pending','active','blocked') NOT NULL DEFAULT 'active',created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_vendor_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,CONSTRAINT fk_vendor_city FOREIGN KEY(city_id) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,vendor_id BIGINT UNSIGNED NOT NULL,category_id BIGINT UNSIGNED NULL,city_id BIGINT UNSIGNED NULL,title VARCHAR(180) NOT NULL,description TEXT NULL,price DECIMAL(10,3) NOT NULL,is_active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX idx_products_listing(is_active,created_at),INDEX idx_products_category(category_id),INDEX idx_products_city(city_id),
 CONSTRAINT fk_product_vendor FOREIGN KEY(vendor_id) REFERENCES vendors(id) ON DELETE CASCADE,CONSTRAINT fk_product_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,CONSTRAINT fk_product_city FOREIGN KEY(city_id) REFERENCES cities(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE product_images(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,product_id BIGINT UNSIGNED NOT NULL,image_path VARCHAR(255) NOT NULL,sort_order INT NOT NULL DEFAULT 0,CONSTRAINT fk_image_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,order_code VARCHAR(24) NOT NULL UNIQUE,customer_id BIGINT UNSIGNED NOT NULL,customer_name VARCHAR(100) NOT NULL,phone VARCHAR(30) NOT NULL,city_id BIGINT UNSIGNED NOT NULL,address VARCHAR(1000) NOT NULL,note VARCHAR(500) NULL,total DECIMAL(12,3) NOT NULL,payment_method ENUM('cod') NOT NULL DEFAULT 'cod',status ENUM('pending','confirmed','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX idx_orders_customer(customer_id,created_at),INDEX idx_orders_status(status),CONSTRAINT fk_order_customer FOREIGN KEY(customer_id) REFERENCES users(id),CONSTRAINT fk_order_city FOREIGN KEY(city_id) REFERENCES cities(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE order_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,order_id BIGINT UNSIGNED NOT NULL,product_id BIGINT UNSIGNED NULL,vendor_id BIGINT UNSIGNED NOT NULL,product_title VARCHAR(180) NOT NULL,unit_price DECIMAL(10,3) NOT NULL,quantity SMALLINT UNSIGNED NOT NULL,INDEX idx_order_items_vendor(vendor_id,order_id),CONSTRAINT fk_item_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,CONSTRAINT fk_item_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL,CONSTRAINT fk_item_vendor FOREIGN KEY(vendor_id) REFERENCES vendors(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO categories(name_ar,slug) VALUES('إلكترونيات','electronics'),('ملابس','clothes'),('منزل','home'),('سيارات وقطع غيار','vehicles'),('جمال وعناية','beauty'),('رياضة','sports');
INSERT INTO cities(name_ar,slug) VALUES('تونس','tunis'),('أريانة','ariana'),('بن عروس','ben-arous'),('منوبة','manouba'),('صفاقس','sfax'),('سوسة','sousse'),('نابل','nabeul'),('المنستير','monastir'),('بنزرت','bizerte'),('القيروان','kairouan'),('قابس','gabes'),('مدنين','medenine'),('قفصة','gafsa'),('تطاوين','tataouine'),('الكاف','kef'),('جندوبة','jendouba'),('زغوان','zaghouan'),('سليانة','siliana'),('سيدي بوزيد','sidi-bouzid'),('القصرين','kasserine'),('قبلي','kebili'),('توزر','tozeur'),('المهدية','mahdia');
