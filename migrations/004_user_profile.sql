-- Profile photo and the billing identity of the Settings page (empty billing values fall back to the account's own).
ALTER TABLE users
  ADD COLUMN avatar varchar(100) NOT NULL DEFAULT '' AFTER postal_code,
  ADD COLUMN company varchar(100) NOT NULL DEFAULT '' AFTER avatar,
  ADD COLUMN billing_name varchar(100) NOT NULL DEFAULT '' AFTER company,
  ADD COLUMN billing_email varchar(191) NOT NULL DEFAULT '' AFTER billing_name,
  ADD COLUMN billing_phone varchar(30) NOT NULL DEFAULT '' AFTER billing_email;
