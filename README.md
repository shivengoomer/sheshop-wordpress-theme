# SheShop — WordPress theme

An installable classic WordPress theme based on the supplied SheShop React storefront's imagery, rebuilt in PHP, CSS, and vanilla JavaScript. No Node.js or React build is required.

## Install

1. Download `sheshop-wordpress-theme.zip` from the repository's Releases page.
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
3. Upload the ZIP and activate **SheShop**.
4. Install and activate **WooCommerce** for a working product catalog, cart, checkout, payments, and customer accounts. Complete WooCommerce onboarding and configure the store pages, payments, tax, and shipping.
5. Add products and the product categories `women`, `men`, and `kids`. Homepage products populate automatically with the latest published catalog items. Until products exist, the homepage shows clearly labeled collection previews.
6. Create About and Contact pages with slugs `about` and `contact`. Their links appear automatically. Edit their content in WordPress.
7. Set a primary menu under **Appearance → Menus**, or use the theme's fallback navigation.
8. Edit the announcement, homepage heading, description, button text, and hero image under **Appearance → Customize → SheShop homepage**. Set your logo in **Site Identity**.

The theme uses `front-page.php` for the homepage. If a static front page has content, it is displayed below the storefront sections. Blog posts, archives, search, individual posts, comments, standard pages, and a 404 template are included. Footer widgets are supported.

## Files

- `style.css`: theme metadata, responsive styling, and WooCommerce styling.
- `functions.php`: WordPress setup, navigation, Customizer controls, and WooCommerce support.
- `front-page.php`: boutique storefront homepage.
- `woocommerce.php`: WooCommerce page wrapper; commerce behavior comes from WooCommerce.
- `assets/`: original supplied SheShop imagery and mobile navigation script.

## Notes

This repository contains theme code, not a hosted WordPress installation or WordPress core. Install WordPress on your host first. Category links fall back to the shop until matching product categories exist. No products, customer data, credentials, or payment configuration are bundled. Supplied imagery comes from the user's existing project; confirm its usage rights before public commercial deployment.

Validation was skipped at the user's request.
