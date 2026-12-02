🌍 SD EXIM – Import & Export Business Website
<p align="center">
  <img src="assets/images/logo-dark.png" alt="SD EXIM Logo" width="230">
</p><p align="center">
  <b>A PHP and MySQL based import-export business website with a product catalogue and administration panel.</b>
</p><p align="center">
  ![PHP](https://img.shields.io/badge/PHP-Backend-777BB4?logo=php&logoColor=white)
  ![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
  ![HTML](https://img.shields.io/badge/HTML-Frontend-E34F26?logo=html5&logoColor=white)
  ![CSS](https://img.shields.io/badge/CSS-Styling-1572B6?logo=css3&logoColor=white)
  ![JavaScript](https://img.shields.io/badge/JavaScript-Interactions-F7DF1E?logo=javascript&logoColor=black)
</p>📌 About the Project
SD EXIM is a business website developed to present export products and company information to potential buyers. Visitors can browse products and catalogues, view company details, and send enquiries through the contact page.

The project also includes an administration panel for managing website content and business records.
✨ Main Features
🌐 Public Website
- 🏠 Home page
- ℹ️ About the company
- 📦 Product listing and product details
- 📚 Product catalogue and catalogue downloads
- 🌍 Export information
- ✉️ Contact form and enquiry submission
🛠️ Admin Panel
- 📊 Dashboard with sales/invoice chart endpoints
- 👤 User management
- 🧾 Customer management
- 📦 Product management
- 📚 Catalogue management
- 🖼️ Slider management
- 🏢 Company information management
- 🛒 Order management
- 📄 Order download / invoice-related pages
- 🔐 Admin login and logout
🧰 Technology Stack
Technology	Purpose
PHP	Server-side application
MySQL / MariaDB	Database
HTML5	Page structure
CSS3	Styling
JavaScript	Client-side interactions
Bootstrap / Admin template assets	UI layout and components
XAMPP	Local Apache and MySQL environment
phpMyAdmin	Database import and management


The repository contains PHP pages, CSS/JavaScript assets, image assets, an SQL database export, and third-party admin-panel libraries.

📁 Project Structure
Project/
├── index.php                  # Website home page
├── About.php                  # About page
├── Product.php                # Product listing
├── products_detail.php        # Product details
├── Catalog.php                # Catalogue page
├── Export.php                 # Export page
├── Contact.php                # Contact page
├── login.php                  # Website login
├── send_contact.php           # Contact form handler
├── get_products.php           # Product data endpoint
├── download_catalog.php       # Catalogue download handler
├── db_sdexim.sql               # Database export
├── include/
│   ├── config.php              # MySQLi database configuration
│   ├── db.php                  # PDO database configuration
│   ├── auth.php                # Authentication helper
│   └── ...                     # Shared page components
├── assets/
│   ├── css/
│   ├── images/
│   └── ...                     # Other front-end assets
└── sdeximadmin/
    ├── index.php
    ├── login.php
    ├── dashboard.php
    ├── add_*.php               # Admin create pages
    ├── edit_*.php              # Admin update pages
    ├── display_*.php           # Admin listing pages
    ├── include/                # Admin shared files and DB config
    ├── plugins/                # Admin UI dependencies
    └── dompdf/                 # PDF generation library
⚙️ Requirements
- 🖥️ Windows, macOS, or Linux
- 🧩 XAMPP (or another Apache + PHP + MySQL environment)
- 🐘 PHP with mysqli and PDO MySQL extensions enabled
- 🗄️ MySQL or MariaDB
- 💻 Visual Studio Code (recommended editor)
- 🌐 A modern web browser
🚀 Run the Project in VS Code (XAMPP)
1. Extract the ZIP
Extract Project.zip. The extracted folder should be named Project.
2. Move the project into XAMPP
Copy the Project folder into:
C:\xampp\htdocs\Project
3. Start XAMPP services
Open the XAMPP Control Panel and start:
- ✅ Apache
- ✅ MySQL
4. Create and import the database
1. Open http://localhost/phpmyadmin/.
2. Create a database named db_sdexim (if it does not already exist).
3. Select the database.
4. Open the Import tab.
5. Choose Project/db_sdexim.sql.
6. Click Import / Go and wait for completion.
The supplied SQL file defines these 10 tables:

catalog, company, contact, customer, invoice_name, order, order_meta, products, slider, user.
5. Check database configuration
The included configuration files currently use the following local development settings:
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_sdexim";
Check these files if your MySQL username or password is different:
- include/config.php
- include/db.php
- sdeximadmin/include/config.php
- sdeximadmin/include/db.php
For a local XAMPP installation, the default settings may work. Do not use blank/default credentials on a public production server. Keep real credentials private and outside public source control.
6. Open the project in VS Code
1. Open Visual Studio Code.
2. Select File → Open Folder.
3. Choose C:\xampp\htdocs\Project.
4. Open the integrated terminal if you need it: Terminal → New Terminal.
7. Open the website
Visit:
- 🌐 Main Website: http://localhost/Project/
- 🔐 Admin Panel: http://localhost/Project/sdeximadmin/
The admin login credentials are not documented in this README. Use the credentials configured for your local database/application, or check the project's setup with its administrator.
🗃️ Database Notes
- Database name: db_sdexim
- SQL import file: db_sdexim.sql
- Database engine: MySQL / MariaDB
- The SQL dump contains 10 application tables (listed above).
The project has both MySQLi and PDO connection configuration files. Both configurations should point to the same database.
🧪 Troubleshooting
Problem	What to check
Apache will not start	Check whether another application is using port 80 or 443.
MySQL will not start	Check whether another MySQL service is using port 3306.
Database connection error	Confirm MySQL is running, db_sdexim exists, and credentials match the config files.
Unknown database error	Create db_sdexim and import db_sdexim.sql.
Page not found	Confirm the folder is C:\xampp\htdocs\Project and use the URL /Project/.
Images or CSS do not load	Confirm the assets folder is inside Project and the project is opened through localhost.
Admin page error	Check the admin database configuration in sdeximadmin/include/.


🔒 Security Notes
- Change default database credentials before deployment.
- Do not publish passwords, API keys, or private customer information.
- Use HTTPS and secure session/cookie settings on a production server.
- Validate and sanitize all user input.
- Review admin authentication and permissions before making the site public.
- Keep PHP, database software, and third-party libraries updated.
👨‍💻 Open in Visual Studio Code
Recommended workflow:
1. Start Apache and MySQL in XAMPP.
2. Open the Project folder in VS Code.
3. Edit PHP, CSS, JavaScript, and image files as required.
4. Refresh http://localhost/Project/ in your browser to view changes.
📄 License
This repository includes third-party assets and libraries. Check their respective license files before reuse or redistribution. No separate project license is specified here.
<p align="center">
  <b>🌍 SD EXIM — Connecting Products with Global Markets</b><br>
  <sub>Project documentation for local development using VS Code and XAMPP.</sub>
</p>
