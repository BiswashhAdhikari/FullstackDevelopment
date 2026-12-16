-- Week 4 Tutorial: the Products table, with sample data.
-- phpMyAdmin: click your database, open Import, choose this file, click Import.
-- This replaces any Products table you already have.

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS Products;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE Products (
    ProductID INT AUTO_INCREMENT PRIMARY KEY,
    ProductName VARCHAR(100) NOT NULL,
    Price DECIMAL(10, 2) NOT NULL,
    ProductImage VARCHAR(255) NULL
);

INSERT INTO Products (ProductName, Price) VALUES
('Wireless Mouse', 850.00),
('USB-C Cable', 350.00),
('Notebook', 120.00),
('Water Bottle', 450.00),
('Desk Lamp', 1200.00),
('Mechanical Keyboard', 4500.00),
('Laptop Stand', 1800.00),
('Ballpoint Pens (Pack of 10)', 150.00),
('Sticky Notes', 90.00),
('A4 Printer Paper', 650.00),
('Backpack', 2500.00),
('Coffee Mug', 300.00),
('Wireless Earbuds', 3200.00),
('Highlighter Set', 220.00),
('Phone Stand', 400.00);
