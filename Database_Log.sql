

-- ========================
-- 1. Users
-- ========================
CREATE TABLE users (
    user_id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(20) CHECK (role IN ('admin','shipper','vendor','driver')) NOT NULL,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 2. User Sessions
-- ========================
CREATE TABLE user_sessions (
    session_id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(user_id) ON DELETE CASCADE,
    token VARCHAR(255) UNIQUE NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expired_at TIMESTAMP
);

-- ========================
-- 3. Password Resets
-- ========================
CREATE TABLE password_resets (
    reset_id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(user_id) ON DELETE CASCADE,
    reset_token VARCHAR(255) UNIQUE NOT NULL,
    expired_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 4. Vendors
-- ========================
CREATE TABLE vendors (
    vendor_id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(user_id) ON DELETE CASCADE,
    company_name VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 5. Vendor Drivers
-- ========================
CREATE TABLE vendor_drivers (
    id SERIAL PRIMARY KEY,
    vendor_id INT REFERENCES vendors(vendor_id) ON DELETE CASCADE,
    driver_id INT REFERENCES users(user_id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 6. Orders
-- ========================
CREATE TABLE orders (
    order_id SERIAL PRIMARY KEY,
    shipper_id INT REFERENCES users(user_id),
    vendor_id INT REFERENCES vendors(vendor_id),
    driver_id INT REFERENCES users(user_id),
    origin TEXT NOT NULL,
    destination TEXT NOT NULL,
    weight DECIMAL(10,2),
    price DECIMAL(12,2),
    status VARCHAR(20) CHECK (status IN ('pending','assigned','pickup','on_delivery','delivered','cancelled')) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 7. Order Status History
-- ========================
CREATE TABLE order_status_history (
    history_id SERIAL PRIMARY KEY,
    order_id INT REFERENCES orders(order_id) ON DELETE CASCADE,
    status VARCHAR(20) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 8. Payments
-- ========================
CREATE TABLE payments (
    payment_id SERIAL PRIMARY KEY,
    order_id INT REFERENCES orders(order_id) ON DELETE CASCADE,
    method VARCHAR(50) CHECK (method IN ('transfer','ewallet','cod')),
    amount DECIMAL(12,2) NOT NULL,
    status VARCHAR(20) CHECK (status IN ('pending','success','failed')) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 9. Sales
-- ========================
CREATE TABLE sales (
    sale_id SERIAL PRIMARY KEY,
    order_id INT REFERENCES orders(order_id) ON DELETE CASCADE,
    vendor_id INT REFERENCES vendors(vendor_id),
    total_amount DECIMAL(12,2) NOT NULL,
    payment_status VARCHAR(20) CHECK (payment_status IN ('pending','paid','failed')) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 10. Tracking
-- ========================
CREATE TABLE tracking (
    tracking_id SERIAL PRIMARY KEY,
    order_id INT REFERENCES orders(order_id) ON DELETE CASCADE,
    driver_id INT REFERENCES users(user_id),
    status VARCHAR(50) CHECK (status IN ('pickup','on_delivery','delivered')),
    latitude DECIMAL(10,6),
    longitude DECIMAL(10,6),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 11. Notifications
-- ========================
CREATE TABLE notifications (
    notification_id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(user_id) ON DELETE CASCADE,
    message TEXT NOT NULL,
    type VARCHAR(20) CHECK (type IN ('order','payment','tracking','system')),
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================
-- 12. Reports
-- ========================
CREATE TABLE reports (
    report_id SERIAL PRIMARY KEY,
    type VARCHAR(50) CHECK (type IN ('user','vendor','order','payment','tracking')),
    data JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    admin_id INT REFERENCES users(user_id)
);

-- ========================
-- 13. Audit Logs
-- ========================
CREATE TABLE audit_logs (
    log_id SERIAL PRIMARY KEY,
    user_id INT REFERENCES users(user_id),
    action VARCHAR(50) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
