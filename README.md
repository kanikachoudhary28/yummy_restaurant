# 🍽️ Yummy Restaurant - Multi-Role Restaurant Management System

## 🌐 Live Demo
You can check out the live working demo of this project here:
👉 **[Yummy Restaurant Live Demo](http://yummy-restaurant.infinityfreeapp.com/php/restaurant/index.php)**

A web-based restaurant management system built with PHP and MySQL, 
featuring a complete food ordering workflow with three user roles.

## 🔑 User Roles

### 👨‍💼 Admin
- Add and manage restaurants
- Approve or reject food items submitted by restaurants
- Manage overall platform

### 🍴 Restaurant
- Receive notification when added by admin
- Fill and manage restaurant profile
- Add food items (sent to admin for approval)

### 👤 User
- Browse approved food items
- Add items to cart and wishlist
- Place orders using **Razorpay** payment gateway
- Buy Now option available

## ✨ Features
- 3-role authentication system (Admin, Restaurant, User)
- Food approval workflow (Restaurant → Admin → User)
- Razorpay payment gateway integration
- Add to Cart & Wishlist
- Forgot Password functionality
- Restaurant notification system
- Admin dashboard with approval panel

## 🛠️ Tech Stack
- **Backend:** PHP (Core, no framework)
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Jquery, Bootstrap
- **Payment:** Razorpay
- **Server:** XAMPP 

## ⚙️ Setup Instructions

1. **Clone the repository**

```bash
git clone https://github.com/kanikachoudhary28/yummy_restaurant.git
```

2. **Import database**
   - Open phpMyAdmin
   - Create a new database
   - Import `config/database.sql`

3. **Configure database**
   - Copy `config/db.example.php` → `config/db.php`
   - Fill in your database credentials

4. **Run the project**
   - Place folder in `htdocs/` (XAMPP)
   - Open `http://localhost/yummy_restaurant`

## 📂 Project Structure

```
yummy_restaurant/
├── admin/              # Admin panel files
│   ├── dashboard.php
│   ├── restaurants.php
│   ├── approvals.php
│   └── add-restaurant.php
├── restaurant/         # Restaurant panel files
│   ├── dashboard.php
│   ├── menu.php
│   ├── add_food.php
│   ├── profile.php
│   └── notifications.php
├── user/               # User panel files
│   ├── home.php
│   ├── cart.php
│   ├── wishlist.php
│   ├── checkout.php
│   └── my_orders.php
├── includes/           # Common files
│   ├── header.php
│   ├── footer.php
│   └── navbar.php
├── assets/             # CSS, JS files
├── config/             # Database configuration
│   ├── db.example.php
│   └── database.sql
├── index.php           # Entry point
├── login.php
├── register.php
└── logout.php
```

## 👩‍💻 Developer
**Kanika**  
