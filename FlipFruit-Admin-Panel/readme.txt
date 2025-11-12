Flipfruit Admin Panel v1.0.2
Developer: Arun Vishwakarma (ethicscoder)
Company: Avixer Group — Flipfruit Division

Admin URL (after upload):
https://flipfruit.kithubtool.com/adminpanel/index.php

Login:
Username: Flipadmin
Password: Fahed@2020

HOW TO DEPLOY (Hostinger shared hosting):
1. Create folder: public_html/adminpanel/
2. Upload all files and folders inside Flipfruit-Admin-v1.0.2 into public_html/adminpanel/
   - index.php
   - includes/ (all php files)
   - assets/ (css, js, img)
3. Ensure permissions:
   - Folders: 755
   - Files: 644
4. Open the Admin URL in browser and login.

CONFIG:
- WooCommerce API keys stored in includes/config.php:
  $site_url, $ck (consumer key), $cs (consumer secret)
- If you change site URL or keys, update includes/config.php.

USAGE:
- Orders: includes/orders.php (view, mark complete, open order detail)
- Customer/Edit Pincode: includes/customer.php
- Invoice: includes/invoice.php (print or save as PDF)
- Inventory: includes/inventory.php (view/update/delete products)

NOTE:
- This panel uses WooCommerce REST API. Ensure keys have read/write permission.
- For security, keep this admin folder protected (use strong password and SSL).
- If you want Firebase login later, we can integrate it. Current is simple PHP session login.

Developed by: Arun Vishwakarma (ethicscoder)
Version: v1.0.2