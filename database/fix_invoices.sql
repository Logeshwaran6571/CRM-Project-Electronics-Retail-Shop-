-- ADDING INVOICE RECORDS FOR SEEDED SALES
INSERT INTO invoices (sale_id, invoice_date, shop_details, customer_details, cgst, sgst, igst, total_tax, grand_total, qr_code) VALUES 
(1, '2026-04-15', 
'{"shop_name": "Annamalai Electronics & Mobiles", "address": "45, Anna Salai, Chennai", "phone": "9840012345", "gst_in": "33AAAAA1234A1Z5", "state": "Tamil Nadu"}',
'{"customer_name": "Meenakshi Sundaram", "address": "Madurai West", "phone": "9962033445", "state": "Tamil Nadu"}',
5850.00, 5850.00, 0.00, 11700.00, 129999.00, 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=INV-2026-001'),
(2, '2026-04-15', 
'{"shop_name": "Annamalai Electronics & Mobiles", "address": "45, Anna Salai, Chennai", "phone": "9840012345", "gst_in": "33AAAAA1234A1Z5", "state": "Tamil Nadu"}',
'{"customer_name": "Anbarasan Ganesan", "address": "T. Nagar, Chennai", "phone": "9841055667", "state": "Tamil Nadu"}',
7195.50, 7195.50, 0.00, 14391.00, 159900.00, 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=INV-2026-002');
