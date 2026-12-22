SET NAMES utf8mb4;

CREATE TABLE users (
    id INT  AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    fullName VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address JSON,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parentId INT DEFAULT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoryId INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    FOREIGN KEY (categoryId) REFERENCES categories(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE colors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    colorCode VARCHAR(20) NOT NULL
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    productId INT NOT NULL,
    sizeId INT NOT NULL,
    colorId INT NOT NULL,
    sku VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(15, 2) NOT NULL,
    salePrice DECIMAL(15, 2) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (productId) REFERENCES products(id),
    FOREIGN KEY (sizeId) REFERENCES sizes(id),
    FOREIGN KEY (colorId) REFERENCES colors(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE product_variant_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    variantId INT NOT NULL,
    url VARCHAR(255) NOT NULL,
    isPrimary BOOLEAN DEFAULT FALSE,
    sortOrder INT DEFAULT 0,
    FOREIGN KEY (variantId) REFERENCES product_variants(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active'
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE import_receipts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplierId INT NOT NULL,
    code VARCHAR(100) NOT NULL UNIQUE,
    totalAmount DECIMAL(15, 2) NOT NULL DEFAULT 0,
    note TEXT,
    status ENUM('pending', 'processing', 'completed') DEFAULT 'pending',
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplierId) REFERENCES suppliers(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE import_receipt_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    importReceiptId INT NOT NULL,
    variantId INT NOT NULL,
    quantity INT NOT NULL,
    unitPrice DECIMAL(15, 2) NOT NULL DEFAULT 0,
    subtotal DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (importReceiptId) REFERENCES import_receipts(id),
    FOREIGN KEY (variantId) REFERENCES product_variants(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE inventories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    variantId INT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    updatedAt DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (variantId) REFERENCES product_variants(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    description VARCHAR(255) NOT NULL,
    discountValue DECIMAL(15, 2) NOT NULL,
    minOrderAmount DECIMAL(15, 2) NOT NULL,
    startDate DATETIME NOT NULL,
    endDate DATETIME NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active'
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customerId INT NOT NULL,
    voucherId INT NULL,
    totalAmount DECIMAL(15, 2) NOT NULL,
    discountAmount DECIMAL(15, 2) DEFAULT 0,
    finalAmount DECIMAL(15, 2) NOT NULL,
    customerName VARCHAR(100) NOT NULL,
    customerPhone VARCHAR(20) NOT NULL,
    customerAddress VARCHAR(255) NOT NULL,
    note VARCHAR(255),
    status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customerId) REFERENCES users(id),
    FOREIGN KEY (voucherId) REFERENCES vouchers(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL,
    variantId INT NOT NULL,
    productName VARCHAR(255) NOT NULL,
    sku VARCHAR(50) NOT NULL,
    color VARCHAR(50) NOT NULL,
    size VARCHAR(10) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(15, 2) NOT NULL,
    subtotal DECIMAL(15, 2) NOT NULL,
    FOREIGN KEY (orderId) REFERENCES orders(id),
    FOREIGN KEY (variantId) REFERENCES product_variants(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orderId INT NOT NULL,
    paymentMethod ENUM('cod', 'bank_transfer', 'e_wallet') NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    paymentStatus ENUM('pending', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (orderId) REFERENCES orders(id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;