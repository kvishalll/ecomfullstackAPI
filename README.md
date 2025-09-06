# 🛒 E-Commerce Website (Laravel + API Integration)

A fully functional eCommerce website built using **Laravel Framework** following the **MVC architecture**.  
The project supports **user authentication, product management, cart system, and order handling**, integrated with **RESTful APIs** for seamless communication between frontend and backend.

---

## 🚀 Features

### 👤 Authentication & User Management
- User registration & login  
- Secure password hashing  
- Role-based access (Admin / Customer)  

### 🛍️ Product Management
- Add, update, delete, and view products  
- Product categorization and filtering  
- Dynamic product details page  

### 🛒 Shopping Cart & Orders
- Add/remove items from the cart  
- Checkout process with order summary  
- Order history and tracking  

### 🌐 API Integration
- RESTful APIs for product listing, cart, and orders  
- Secure API authentication  
- JSON responses for frontend consumption  

---

## 🛠️ Tech Stack

- **Backend:** PHP (Laravel Framework)  
- **Frontend:** Blade, HTML5, CSS3, JavaScript (React.js optional)  
- **Database:** MySQL  
- **APIs:** RESTful APIs integrated with frontend  
- **Authentication:** Laravel Auth / JWT  
- **Other Tools:** Composer, Artisan CLI, Git  

---

## 📡 API Endpoints

### Auth
- `POST /api/register` → Register new user  
- `POST /api/login` → Login user  

### Products
- `GET /api/products` → Fetch all products  
- `GET /api/products/{id}` → Fetch product details  
- `POST /api/products` → Add product (Admin only)  
- `PUT /api/products/{id}` → Update product  
- `DELETE /api/products/{id}` → Delete product  

### Cart & Orders
- `POST /api/cart/add/{id}` → Add product to cart  
- `DELETE /api/cart/remove/{id}` → Remove product from cart  
- `POST /api/orders` → Place order  
- `GET /api/orders` → Get user orders  

---
