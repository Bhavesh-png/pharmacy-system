<p align="center">
  <img src="https://img.icons8.com/color/200/pharmacy.png" width="120"/>
</p>

<h1 align="center">💊 Pharmacy Management System</h1>

<p align="center">
A comprehensive web-based Pharmacy Management System built with PHP and MySQL.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-Backend-blue">
  <img src="https://img.shields.io/badge/MySQL-Database-orange">
  <img src="https://img.shields.io/badge/HTML-CSS-JS-green">
  <img src="https://img.shields.io/badge/Status-Active-success">
</p>

---

## 📌 Project Overview

A comprehensive web-based Pharmacy Management System built with PHP and MySQL. This system provides an intuitive interface for managing medicines, inventory, orders, billing, and user roles. It also features a dedicated module for checking drug interactions.

---

# 📑 Table of Contents

* [🚀 Key Features](#-key-features)
* [🛠️ Tech Stack](#️-tech-stack)
* [💻 Installation & Setup](#-installation--setup)
* [🗄️ Database Schema Details](#️-database-schema-details-databaseschemasql)

---

# 🚀 Key Features

* **User Management:** Supports multiple roles including `admin`, `pharmacist`, and `customer` with role-based access.
* **Inventory Management:** Add, update, and track medicines. Monitor stock levels, batch numbers, expiry dates, and categories. Includes detailed product descriptions (purposes, side effects, advantages).
* **Order Tracking:** Manage customer orders (including prescription details) and track fulfillment status (Pending, Processing, Delivered, Cancelled).
* **Billing System:** Process checkout billing, calculate taxes and grand totals, and record payment modes (Cash/Online).
* **Supplier Management:** Keep records of pharmaceutical vendors and link them directly to the medicine inventory.
* **Drug Interaction Checker:** Built-in capability to check for severe, moderate, or mild interactions between different drugs to ensure patient safety.

---

# 🛠️ Tech Stack

| Technology | Usage                |
| ---------- | -------------------- |
| HTML       | Structure            |
| CSS        | Styling              |
| JavaScript | Frontend interaction |
| PHP        | Backend logic        |
| MySQL      | Database             |

---

# 💻 Installation & Setup

### 1️⃣ Clone Repository

```bash
git clone https://github.com/Bhavesh-png/pharmacy-system.git
```

### 2️⃣ Move Project

Place the project folder (`pharmacy-system`) into your server directory.

Example (XAMPP):

```
C:\xampp\htdocs\
```

### 3️⃣ Start Server

Start the following services in **XAMPP Control Panel**

* Apache
* MySQL

### 4️⃣ Create Database

Open:

```
http://localhost/phpmyadmin/
```

Create a **new database**

### 5️⃣ Import Database

Import the file:

```
database/schema.sql
```

### 6️⃣ Run Application

Open in browser:

```
http://localhost/pharmacy-system/
```

---

# 🗄️ Database Schema Details (`database/schema.sql`)

The core operations rely on a relational database structure defined in `schema.sql`. Below is a detailed breakdown of the tables and their specific purposes.

---

<details>
<summary>👤 <b>1. users</b></summary>

Stores all registered users and defines their permissions via roles.

**Key Columns**

* `id`
* `name`
* `email`
* `password`
* `role` (Admin, Pharmacist, Customer)
* `created_at`

**Note**

Default admin email inserted via schema:

```
admin@pharmacy.com
```

</details>

---

<details>
<summary>💊 <b>2. medicines</b></summary>

The central hub for managing the inventory of all medical products, devices, and supplements.

**Key Columns**

* `id`
* `name`
* `batch_no`
* `expiry_date`
* `price`
* `stock`
* `supplier_id`
* `category`

**Rich Data Columns**

* `image`
* `purpose`
* `side_effects`
* `advantages`
* `disadvantages`

**Relationships**

Includes a Foreign Key pointing to the `suppliers` table.

</details>

---

<details>
<summary>🏭 <b>3. suppliers</b></summary>

Maintains a directory of pharmaceutical vendors, manufacturers, and distributors.

**Key Columns**

* `id`
* `name`
* `contact`
* `address`

</details>

---

<details>
<summary>📦 <b>4. orders</b></summary>

Logs all customer orders placed through the platform.

**Key Columns**

* `id`
* `user_id` (Customer)
* `address`
* `prescription`
* `total`
* `status` (Pending, Processing, Delivered, Cancelled)
* `created_at`

**Relationships**

Links to the `users` table to maintain the customer's purchase history.

</details>

---

<details>
<summary>🧾 <b>5. order_items</b></summary>

Stores the detailed breakdown of the individual items belonging to a specific order.

**Key Columns**

* `id`
* `order_id`
* `medicine_id`
* `quantity`
* `price`

**Relationships**

Acts as a junction table connecting `orders` and `medicines`.

</details>

---

<details>
<summary>💳 <b>6. billing</b></summary>

Handles the financial transaction records for completed or pending orders.

**Key Columns**

* `id`
* `order_id`
* `tax`
* `grand_total`
* `payment_method` (Cash, Online)
* `payment_status` (Pending, Paid)

**Relationships**

Connects directly to the `orders` table to separate financial metadata from general cart data.

</details>

---

<details>
<summary>⚠️ <b>7. drug_interactions</b></summary>

A specialized safety feature table mapping known interactions between distinct drugs.

**Key Columns**

* `id`
* `drug1`
* `drug2`
* `severity` (Severe, Moderate, Mild)

**Purpose**

Allows the application to warn pharmacists or customers of potentially harmful drug combinations.

</details>

---

## 👨‍💻 Author

**Bhavesh Borse**

GitHub:
https://github.com/Bhavesh-png

---
