-- Shoe size chosen for each order line (shown as "Product(40)" on Order Details). Older orders keep an empty size.
ALTER TABLE orders
  ADD COLUMN size varchar(5) NOT NULL DEFAULT '' AFTER product_id;
