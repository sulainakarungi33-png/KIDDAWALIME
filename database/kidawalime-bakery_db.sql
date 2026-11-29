-- Kidawalime Bakery database
-- Import in phpMyAdmin (Import tab) or run: mysql -u root < kidawalime_bakery_db.sql

CREATE DATABASE IF NOT EXISTS `kidawalime_bakery_db`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `kidawalime_bakery_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `login_attempts`, `orders`, `articles`, `enquiries`, `products`, `categories`, `slider_images`,
  `website_content`, `site_settings`, `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. users -------------------------------------------------------------
CREATE TABLE `users` (
  `user_id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `full_name`     VARCHAR(120) NOT NULL,
  `username`      VARCHAR(50)  NOT NULL,
  `email`         VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role`          ENUM('administrator','staff') NOT NULL DEFAULT 'staff',
  `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`,`status`)
) ENGINE=InnoDB;

-- 2. categories --------------------------------------------------------
CREATE TABLE `categories` (
  `category_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(100) NOT NULL,
  `description`   VARCHAR(255) DEFAULT NULL,
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  UNIQUE KEY `uq_category_name` (`category_name`)
) ENGINE=InnoDB;

-- 3. products ----------------------------------------------------------
-- is_featured is one extra column (not in the brief) so admins can choose
-- which products appear in the homepage "Featured Products" section.
CREATE TABLE `products` (
  `product_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id`  INT UNSIGNED NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `description`  TEXT NOT NULL,
  `price`        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `image`        VARCHAR(255) DEFAULT NULL,
  `availability` ENUM('available','out_of_stock','made_to_order') NOT NULL DEFAULT 'available',
  `is_featured`  TINYINT(1) NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_name` (`product_name`),
  KEY `idx_products_featured` (`is_featured`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`)
    REFERENCES `categories` (`category_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_price` CHECK (`price` >= 0)
) ENGINE=InnoDB;

-- 4. website_content ---------------------------------------------------
CREATE TABLE `website_content` (
  `content_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `section_name` VARCHAR(60)  NOT NULL,
  `title`        VARCHAR(200) NOT NULL,
  `content`      TEXT NOT NULL,
  `image`        VARCHAR(255) DEFAULT NULL,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`content_id`),
  UNIQUE KEY `uq_section_name` (`section_name`)
) ENGINE=InnoDB;

-- 5. slider_images -----------------------------------------------------
CREATE TABLE `slider_images` (
  `slide_id`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`         VARCHAR(150) NOT NULL,
  `description`   VARCHAR(255) DEFAULT NULL,
  `image`         VARCHAR(255) DEFAULT NULL,
  `button_text`   VARCHAR(50)  DEFAULT NULL,
  `button_link`   VARCHAR(255) DEFAULT NULL,
  `display_order` INT NOT NULL DEFAULT 0,
  `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`slide_id`),
  KEY `idx_slider_order` (`status`,`display_order`)
) ENGINE=InnoDB;

-- 6. enquiries ---------------------------------------------------------
CREATE TABLE `enquiries` (
  `enquiry_id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(120) NOT NULL,
  `email`         VARCHAR(150) NOT NULL,
  `phone`         VARCHAR(30)  DEFAULT NULL,
  `subject`       VARCHAR(200) NOT NULL,
  `message`       TEXT NOT NULL,
  `status`        ENUM('new','read','responded') NOT NULL DEFAULT 'new',
  `submitted_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`enquiry_id`),
  KEY `idx_enquiries_status` (`status`),
  KEY `idx_enquiries_submitted` (`submitted_at`)
) ENGINE=InnoDB;

-- 7. site_settings -----------------------------------------------------
CREATE TABLE `site_settings` (
  `setting_id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_name`  VARCHAR(80) NOT NULL,
  `setting_value` TEXT,
  `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `uq_setting_name` (`setting_name`)
) ENGINE=InnoDB;


-- 8. articles (blog / news, used for SEO content) ----------------------
CREATE TABLE `articles` (
  `article_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `author_id`    INT UNSIGNED DEFAULT NULL,
  `title`        VARCHAR(200) NOT NULL,
  `slug`         VARCHAR(220) NOT NULL,
  `excerpt`      VARCHAR(300) DEFAULT NULL,
  `body`         MEDIUMTEXT NOT NULL,
  `image`        VARCHAR(255) DEFAULT NULL,
  `status`       ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `published_at` DATETIME DEFAULT NULL,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`article_id`),
  UNIQUE KEY `uq_article_slug` (`slug`),
  KEY `idx_article_status` (`status`,`published_at`),
  CONSTRAINT `fk_articles_author` FOREIGN KEY (`author_id`)
    REFERENCES `users` (`user_id`) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- 9. orders (business feature: cake / bakery order requests) ------------
CREATE TABLE `orders` (
  `order_id`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id`    INT UNSIGNED NOT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `email`         VARCHAR(150) NOT NULL,
  `phone`         VARCHAR(30)  NOT NULL,
  `quantity`      SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `needed_by`     DATE NOT NULL,
  `notes`         TEXT DEFAULT NULL,
  `status`        ENUM('new','confirmed','completed','cancelled') NOT NULL DEFAULT 'new',
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `idx_orders_product` (`product_id`),
  KEY `idx_orders_status` (`status`),
  KEY `idx_orders_needed_by` (`needed_by`),
  CONSTRAINT `fk_orders_product` FOREIGN KEY (`product_id`)
    REFERENCES `products` (`product_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `chk_order_qty` CHECK (`quantity` BETWEEN 1 AND 1000)
) ENGINE=InnoDB;

-- 10. login_attempts (brute-force protection) ---------------------------
CREATE TABLE `login_attempts` (
  `attempt_id`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address`   VARCHAR(45) NOT NULL,
  `login_name`   VARCHAR(150) DEFAULT NULL,
  `attempted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`attempt_id`),
  KEY `idx_attempt_ip` (`ip_address`,`attempted_at`),
  KEY `idx_attempt_login` (`login_name`,`attempted_at`)
) ENGINE=InnoDB;

-- SEED DATA ------------------------------------------------------------
-- No users are seeded (no default admin username). Create the first administrator
-- by opening /setup.php in the browser right after importing this file.

INSERT INTO `categories` (`category_name`,`description`) VALUES
('Birthday Cakes','Cakes made for birthdays'),
('Wedding Cakes','Cakes for weddings and engagements'),
('Celebration Cakes','Cakes for graduations, anniversaries and other celebrations'),
('Bread','Fresh white, brown and specialty bread'),
('Buns and Rolls','Soft buns and rolls'),
('Doughnuts','Freshly made doughnuts'),
('Cupcakes','Individual cupcakes and boxes'),
('Cookies and Biscuits','Cookies and biscuits'),
('Other Bakery Products','Other baked goods');

-- Prices are PLACEHOLDERS (UGX). Edit them in the staff dashboard.
INSERT INTO `products` (`category_id`,`product_name`,`description`,`price`,`availability`,`is_featured`) VALUES
(1,'Birthday Cake','A freshly baked, beautifully decorated cake for birthday celebrations. Sizes and designs on request.',50000,'made_to_order',1),
(2,'Wedding Cake','A multi-tier cake designed for your big day. Contact us to discuss design, flavour and size.',250000,'made_to_order',1),
(3,'Celebration Cake','A decorated cake for graduations, anniversaries and other special occasions.',70000,'made_to_order',1),
(4,'White Bread','Soft, freshly baked white bread.',5000,'available',1),
(4,'Brown Bread','Wholesome, freshly baked brown bread.',6000,'available',1),
(5,'Buns','Soft, freshly baked buns.',1000,'available',1),
(6,'Doughnuts','Freshly made, soft doughnuts.',1500,'available',1),
(7,'Cupcakes','Individually decorated cupcakes, ideal for parties and gifts.',3000,'available',1),
(8,'Cookies and Biscuits','Crunchy cookies and biscuits, baked fresh.',8000,'available',1);

INSERT INTO `website_content` (`section_name`,`title`,`content`) VALUES
('home_welcome','Welcome to Kidawalime Bakery','Welcome to Kidawalime Bakery, where quality, creativity and passion come together to produce delicious baked products. Since 1976, we have been dedicated to providing customers with quality bakery products made with care and attention.'),
('home_cta','Make Every Celebration Special with Kidawalime Bakery.','Talk to us about your cake or bakery order today.'),
('about_intro','Company Introduction','Kidawalime Bakery is a bakery business specialising in baking and selling cakes, bread and other bakery products. [Administrators: edit this text in the dashboard to add verified details.]'),
('about_history','Our History','Kidawalime Bakery''s logo identifies the bakery as established in 1976. [Administrators: add the verified history of the bakery here.]'),
('about_mission','Our Mission','To bake quality, fresh products with care and creativity, and to make every customer''s occasion special. [Edit to match the bakery''s official mission.]'),
('about_vision','Our Vision','To be a trusted and loved bakery known for quality, creativity and customer satisfaction. [Edit to match the bakery''s official vision.]'),
('about_values','Our Core Values','Quality|Freshness|Creativity|Customer satisfaction|Tradition'),
('about_services','Our Products and Services','We bake and sell birthday, wedding and celebration cakes, bread, buns and rolls, doughnuts, cupcakes, cookies and biscuits, and other bakery products.'),
('about_why','Why Choose Kidawalime Bakery?','Experience and tradition since 1976|Quality bakery products|Freshly baked products|Beautiful cake designs|Customer satisfaction|Variety of bakery products');

INSERT INTO `slider_images` (`title`,`description`,`button_text`,`button_link`,`display_order`,`status`) VALUES
('Cakes for Every Celebration','Beautifully decorated birthday and celebration cakes.','Shop Our Products','products.php',1,'active'),
('Freshly Baked Bread','Soft, warm bread baked fresh for you.','Shop Our Products','products.php',2,'active'),
('A Variety of Bakery Products','From buns and doughnuts to cookies and cupcakes.','Shop Our Products','products.php',3,'active'),
('Baked with Care and Skill','Professional cake preparation and baking.','Contact Us','contact.php',4,'active');

-- Contact details are PLACEHOLDERS until verified by the client.
INSERT INTO `site_settings` (`setting_name`,`setting_value`) VALUES
('business_name','Kidawalime Bakery'),
('established_year','1976'),
('phone','+256 XXX XXX XXX (placeholder)'),
('email','info@example.com (placeholder)'),
('address','Physical address to be confirmed (placeholder)'),
('opening_hours','Opening hours to be confirmed'),
('map_embed_url',''),
('facebook_url','#'),
('instagram_url','#'),
('twitter_url','#'),
('whatsapp_url','#'),
('footer_description','Quality cakes, bread and bakery products, baked fresh with care since 1976.'),
('copyright_text','Kidawalime Bakery. All rights reserved.');

INSERT INTO `articles` (`title`,`slug`,`excerpt`,`body`,`status`,`published_at`) VALUES
('How to Choose the Perfect Birthday Cake','how-to-choose-the-perfect-birthday-cake',
 'Practical tips for choosing a birthday cake: guest numbers, flavour, design, message, ordering time and storage.',
 'A birthday cake is the centre of the celebration. Whether you are planning a small family gathering or a big party, choosing the right birthday cake takes a little thought. This guide walks you through the main decisions so that your cake looks wonderful, tastes delicious and suits your event.

## Start with the number of guests
The first question for any birthday cake is how many people it needs to serve. A small round cake is ideal for a family of six to eight, while a larger sheet cake or a two-tier cake is better for a party of thirty or more. It is always safer to order slightly more than you think you need, because guests often ask for a second slice. When you contact your bakery, tell them the number of guests so they can recommend the right size.

## Pick a flavour people will enjoy
Flavour matters as much as decoration. Vanilla, chocolate, strawberry and marble are popular because they appeal to almost everyone. If the party includes children, a classic vanilla or chocolate sponge with soft buttercream is a dependable choice. For adults, you might prefer something richer, such as a chocolate cake with a smooth filling, or a lighter fruit-flavoured sponge. Think about the person celebrating: choosing their favourite flavour makes the birthday cake feel personal.

## Think about the design and theme
A custom birthday cake can follow almost any theme: a favourite colour, a hobby, a sport, a cartoon style or a milestone age. Bring ideas with you, such as photos or colour preferences, and explain the mood you want. Simple designs with neat piping, fresh colours and a clear message often look the most elegant. Complex designs with many details need more time to prepare, so share your ideas as early as you can.

## Decide on the message
Most people like to add a short message to the cake, such as the name and age of the person celebrating. Keep the message short so that the lettering stays clear and easy to read. Check the spelling of the name before you confirm your order.

## Order in good time
Freshly decorated cakes take time to plan, bake and finish. Placing your order several days before the party gives the bakery enough time to prepare the cake properly and gives you room to make changes. For larger or more detailed cakes, ordering even earlier is wise. Always confirm the date, the pick-up or delivery time, and any special requests when you place the order.

## Consider special requirements
If any guests have food allergies or dietary needs, mention them when you order. Ask the bakery which ingredients are used so you can make a safe choice for everyone attending the celebration.

## Transport and storage
Once you collect your birthday cake, keep it flat and steady during the journey, preferably on a firm surface in a cool place. Avoid leaving it in direct sunlight or in a hot car. At home, keep the cake in a cool spot until it is time to serve it, and cut it with a clean, sharp knife for neat slices.

## Order your birthday cake from Kidawalime Bakery
Kidawalime Bakery bakes birthday cakes, wedding cakes and celebration cakes, along with bread and other bakery products. If you would like to order a birthday cake, send us an enquiry through our contact page or place an order online, and tell us your date, guest numbers, flavour and design ideas. We will help you choose a cake that makes your celebration special.','published',NOW());
