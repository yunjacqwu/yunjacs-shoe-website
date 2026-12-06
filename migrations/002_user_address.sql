-- Saved billing address on the account (Settings page); checkout prefills from it.
ALTER TABLE users
  ADD COLUMN address varchar(255) NOT NULL DEFAULT '' AFTER email,
  ADD COLUMN city varchar(100) NOT NULL DEFAULT '' AFTER address,
  ADD COLUMN province varchar(100) NOT NULL DEFAULT '' AFTER city,
  ADD COLUMN postal_code varchar(10) NOT NULL DEFAULT '' AFTER province;
