# Business Listing & Rating System

A complete CRUD + rating system built with Core PHP, MySQL, jQuery, AJAX, Bootstrap, and the Raty plugin.  
All operations are performed without page refresh, and the average rating updates in real time.

## Features

- **Business Management** – Add, edit, and delete businesses via AJAX modals.
- **Rating System** – Rate businesses using the Raty jQuery plugin with half‑star support (0.5 steps, scale 0.5–5).
- **Smart Rating Logic** – If the same email or phone is used again for a business, the existing rating is updated; otherwise a new rating is inserted.
- **Real‑Time Updates** – After any CRUD operation or rating submission, the table refreshes automatically without reloading the page.
- **Form Validation** – Both client‑side (HTML5 + regex) and server‑side validation ensure data integrity.

## Technologies Used

- **Backend**: Core PHP (no frameworks), MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5, jQuery
- **AJAX**: For seamless asynchronous operations
- **Rating Plugin**: Raty- jQuery star rating plugin

## Requirements

- PHP 7.4 or higher (with MySQLi extension enabled)
- MySQL 5.7 or higher
- A web server (Apache / Nginx)

## Installation

1. **Clone or download** the project into your web root (e.g., `htdocs` for XAMPP).

2. **Create the database**
   - Open phpMyAdmin or your MySQL client.
   - Run the SQL script located in `database.sql` to create the `business_listing` database and the required tables (`businesses` and `ratings`).

3. **Configure database connection**
   - Open `db.php` and update the database credentials (`$host`, `$user`, `$pass`, `$dbname`) to match your environment.

4. **Access the application**
   - Navigate to `http://localhost/business-rating-system/` in your browser.

## Folder Structure

business-rating-system/
│
├── ajax/ # PHP files for AJAX requests
├── css/ # Custom CSS files
├── js/ # JavaScript and jQuery code
├── images/ # Star images used by Raty plugin
├── db.php # Database connection file
├── index.php # Main page
├── database.sql # Database structure
└── README.md # Project documentation

## Usage Guide

### Adding a Business

1. Click the **+ Add Business** button.
2. Fill in the business name, address, phone, and email (all fields are validated with regex).
3. Click **Save** – the modal closes and the new business appears in the table instantly.

### Editing a Business

1. Click the **Edit** button next to the business you want to modify.
2. The modal opens with the current data pre‑filled.
3. Update any field and click **Update** – the changes are saved without a page refresh.

### Deleting a Business

1. Click the **Delete** button.
2. A confirmation dialog appears – confirm to delete. The business and all its ratings are removed, and the table updates automatically.

### Rating a Business

1. Click on the star column (average rating) of any business.
2. In the rating modal, enter your name, email, phone, and select a star rating (half stars allowed).
3. Click **Submit Rating**.
   - If the email **or** phone already exists for that business, your previous rating is overwritten.
   - Otherwise, a new rating is inserted.
4. The average rating in the table updates immediately.
