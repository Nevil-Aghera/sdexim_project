🌾 SDEXIM - Safe Delivery Import Export
A dynamic, database-driven import-export business website with a secure administration panel. SDEXIM helps buyers explore agricultural products, view export information, download product catalogs, and submit business inquiries. Administrators can manage website content, customers, orders, and invoices from one place.
---
📸 Overview & Features
SDEXIM is designed for an agricultural import-export business that supplies products such as garlic, rice, groundnut, millet, onion, and cumin to buyers in India and abroad.
The application contains two main parts:
Public Website: Presents company information, products, export details, downloadable catalogs, and a contact/inquiry form.
Admin Panel: Provides authorized administrators with tools to manage website content and business records.
✨ Key Features 
🏠 Home Page & Slider: Displays the business website homepage with dynamic slider images.
🏢 About Us: Presents company information and business details.
🌾 Product Management: Displays agricultural products with names, codes, descriptions, specifications, and photographs.
🚢 Export Information: Provides information about the company's export business and capabilities.
📄 Catalog Management: Allows visitors to view and download product catalog PDF files.
✉️ Contact & Inquiry Management: Collects buyer inquiries through the website and stores them for administrator review.
🔐 Admin Authentication: Provides login, registration, session handling, and role-based access.
📊 Admin Dashboard: Shows a summary of business information and dashboard analytics.
👥 Customer & Company Management: Maintains customer and company records.
🧾 Order Management: Allows administrators to create and manage orders containing multiple product lines.
💰 Invoice Management: Calculates invoice totals and provides an invoice print view.
🖼️ File Uploads: Stores product images and catalog PDF files in the application folders.
---
🛠️ Technology Stack
Layer	Technology	Purpose
Frontend	HTML5	Website structure
Frontend	CSS3	Styling and responsive layouts
Frontend	Bootstrap	Responsive grid, navigation, forms, and cards
Frontend	JavaScript / jQuery	Interactive behaviour and client-side validation
Backend	PHP 8.x	Server-side logic, sessions, form handling, and database operations
Database	MySQL 8 / MariaDB	Stores users, products, catalogs, customers, orders, and inquiries
Web Server	Apache	Runs the PHP application
Local Environment	XAMPP	Local Apache, PHP, and MySQL environment
Database Tool	phpMyAdmin	Database administration
Code Editor	Visual Studio Code / Antigravity IDE	Project development
Version Control	Git and GitHub	Source-code version management
---
📂 Main Modules
Public Website
Home & Slider
About Us
Products & Product Details
Export Information
Catalog (PDF Download)
Contact Us / Inquiry
Admin Panel
Login & Logout
Dashboard
Slider Management
Product / Category Management
Catalog Management
Customer & Company Management
Order / Invoice Management
Inquiry (Contact) Management
User Management
---
🗄️ Database
The project uses a MySQL database. The database name specified in the technical description is `db_sdexim`.
The database stores records related to:
Admin and user accounts
Products and product categories
Catalogs and slider images
Contact inquiries
Customers and company details
Orders and order items
Invoice records
The application uses primary keys and foreign-key relationships to connect related records. Uploaded product images and catalog PDFs are stored in server folders, while their file names are maintained in the database.
Upload locations described in the project report:
Product images: `image/products/`
Catalog PDF files: `image/catalog/catalogPDF/`
---
🚀 Installation & Setup
1. Install the Required Software
Install:
XAMPP
Visual Studio Code (or another PHP editor)
A modern web browser
2. Copy the Project
Start Apache and MySQL from the XAMPP Control Panel.
Copy the project folder into the XAMPP `htdocs` directory.
Keep the project folder structure unchanged so that the public website and admin panel paths remain available.
3. Configure the Database
Open phpMyAdmin: `http://localhost/phpmyadmin/`
Create the database named `db_sdexim` (or use the database name configured in your project).
Import the project's SQL database file.
Check the database connection settings in the project's database connection PHP file.
Ensure the database host, username, password, and database name match your local MySQL configuration.
> The SQL export file and database connection filename should be taken from the actual project folder; they are not specified in this README.
4. Run the Website
Open the public website in your browser:
```text
http://localhost/sdexim/Project/
```
5. Open the Admin Panel
Open the administration panel:
```text
http://localhost/sdexim/sdeximadmin/
```
The admin login page is used to access protected administration features. Use an account registered or configured for your local project.
---
🔒 Security
The project report describes the following security practices:
Session-based authentication for protected admin pages.
Role checks for administrator access.
Server-side validation of submitted form data.
Prepared statements for database queries using user input.
Escaping output to reduce cross-site scripting (XSS) risks.
Password protection and secure handling of user accounts.
HTTPS and regular database/upload-folder backups for live deployment.
---
🧪 Testing
The project was tested using unit, integration, system, security, and user acceptance testing.
Module	Test Cases	Final Status
User Registration	3	All Pass
User Login	4	All Pass
Slider Management	4	All Pass
Catalog Management	4	All Pass
Invoice Management	5	All Pass
Public Website & Inquiry	4	All Pass
Total	24	All Pass
The report records that 18 test cases passed in the first run and 6 failed initially due to validation issues. After corrections and retesting, all 24 test cases passed.
---
🔮 Future Enhancements
The following improvements are identified in the project report:
Online payment gateway integration (UPI, cards, and net banking).
Automatic e-mail and SMS notifications for inquiries and orders.
Multi-language website support.
Buyer login, order history, and order tracking.
Export documentation and shipment tracking.
Advanced product-wise and country-wise reports with Excel export.
Search engine optimisation and website analytics.
Android and iOS mobile applications.
---
👨‍💻 Project Information
Detail	Information
Project Name	SDEXIM – Safe Delivery Import Export
Project Type	Import-Export Business Website with Admin Panel
Student	Nevil Aghera
Enrollment No.	92500584012
Course	Master of Computer Applications (M.C.A.)
Academic Year	2026–27
University	Marwadi University
Internal Guide	Dr. Ashwin Dobariya
External Guide	Shyam Makadiya
Company	Omnetlinks, Rajkot, Gujarat, India
---
📚 References
PHP Documentation
MySQL Documentation
MDN Web Docs
Apache Friends – XAMPP
OWASP Top 10
---
SDEXIM – Safe Delivery Import Export  
An import-export business website developed using HTML, CSS, Bootstrap, JavaScript, PHP, and MySQL.
