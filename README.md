🌍 SD EXIM – Import & Export Business Website
<p align="center">
  <img src="assets/images/logo-dark.png" alt="SD EXIM Logo" width="240">
</p>
<p align="center">
  <strong>Import–Export Business Website with PHP, MySQL and an Admin Panel</strong>
</p>
<p align="center">
  🐘 PHP &nbsp; | &nbsp; 🗄️ MySQL &nbsp; | &nbsp; 🎨 HTML / CSS &nbsp; | &nbsp; ⚡ JavaScript &nbsp; | &nbsp; 🧰 XAMPP
</p>
---
📖 Project Overview
SD EXIM is an import-export business website. It provides public-facing pages for company information, products, catalogues, export information and customer enquiries. The project also includes an administration panel for managing website records such as products, catalogues, customers, orders, sliders, company details and users.
This README describes the project files found in this repository and explains how to run the project locally using XAMPP and Visual Studio Code.
✨ Website Features
🌐 Public Website
Page / Feature	File
🏠 Home	`index.php`
🏢 About	`About.php`
📦 Product listing	`Product.php`
🔎 Product details	`products_detail.php`
📚 Catalogue	`Catalog.php`
🌍 Export information	`Export.php`
✉️ Contact	`Contact.php`
🔐 Login / Logout	`login.php`, `logout.php`
📥 Catalogue download	`download_catalog.php`
🔄 Product data endpoint	`get_products.php`
📨 Contact form handler	`send_contact.php`
🛠️ Admin Panel
The admin panel is located in `sdeximadmin/`.
📊 Dashboard and chart pages
👤 User management
🏢 Company information management
📦 Product management
📚 Catalogue management
🖼️ Slider management
🤝 Customer management
🧾 Order and invoice pages
✏️ Add, edit and display pages for supported records
🔐 Login, registration, logout and password recovery pages
🧰 Technology & Tools
Technology / Tool	Use
🐘 PHP	Server-side pages and application logic
🗄️ MySQL	Relational database
🎨 HTML5 / CSS3	Website structure and styling
⚡ JavaScript	Browser-side interactions
🧩 AdminLTE assets	Admin-panel interface assets included in the project
🧰 XAMPP	Local Apache and MySQL environment
💻 Visual Studio Code	Recommended code editor
🗃️ phpMyAdmin	Database creation and SQL import
📁 Project Structure
```text
Project/
│
├── index.php
├── About.php
├── Product.php
├── products_detail.php
├── Catalog.php
├── Export.php
├── Contact.php
├── login.php
├── logout.php
├── send_contact.php
├── get_products.php
├── download_catalog.php
│
├── db_sdexim.sql                 # MySQL database export
│
├── include/                      # Shared website PHP files
│   ├── config.php                # MySQLi connection settings
│   ├── db.php                    # PDO connection settings
│   ├── auth.php
│   ├── header.php
│   ├── footer.php
│   └── ...
│
├── assets/                       # Website images, styles and scripts
│   └── images/
│       └── logo-dark.png
│
└── sdeximadmin/                  # Administration panel
    ├── dashboard.php
    ├── login.php
    ├── add_*.php
    ├── edit_*.php
    ├── display_*.php
    ├── include/
    │   ├── config.php
    │   └── db.php
    ├── plugins/
    ├── dist/
    └── ...
```
> The tree above is a guide to the main files and folders; `...` represents additional files included in the ZIP.
⚙️ Requirements
Before running the project, install:
🖥️ Windows (or another operating system supported by XAMPP)
🧰 XAMPP with Apache and MySQL
🐘 A PHP version compatible with the code and installed extensions (`mysqli` and `PDO MySQL`)
💻 Visual Studio Code
🌐 A modern web browser
🚀 Installation & Setup in VS Code
1️⃣ Extract the project ZIP
Extract the downloaded project. The project folder should be named `Project`.
2️⃣ Copy the folder into XAMPP
Copy the complete `Project` folder to:
```text
C:\xampp\htdocs\Project
```
3️⃣ Start Apache and MySQL
Open XAMPP Control Panel.
Click Start next to Apache.
Click Start next to MySQL.
Both services should be running.
4️⃣ Create the database
Open `http://localhost/phpmyadmin/` in your browser.
Create a database named:
```text
   db_sdexim
   ```
Select the `db_sdexim` database.
Open the Import tab.
Choose the project file `db_sdexim.sql`.
Click Import / Go and wait for the import to finish.
5️⃣ Verify database configuration
The project's database configuration files currently specify these local development values:
```php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_sdexim";
```
The PDO configuration also uses:
```php
$db_host = 'localhost';
$db_name = 'db_sdexim';
$db_user = 'root';
$db_pass = '';
```
Check these files if your local MySQL credentials are different:
`include/config.php`
`include/db.php`
`sdeximadmin/include/config.php`
`sdeximadmin/include/db.php`
If you change the database name, username or password, update the relevant configuration files consistently.
6️⃣ Open the project in Visual Studio Code
Open Visual Studio Code.
Select File → Open Folder.
Choose:
```text
   C:\xampp\htdocs\Project
   ```
Open `index.php` or any required PHP file from the Explorer panel.
7️⃣ Run the website
Open these URLs in your browser:
Section	Local URL
🌐 Public website	`http://localhost/Project/`
🛠️ Admin panel	`http://localhost/Project/sdeximadmin/`
🗄️ phpMyAdmin	`http://localhost/phpmyadmin/`
Use the login details configured for your local application. No default admin username or password is specified in this README.
🗃️ Database Information
Database name: `db_sdexim`
SQL file: `db_sdexim.sql`
Database: MySQL
The SQL export in this project contains these 10 application tables:
No.	Table
1	`user`
2	`products`
3	`catalog`
4	`slider`
5	`contact`
6	`customer`
7	`company`
8	`invoice_name`
9	`order`
10	`order_meta`
The project contains both MySQLi and PDO connection configuration files. Make sure both connection configurations use the correct database settings.
🧯 Troubleshooting
Issue	Suggested check
❌ Apache does not start	Check whether another application is using Apache's configured ports.
❌ MySQL does not start	Check whether another MySQL service is using port `3306`.
🗄️ Unknown database	Create `db_sdexim` and import `db_sdexim.sql`.
🔌 Database connection error	Confirm MySQL is running and verify the credentials in the connection files.
🌐 Page not found	Confirm the folder is at `C:\xampp\htdocs\Project` and use the `/Project/` URL.
🖼️ Images or styles are missing	Confirm the `assets` folder was extracted completely and open the site through `localhost`.
🔐 Admin login issue	Check the admin login page and the user records/configuration in your local database.
🔐 Security Notes
Do not publish database passwords or private credentials.
Change default XAMPP database credentials before production deployment.
Do not expose development error messages on a public server.
Validate and safely handle all form input.
Use HTTPS and appropriate session security for deployment.
Review admin authentication and access permissions before hosting publicly.
👨‍💻 Development Workflow
Start Apache and MySQL in XAMPP.
Open the `Project` folder in VS Code.
Make your PHP, HTML, CSS or JavaScript changes.
Save the files.
Refresh `http://localhost/Project/` in your browser to view the changes.
📄 License
No separate project license file was identified in the project ZIP. Review the licenses of included third-party assets and libraries before redistributing them.
---
<p align="center">
  <strong>🌍 SD EXIM — Import & Export Business Website</strong><br>
  <sub>Project README · Local setup with XAMPP and Visual Studio Code</sub>
</p>
