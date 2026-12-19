# 🌍 SDEXIM – Safe Delivery Import Export

> A professional Import-Export Business Website developed to showcase agricultural products, manage product catalogs, receive customer inquiries, and manage business operations through an admin panel.

---

## 📸 Overview & Features

**SDEXIM** is designed to simplify import-export business operations by providing an online platform for displaying agricultural products and connecting international buyers with suppliers.

The website focuses on products such as Garlic, Rice, Groundnut, Millets, Onion, and Cumin. It provides a user-friendly interface for customers and a dedicated admin panel for managing website content and business activities.

### Key Features

- 🌐 **Business Website:** Professional website to showcase the company's import-export business and services.
- 📦 **Product Management:** Add, update, delete, and manage agricultural products.
- 📚 **Product Catalog Management:** Upload and manage product catalogs and PDF files.
- 🖼️ **Slider Management:** Manage homepage banners and promotional images.
- 👥 **Customer Management:** Store and manage customer information.
- 📩 **Contact Management:** Receive and manage customer inquiries through the contact form.
- 🏢 **Company Management:** Maintain company information and business details.
- 📄 **Invoice Management:** Manage invoice-related information.
- 🛒 **Order Management:** Manage customer orders and order details.
- 📊 **Admin Dashboard:** Display important business information and management statistics.
- 🔐 **Admin Authentication:** Secure login system for authorized administration.
- ✏️ **Rich Text Editor:** Manage product descriptions with formatted content.

---

## 🛠️ Tech Stack & Architecture

| Layer | Technology / Package |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript |
| **UI Framework** | Bootstrap |
| **Backend** | PHP |
| **Database** | MySQL | 
| **Database Management** | phpMyAdmin |
| **Local Server** | XAMPP (Apache) |
| **Code Editor** | Visual Studio Code |
| **File Management** | PHP File Upload |

---

## 📂 Database Structure

The application uses a relational database named **db_sdexim** in MySQL.

The database contains 10 tables:

| No. | Table Name | Description |
| :--- | :--- | :--- |
| 1 | user | Stores admin/user information |
| 2 | product | Stores product details |
| 3 | catalog | Stores product catalog information |
| 4 | slider | Manages website banners |
| 5 | contact | Stores contact inquiries |
| 6 | customer | Stores customer information |
| 7 | company | Stores company details |
| 8 | invoice_name | Manages invoice information |
| 9 | order | Stores order information |
| 10 | order_meta | Stores individual order details |

**Database Relationships:**
- `order_meta.Order_id` → `order.Order_Id`
- `order_meta.product_id` → `product.Products_Id`

The database structure follows **Third Normal Form (3NF)** to reduce data duplication and maintain data consistency.

---

## 📂 Project Directory Structure

```text
sdexim/
│
├── project/
│   ├── index.php
│   ├── image/
│   │   ├── products/
│   │   └── catalog/
│   │       └── catalogPDF/
│   │
│   └── [Website Pages & Assets]
│
├── Project/
│   └── sdeximadmin/
│       ├── dashboard.php
│       └── [Admin Panel Files]
│
└── [Database SQL File]
```

---

## ⚡ Quick Start & Installation

### Prerequisites

- **XAMPP** (Apache and MySQL)
- **PHP**
- **MySQL Database**
- **phpMyAdmin**
- **Visual Studio Code**
- Web Browser (Chrome recommended)

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/sdexim.git

cd sdexim
```

### 2. Move Project to XAMPP

Copy the project folder into the XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\sdexim
```

### 3. Start XAMPP Server

Open XAMPP Control Panel and start:

- Apache
- MySQL
 
### 4. Create Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a new database:

```sql
CREATE DATABASE db_sdexim;
```

Import your project's SQL database file into `db_sdexim`.

### 5. Configure Database Connection

Update your PHP database connection configuration with your local MySQL settings.

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "db_sdexim";
```

### 6. Run the Website

Open the website in your browser:

**Main Website:**

```text
http://localhost/sdexim/project/
```

**Admin Panel:**

```text
http://localhost/sdexim/Project/sdeximadmin/dashboard.php
```

---

## 📜 Main Modules

| Module | Description |
| :--- | :--- |
| Website | Public-facing business website |
| Dashboard | Admin dashboard and statistics |
| Products | Product information management |
| Catalog | Product catalog and PDF management |
| Slider | Homepage banner management |
| Customers | Customer information management |
| Contact | Customer inquiry management |
| Company | Company information management |
| Orders | Customer order management |
| Invoice | Invoice information management |

---

## 🚀 Future Enhancements

- Online payment integration.
- Multi-language website support.
- Advanced sales and business reports.
- Email notifications for customer inquiries.
- International buyer inquiry management.
- Improved mobile responsiveness.

---

## 🤝 Contributing

Suggestions, improvements, and contributions are welcome.

Feel free to explore the project and suggest improvements to make the SDEXIM platform more efficient and user-friendly.

---

## 📄 License

This project is developed for educational and business purposes.

