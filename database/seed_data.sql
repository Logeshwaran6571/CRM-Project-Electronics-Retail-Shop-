-- SEEDING TAMIL NADU DATA FOR ELECTRONICS CRM

-- 0. Clear Existing Data (Careful with FKs)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE credits;
TRUNCATE TABLE followups;
TRUNCATE TABLE sales;
TRUNCATE TABLE leads;
TRUNCATE TABLE products;
TRUNCATE TABLE users;
-- Re-insert admin
INSERT INTO users (id, name, email, password, role) VALUES (1, 'Admin', 'admin@shop.com', '$2y$10$8v8mFzK6fV5b8Z8z5z5z5e5u5v5u5v5u5v5u5v5u5v5u5v5u5v5u5', 'admin');
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Setup Shop Profile for Tamil Nadu
UPDATE shop_settings SET 
    shop_name = 'Annamalai Electronics & Mobiles',
    address = '45, Anna Salai, Mount Road, Chennai, Tamil Nadu 600002',
    phone = '9840012345',
    gst_in = '33AAAAA1234A1Z5',
    state = 'Tamil Nadu'
WHERE id = 1;

-- 2. Add New Staff (Tamil Names) - IDs 2 and 3
INSERT INTO users (id, name, email, password, role, status) VALUES 
(2, 'Karthick Raja', 'karthick@shop.com', '$2y$10$8v8mFzK6fV5b8Z8z5z5z5e5u5v5u5v5u5v5u5v5u5v5u5v5u5v5u5', 'staff', 1),
(3, 'Priyanka Selvam', 'priyanka@shop.com', '$2y$10$8v8mFzK6fV5b8Z8z5z5z5e5u5v5u5v5u5v5u5v5u5v5u5v5u5v5u5', 'staff', 1);

-- 3. Add Products (Electronics)
INSERT INTO products (id, name, hsn_code, price, stock) VALUES 
(1, 'iPhone 15 Pro Max 256GB', '8517', 159900.00, 10),
(2, 'Samsung Galaxy S24 Ultra', '8517', 129999.00, 15),
(3, 'Vivo V30 Pro (Andaman Blue)', '8517', 41999.00, 25),
(4, 'OnePlus 12R 5G (Iron Gray)', '8517', 39999.00, 30),
(5, 'Redmi Note 13 Pro+ 5G', '8517', 31999.00, 50),
(6, 'Sony WH-1000XM5 Headphones', '8518', 29990.00, 12);

-- 4. Add Leads (Tamil Nadu Customers)
INSERT INTO leads (id, customer_name, phone, address, state, status, assigned_to) VALUES 
(1, 'Anbarasan Ganesan', '9841055667', 'T. Nagar, Chennai', 'Tamil Nadu', 'interested', 2),
(2, 'Meenakshi Sundaram', '9962033445', 'Madurai West', 'Tamil Nadu', 'converted', 3),
(3, 'Thiruvenkadam S', '9176088990', 'Coimbatore Central', 'Tamil Nadu', 'new', 2),
(4, 'Rajeshwari Krishnan', '9884011223', 'Salem Main Road', 'Tamil Nadu', 'interested', 2);

-- 5. Add Sales (Conversations)
INSERT INTO sales (id, lead_id, invoice_no, total_amount, payment_type, status) VALUES 
(1, 2, 'INV-2026-001', 129999.00, 'cash', 'completed'),
(2, 1, 'INV-2026-002', 159900.00, 'credit', 'partial');

-- 6. Add Credits (Udhaar tracking for converted leads)
INSERT INTO credits (sale_id, lead_id, total_amount, paid_amount, balance_amount, due_date, status) VALUES 
(1, 2, 129999.00, 129999.00, 0.00, '2026-04-15', 'cleared'),
(2, 1, 159900.00, 50000.00, 109900.00, '2026-05-30', 'pending');

-- 7. Add Follow-ups
INSERT INTO followups (lead_id, follow_up_date, notes, status) VALUES 
(3, '2026-04-20', 'Call again to discuss Redmi Note 13 options', 'pending'),
(4, '2026-04-21', 'Send quotation for bulk Vivo purchase', 'pending');
