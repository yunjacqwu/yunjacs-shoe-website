-- Billing address and company of an order. orders.address/city/province/postal_code stay the place the order is shipped to.
-- Older orders have no billing address saved: Order Details shows their shipping address for both.
ALTER TABLE orders
  ADD COLUMN company varchar(100) NOT NULL DEFAULT '' AFTER postal_code,
  ADD COLUMN billing_address varchar(255) NOT NULL DEFAULT '' AFTER company,
  ADD COLUMN billing_city varchar(100) NOT NULL DEFAULT '' AFTER billing_address,
  ADD COLUMN billing_province varchar(100) NOT NULL DEFAULT '' AFTER billing_city,
  ADD COLUMN billing_postal_code varchar(10) NOT NULL DEFAULT '' AFTER billing_province;
