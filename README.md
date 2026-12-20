# PURPLECART
## E-Commerce Web Application – Project Report

### 1. Project Overview
PurpleCart is a web-based e-commerce application developed using PHP and MySQL. It provides an online shopping platform where customers can register, log in, browse products, add items to their shopping cart, place orders and track their purchases.

The application also includes an administrative interface for managing products, customers and customer orders.

### 2. Project Objectives
- Develop a functional online shopping website.
- Implement secure user registration and login.
- Provide role-based access for administrators and customers.
- Enable product browsing, cart management and checkout.
- Store customer, product and order information in a MySQL database.
- Deploy the application online.

### 3. Technologies Used
- Frontend: HTML, CSS
- Backend: PHP
- Database: MySQL
- Database connectivity: MySQLi
- Local development environment: XAMPP
- Code editor: Visual Studio Code
- Database management: phpMyAdmin
- Version control: Git and GitHub
- Hosting: InfinityFree

### 4. Main Features

**Customer Module**
- User registration and login
- Customer dashboard
- Product catalogue
- Shopping cart
- Checkout with Cash on Delivery
- Order confirmation
- Order history and status tracking
- Logout

**Admin Module**
- Admin login and role-based access
- Admin dashboard with sales and order summaries
- Add, edit and delete products
- Customer management
- Order management
- Update order statuses

### 5. Database Design
The application uses a MySQL database containing four main tables:

1. **users** – Stores customer and administrator account details.
2. **products** – Stores product information, prices and stock.
3. **orders** – Stores customer orders, delivery details, payment method and order status.
4. **order_items** – Stores the products and quantities associated with each order.

### 6. Application Workflow
1. Customers register or log in.
2. Customers browse the available products.
3. Products are added to the shopping cart.
4. Customers proceed to checkout and enter delivery information.
5. The application saves the order and its items in the database.
6. Customers can view their order history and status.
7. Administrators manage products, customers and orders through the admin dashboard.

### 7. Testing
The application was tested locally using XAMPP and deployed to InfinityFree.

The following workflows were tested:
- Customer registration and login
- Admin login and dashboard access
- Product management
- Adding products to the cart
- Checkout and order placement
- Customer order history
- Admin order status updates
- Online PHP and database connectivity

### 8. Deployment Details
**Live Website:** https://purplecart.freedv.app/

**GitHub Repository:** https://github.com/reemarachael07/PurpleCart

The website is hosted on InfinityFree, with MySQL database integration.

### 9. Conclusion
PurpleCart demonstrates the development and deployment of a full-stack e-commerce application using PHP and MySQL. It provides essential online shopping functionality along with administrative tools for managing products, customers and orders.

The project helped develop practical skills in web development, database integration, authentication, session management, CRUD operations, testing and deployment.
