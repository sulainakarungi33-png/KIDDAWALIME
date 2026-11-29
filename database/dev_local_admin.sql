-- LOCAL TESTING ONLY (WampServer). DO NOT import on the live/cPanel server.
-- Creates a weak test login:  username: admin   password: admin@123
-- Import AFTER kidawalime_bakery_db.sql, with kidawalime_bakery_db selected in phpMyAdmin.
-- Before going live, delete this user (Dashboard > Staff) and create a real admin at /setup.php.
INSERT INTO `users` (`full_name`,`username`,`email`,`password_hash`,`role`,`status`) VALUES
('Local Test Admin','admin','admin@localhost.test','$2y$10$PzLKwcIVqkkd9ta66zQuBursFpqd7Hix/MAjaW.LGG4r7SOdtl2a2','administrator','active');
