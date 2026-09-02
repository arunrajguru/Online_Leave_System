🏖️ Online Leave Management System

<p align="center">
  <strong>A simple and efficient web-based system for managing employee leave requests.</strong>
</p><p align="center">
  <img src="https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/HTML5-Frontend-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
  <img src="https://img.shields.io/badge/License-Apache%202.0-green?style=for-the-badge" alt="License">
</p>---

📌 Overview

Online Leave Management System is a web-based application designed to simplify the process of applying for, managing, and approving employee leave requests.

Instead of handling leave applications manually, employees can submit their requests online while administrators can review and manage those requests from a centralized dashboard.

The project provides separate access for Employees and Administrators, making the leave management workflow faster, more organized, and easier to track.

---

✨ Key Features

👨‍💼 Employee Portal

- 🔐 Employee login and authentication
- 📝 Apply for leave online
- 📅 Select leave type and date range
- 💬 Provide a reason for leave
- 📊 Track leave request status
- ✅ View approved requests
- ❌ View rejected requests
- 🚪 Secure logout

🛠️ Admin Portal

- 🔐 Admin authentication
- 📊 Admin dashboard
- 👥 Manage employees
- ➕ Add new users
- 🗑️ Manage existing users
- 📋 View employee leave requests
- ✅ Approve leave requests
- ❌ Reject leave requests
- 🔎 Monitor leave records

🗄️ Database Management

The project uses MySQL to store:

- User accounts
- User roles
- Employee information
- Leave applications
- Leave types
- Leave dates
- Leave reasons
- Leave status

The repository includes a ready-to-use "database.sql" file for creating the required database and tables.

---

🔄 How It Works

              ┌──────────────────┐
              │      User        │
              └────────┬─────────┘
                       │
                       ▼
              ┌──────────────────┐
              │      Login       │
              └────────┬─────────┘
                       │
              ┌────────┴────────┐
              │                 │
              ▼                 ▼
       ┌──────────────┐   ┌──────────────┐
       │   Employee   │   │    Admin     │
       │   Dashboard  │   │   Dashboard  │
       └──────┬───────┘   └──────┬───────┘
              │                  │
              ▼                  ▼
       ┌──────────────┐   ┌──────────────┐
       │ Apply Leave  │   │ View Leaves  │
       └──────┬───────┘   └──────┬───────┘
              │                  │
              ▼                  ▼
       ┌────────────────────────────────┐
       │          MySQL Database        │
       └───────────────┬────────────────┘
                       │
                       ▼
              ┌──────────────────┐
              │ Approve / Reject │
              └──────────────────┘

---

🧰 Tech Stack

Technology| Purpose
🐘 PHP| Backend & server-side logic
🐬 MySQL| Database management
🌐 HTML5| Web page structure
🎨 CSS3| User interface & styling
🔑 PHP Sessions| Authentication & access control

---

📁 Project Structure

Online_Leave_System/
│
├── 📄 index.html
├── 📄 login.php
├── 📄 logout.php
├── 📄 register.html
├── 📄 register.php
│
├── 👨‍💼 admin_dashboard.php
├── 👥 add_user.php
├── 👥 manage_users.php
│
├── 👨‍💻 employee_dashboard.php
├── 📝 apply_leave.php
├── ⚙️ process_leave.php
├── 📋 view_leave.php
│
├── 🗄️ database.sql
├── 🔌 db_connect.php
│
├── 🎨 styles.css
│
├── 📄 README.md
├── 📄 README.txt
└── 📜 LICENSE

---

🚀 Getting Started

Follow the steps below to run the project locally.

1️⃣ Clone the Repository

git clone https://github.com/arunrajguru/Online_Leave_System.git

cd Online_Leave_System

2️⃣ Install a Local Server

You can use any PHP development environment such as:

- XAMPP
- WAMP
- MAMP
- Laragon

For Windows, XAMPP is recommended for beginners.

3️⃣ Move the Project

If you are using XAMPP, copy the project folder into:

C:\xampp\htdocs\

Your project should look like:

C:\xampp\htdocs\Online_Leave_System\

4️⃣ Start Apache & MySQL

Open the XAMPP Control Panel and start:

Apache
MySQL

5️⃣ Create the Database

Open phpMyAdmin:

http://localhost/phpmyadmin

Create/import the database using:

database.sql

The SQL file creates the "leave_management" database and the required "users" and "leaves" tables.

6️⃣ Configure Database Connection

Open:

db_connect.php

Update the MySQL credentials according to your local setup.

Example:

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "leave_management";

7️⃣ Run the Application

Open your browser and visit:

http://localhost/Online_Leave_System/

---

🔐 User Roles

The system supports two main roles:

👨‍💻 Employee

Employees can:

Login
  ↓
Employee Dashboard
  ↓
Apply for Leave
  ↓
Wait for Approval
  ↓
View Leave Status

👨‍💼 Administrator

Administrators can:

Login
  ↓
Admin Dashboard
  ↓
Manage Employees
  ↓
Review Leave Requests
  ↓
Approve / Reject

The application uses PHP sessions to restrict administrative pages to users with the appropriate admin role.

---

🗃️ Database Design

Users Table

users
├── id
├── username
├── password
└── role

Supported roles:

admin
employee

Leaves Table

leaves
├── id
├── user_id
├── leave_type
├── from_date
├── to_date
├── reason
└── status

Leave status can be:

Pending
Approved
Rejected

The "leaves.user_id" field is connected to the "users" table using a foreign key.

---

🖥️ Main Modules

Module| Description
🔐 Authentication| Login and logout
📝 Leave Application| Employees submit leave requests
📋 Leave Management| View and process applications
👥 User Management| Admin manages users
📊 Admin Dashboard| Centralized administration
🗄️ Database| Stores users and leave records

---

🔮 Future Improvements

This project can be extended with:

- 📧 Email notifications
- 📱 Fully responsive mobile UI
- 📊 Advanced analytics and charts
- 📅 Calendar-based leave management
- 🔑 Password hashing and stronger authentication
- 🔄 Leave cancellation
- 📈 Employee leave statistics
- 🔔 Real-time notifications
- 🧾 Leave history reports
- 📄 PDF leave reports
- ☁️ Cloud deployment
- 🛡️ Improved security and input validation

---

⚠️ Security Note

This project is intended primarily for learning and development purposes.

Before deploying it to production, consider implementing:

- Password hashing using "password_hash()"
- Prepared SQL statements
- CSRF protection
- Strong session security
- Server-side input validation
- Environment-based database credentials
- HTTPS
- Better role-based authorization

Never use default or plain-text credentials in a production environment.

---

🤝 Contributing

Contributions are welcome!

Steps

# Fork the repository

# Clone your fork
git clone https://github.com/YOUR_USERNAME/Online_Leave_System.git

# Create a new branch
git checkout -b feature/new-feature

# Make your changes

# Commit
git commit -m "Add new feature"

# Push
git push origin feature/new-feature

Then open a Pull Request.

---

📜 License

This project is licensed under the Apache License 2.0.

See the "LICENSE" file for more information.

---

👨‍💻 Author

Arun Rajguru

GitHub:
https://github.com/arunrajguru

---

⭐ Support

If you found this project useful:

⭐ Star the repository

🍴 Fork the project

🐛 Report issues

🤝 Contribute improvements

---

<p align="center">
  Made with ❤️ using PHP & MySQL
</p>
