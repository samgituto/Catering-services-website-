CREATE DATABASE IF NOT EXISTS outside_catering
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE outside_catering;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS inventory_transactions;
DROP TABLE IF EXISTS inventory_items;
DROP TABLE IF EXISTS staff_assignments;
DROP TABLE IF EXISTS staff;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS quote_requests;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS gallery;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS menu_categories;
DROP TABLE IF EXISTS packages;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS admins;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    address TEXT NULL,
    status ENUM('Active','Inactive','Invited') DEFAULT 'Active',
    password_setup_token VARCHAR(128) NULL UNIQUE,
    token_expires_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    includes_text VARCHAR(255) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE menu_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    price_per_person DECIMAL(10,2) NULL,
    is_vegetarian TINYINT(1) DEFAULT 0,
    is_halal TINYINT(1) DEFAULT 1,
    is_gluten_free TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    CONSTRAINT fk_menu_category FOREIGN KEY (category_id) REFERENCES menu_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE packages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    recommended_for VARCHAR(150) NOT NULL,
    starting_price DECIMAL(12,2) NOT NULL,
    includes_text TEXT NOT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE quote_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NULL,
    reference_no VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    preferred_contact VARCHAR(30) NOT NULL,
    event_type VARCHAR(120) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    event_location VARCHAR(200) NOT NULL,
    guest_count INT UNSIGNED NOT NULL,
    package_name VARCHAR(120) NULL,
    budget DECIMAL(12,2) NULL,
    serving_style VARCHAR(80) NULL,
    dietary_requirements VARCHAR(255) NULL,
    extras VARCHAR(500) NULL,
    notes TEXT NULL,
    status ENUM('Pending','Contacted','Quoted','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
    admin_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_quote_status (status),
    INDEX idx_event_date (event_date),
    INDEX idx_quote_customer (customer_id),
    CONSTRAINT fk_quote_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quote_request_id INT UNSIGNED NULL UNIQUE,
    customer_id INT UNSIGNED NOT NULL,
    booking_reference VARCHAR(30) NOT NULL UNIQUE,
    event_type VARCHAR(120) NOT NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    event_location VARCHAR(200) NOT NULL,
    guest_count INT UNSIGNED NOT NULL,
    package_name VARCHAR(120) NULL,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,
    payment_due_date DATE NULL,
    status ENUM('Pending','Confirmed','Preparing','Completed','Cancelled') DEFAULT 'Confirmed',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_booking_date (event_date),
    INDEX idx_booking_customer (customer_id),
    CONSTRAINT fk_booking_quote FOREIGN KEY (quote_request_id) REFERENCES quote_requests(id) ON DELETE SET NULL,
    CONSTRAINT fk_booking_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    customer_id INT UNSIGNED NOT NULL,
    reference_no VARCHAR(40) NOT NULL UNIQUE,
    payment_method ENUM('M-Pesa','M-Pesa Manual','Cash','Bank Transfer','Card') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    phone VARCHAR(30) NULL,
    status ENUM('Pending','Completed','Failed','Cancelled') DEFAULT 'Pending',
    merchant_request_id VARCHAR(100) NULL,
    checkout_request_id VARCHAR(100) NULL UNIQUE,
    mpesa_receipt VARCHAR(50) NULL,
    transaction_date VARCHAR(20) NULL,
    result_code INT NULL,
    response_description VARCHAR(500) NULL,
    raw_callback LONGTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_payment_status (status),
    CONSTRAINT fk_payment_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_payment_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(80) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NULL,
    daily_rate DECIMAL(10,2) NOT NULL DEFAULT 0,
    employment_status ENUM('Active','Inactive') DEFAULT 'Active',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE staff_assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT UNSIGNED NOT NULL,
    staff_id INT UNSIGNED NOT NULL,
    assignment_role VARCHAR(100) NOT NULL,
    reporting_time DATETIME NOT NULL,
    notes VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_booking_staff (booking_id,staff_id),
    CONSTRAINT fk_assignment_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    CONSTRAINT fk_assignment_staff FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inventory_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(150) NOT NULL,
    sku VARCHAR(80) NOT NULL UNIQUE,
    category ENUM('Ingredient','Drink','Disposable','Equipment','Decoration','Other') NOT NULL,
    unit VARCHAR(40) NOT NULL,
    current_quantity DECIMAL(12,2) NOT NULL DEFAULT 0,
    reorder_level DECIMAL(12,2) NOT NULL DEFAULT 0,
    unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE inventory_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inventory_item_id INT UNSIGNED NOT NULL,
    booking_id INT UNSIGNED NULL,
    transaction_type ENUM('Stock In','Stock Out','Adjustment') NOT NULL,
    quantity_change DECIMAL(12,2) NOT NULL,
    balance_after DECIMAL(12,2) NOT NULL,
    reference_note VARCHAR(255) NULL,
    created_by_admin_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_inventory_item FOREIGN KEY (inventory_item_id) REFERENCES inventory_items(id) ON DELETE CASCADE,
    CONSTRAINT fk_inventory_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    CONSTRAINT fk_inventory_admin FOREIGN KEY (created_by_admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('New','Read') DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE gallery (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    caption VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    is_active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    event_type VARCHAR(120) NOT NULL,
    review TEXT NOT NULL,
    rating TINYINT UNSIGNED DEFAULT 5,
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE blog_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    excerpt VARCHAR(350) NOT NULL,
    content MEDIUMTEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    status ENUM('draft','published') DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NULL,
    customer_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    entity VARCHAR(80) NOT NULL,
    entity_id INT UNSIGNED NULL,
    details TEXT NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_admin FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL,
    CONSTRAINT fk_audit_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO services (name, description, includes_text, image_url) VALUES
('Wedding Catering', 'Elegant menus, buffet presentation and coordinated service for your wedding celebration.', 'Menu planning, buffet setup, service staff and cleanup', 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1000&q=80'),
('Corporate Catering', 'Professional meal service for meetings, conferences, launches and staff events.', 'Tea breaks, lunch, delivery, service and branded setup', 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1000&q=80'),
('Birthday Catering', 'Fun, flexible food packages for children, adults and milestone celebrations.', 'Buffet, snacks, drinks, cake table support and service', 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1000&q=80'),
('Graduation Catering', 'Affordable menus for family gatherings and large graduation celebrations.', 'Buffet, service staff, equipment and cleanup', 'https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=1000&q=80'),
('Private Party Catering', 'Customized catering for home parties, anniversaries and intimate gatherings.', 'Custom menu, delivery or full service and equipment', 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=1000&q=80'),
('Funeral Catering', 'Respectful, reliable meal service for families and community gatherings.', 'Large-volume meals, tea service, delivery and staff', 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1000&q=80');

INSERT INTO menu_categories (name, slug) VALUES
('Breakfast', 'breakfast'),
('Main Meals', 'main-meals'),
('Barbecue', 'barbecue'),
('Snacks', 'snacks'),
('Desserts', 'desserts'),
('Drinks', 'drinks');

INSERT INTO menu_items (category_id, name, description, image_url, price_per_person, is_vegetarian, is_halal, is_gluten_free) VALUES
(1, 'Kenyan Breakfast Buffet', 'Mandazi, sausages, eggs, arrowroots, fruit and tea or coffee.', 'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?auto=format&fit=crop&w=900&q=80', 650, 0, 1, 0),
(2, 'Pilau Celebration Menu', 'Fragrant beef pilau served with kachumbari, vegetables and fruit.', 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=80', 850, 0, 1, 1),
(2, 'Traditional Kenyan Buffet', 'Mukimo, chapati, beef stew, kienyeji vegetables and salad.', 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=900&q=80', 1050, 0, 1, 0),
(2, 'Vegetarian Garden Plate', 'Seasonal vegetables, rice, lentil curry, salad and fruit.', 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80', 750, 1, 1, 1),
(3, 'Nyama Choma Experience', 'Grilled goat or beef with ugali, kachumbari and greens.', 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?auto=format&fit=crop&w=900&q=80', 1350, 0, 1, 1),
(4, 'Tea Break Selection', 'Samosas, mandazi, mini sandwiches, fruit and tea or coffee.', 'https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?auto=format&fit=crop&w=900&q=80', 450, 0, 1, 0),
(5, 'Dessert Table', 'Assorted cakes, fruit skewers, pastries and mousse cups.', 'https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=900&q=80', 500, 1, 1, 0),
(6, 'Fresh Drinks Station', 'Water, juice, soda and infused water station.', 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=900&q=80', 350, 1, 1, 1);

INSERT INTO packages (name, description, recommended_for, starting_price, includes_text, is_featured) VALUES
('Essential Package', 'A practical package for family and community events.', '50–100 guests', 65000, 'Two main dishes\nTwo accompaniments\nOne vegetable\nFruit\nDisposable service ware\nDelivery and setup', 0),
('Signature Package', 'Our most popular full-service buffet option.', '100–250 guests', 145000, 'Three main dishes\nThree accompaniments\nTwo vegetables\nSalad and dessert\nSoft drinks and water\nService staff\nBuffet equipment\nSetup and cleanup', 1),
('Celebration Package', 'A premium package for weddings and major celebrations.', '150–500 guests', 280000, 'Customized premium menu\nCanapés or starter\nMultiple mains and sides\nDessert station\nDrinks station\nProfessional service team\nPremium buffet styling\nSetup and cleanup', 0);

INSERT INTO testimonials (customer_name, event_type, review, rating) VALUES
('Grace W.', 'Wedding', 'The food was excellent, the team arrived early and the buffet looked beautiful. Our guests were very happy.', 5),
('David K.', 'Corporate Conference', 'Professional service from the quotation stage to the final tea break. Everything was delivered on schedule.', 5),
('Mercy N.', 'Graduation Party', 'They worked within our budget and still gave us a generous menu. I would book them again.', 5);

INSERT INTO gallery (caption, category, image_url) VALUES
('Outdoor wedding buffet', 'Wedding', 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1000&q=80'),
('Corporate lunch setup', 'Corporate', 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1000&q=80'),
('Fresh dessert selection', 'Food', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1000&q=80'),
('Elegant table styling', 'Wedding', 'https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1000&q=80'),
('Chef preparing a plated meal', 'Team', 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1000&q=80'),
('Colourful buffet dishes', 'Food', 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1000&q=80');

INSERT INTO blog_posts (title, slug, excerpt, content, image_url, status, published_at) VALUES
(
'How to Choose the Right Catering Package',
'how-to-choose-the-right-catering-package',
'Use your guest count, event style and budget to select a package that meets your needs without unnecessary costs.',
'<h2>Start with your guest count</h2><p>Your guest count affects food quantities, staffing, equipment and transport. Begin with a realistic estimate, then confirm the final number closer to the event.</p><h2>Match the menu to the occasion</h2><p>A formal wedding may need multiple courses and styled service, while a family celebration may work well with a simple buffet.</p><h2>Check what is included</h2><p>Compare staffing, serving equipment, setup, transport and cleanup. A lower food price may cost more once these extras are added.</p>',
'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
'published',
NOW()
),
(
'How Much Food Do You Need for 100 Guests?',
'how-much-food-for-100-guests',
'Planning food quantities becomes easier when you consider menu variety, guest profile and serving style.',
'<h2>Plan portions, not just dishes</h2><p>For a buffet, provide enough food for each guest to select a complete plate while allowing a small safety margin.</p><h2>Balance your menu</h2><p>Combine proteins, carbohydrates, vegetables, salad and drinks. More menu variety usually means smaller portions of each individual dish.</p><h2>Ask your caterer for a quantity plan</h2><p>An experienced caterer will calculate ingredients from your final guest count and advise you on expected consumption.</p>',
'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80',
'published',
DATE_SUB(NOW(), INTERVAL 14 DAY)
);


INSERT INTO staff (full_name,role,phone,email,daily_rate,employment_status,notes) VALUES
('Mary Wanjiku','Catering Manager','254711111111','mary@example.com',3500,'Active','Coordinates large events'),
('Peter Kamau','Chef','254722222222','peter@example.com',4000,'Active','Lead hot-kitchen chef'),
('Jane Akinyi','Waiter/Waitress','254733333333','jane@example.com',1800,'Active','Buffet and guest service'),
('John Mutua','Driver','254744444444','john@example.com',2500,'Active','Delivery and equipment transport');

INSERT INTO inventory_items (item_name,sku,category,unit,current_quantity,reorder_level,unit_cost,status,notes) VALUES
('Basmati Rice','ING-RICE-001','Ingredient','kg',120,30,180,'Active','Store in a dry area'),
('Cooking Oil','ING-OIL-001','Ingredient','litres',45,15,260,'Active','Check expiry dates'),
('Bottled Water 500ml','DRK-WATER-001','Drink','bottles',300,100,35,'Active','Event drinks'),
('Disposable Plates','DSP-PLATE-001','Disposable','pieces',500,150,12,'Active','Heavy duty plates'),
('Chafing Dishes','EQP-CHAF-001','Equipment','pieces',24,6,8500,'Active','Record damages after events');
