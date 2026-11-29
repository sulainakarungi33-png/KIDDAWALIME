# Platform choice and customisation layer (BIT 2103, Task 3)

## Why custom PHP + MySQL instead of a CMS
Kidawalime Bakery needs a product catalogue with prices and availability, order requests, customer enquiries, a homepage slider and editable page text, all managed by non-technical staff.
- **Fit:** the brief fixes the database name, the seven core tables and the colour scheme. A custom PHP/MySQL build maps to this directly; a CMS would need plugins and its own schema.
- **Simplicity for staff:** a single purpose-built dashboard (products, orders, blog, enquiries, slider, content, staff) with only the controls the bakery needs, instead of a general CMS admin.
- **Performance and security surface:** no theme/plugin ecosystem to keep patched; small codebase, few dependencies (Bootstrap via CDN).
- **cPanel compatible:** runs on standard shared hosting (PHP 8 + MySQL) with no build step.
- **Trade-off:** fewer ready-made features than WordPress/WooCommerce (e.g. no payment gateway, no plugin marketplace). Justified because orders are confirmed by phone/email and the client is a small business.

## Site structure
Home, About Us, Products (+ product detail), Place an Order, Blog (+ article), Contact Us, Staff Login. Staff area: Dashboard, Products, Categories, Website Content, Slider, Orders, Blog Articles, Enquiries, Staff.

## Branding / customisation layer
- `assets/css/style.css`: brand tokens (maroon, green, gold, white), fonts (Playfair Display + Poppins), header, slider, cards, footer.
- `includes/header.php`, `footer.php`, `product_card.php`: template overrides shared by every page.
- `includes/functions.php`: custom PHP helpers (clean URLs, settings/content loaders, image optimisation, CSRF, article renderer).
- `assets/js/main.js`: light JavaScript (password show/hide, delete confirmations, image preview).

## Business-driven feature
**Order requests**: customers choose a product, quantity and date on `/order`. Orders are stored in `orders` and managed in the dashboard (status workflow new > confirmed > completed/cancelled). No online payment: payment is arranged with the client (payments are not enabled).

## Custom MySQL module with CRUD and JOINs
`orders` (FK to `products`, which has FK to `categories`):
- Create: public order form and admin "New order".
- Read: admin list uses `orders JOIN products JOIN categories` and computes the line total.
- Update: edit form and status dropdown. Delete: delete button.
All queries use PDO prepared statements. The blog (`articles JOIN users`) follows the same pattern.
