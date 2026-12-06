-- Checkout fields for the orders table (billing details, notes, payment method, order code, status).
-- Run once on an existing database. New installs get these columns from toko_online.sql.
ALTER TABLE `orders`
  ADD COLUMN `order_code` varchar(20) NOT NULL DEFAULT '' AFTER `id`,
  ADD COLUMN `city` varchar(100) NOT NULL DEFAULT '' AFTER `address`,
  ADD COLUMN `province` varchar(100) NOT NULL DEFAULT '' AFTER `city`,
  ADD COLUMN `postal_code` varchar(10) NOT NULL DEFAULT '' AFTER `province`,
  ADD COLUMN `notes` text NULL AFTER `email`,
  ADD COLUMN `payment_method` varchar(20) NOT NULL DEFAULT 'cod' AFTER `notes`,
  ADD COLUMN `status` varchar(20) NOT NULL DEFAULT 'process' AFTER `payment_method`,
  ADD KEY `order_code` (`order_code`);

-- Give orders that already exist a code of their own
UPDATE `orders` SET `order_code` = CONCAT('OLD', LPAD(`id`, 6, '0')) WHERE `order_code` = '';
