ZEINA'S COFFEESHOP -- CMPS246 Final Project
=======================================================



SETUP
1. Put the folder "zf_coffee" inside xampp/htdocs/   (so you have htdocs/zf_coffee/index.php)
2. Start Apache and MySQL in the XAMPP control panel
3. Open http://localhost/phpmyadmin > Import tab > choose sql/zf_coffee.sql > Go
4. Open http://localhost/zf_coffee/

TEST ACCOUNTS
- Admin: admin@zfcoffee.com / admin123
- User:  user@zfcoffee.com  / user123

TECHNOLOGIES
HTML, CSS, JavaScript (front-end) - PHP (back-end) - MySQL (database)

FILES
  index.php      home page: hero, newest desserts, category buttons
  menu.php       menu + categories + search (menu.php?cat=2 and menu.php?q=choc)
  contact.php    contact form (JavaScript + PHP validation, saved in the database)
  register.php   create an account (password is scrambled with password_hash)
  login.php      login (saves the user in the SESSION)
  logout.php     logout (destroys the session)
  order.php      order a dessert + see my orders (logged-in users only)
  admin.php      admin dashboard: add/edit/delete desserts, add/delete categories,
                 see users and contact messages (admins only)
  includes/      db.php (session + database connection), header.php, footer.php
  css/style.css  all the styling (responsive)
  js/validate.js form validation in the browser
  sql/           zf_coffee.sql: creates the database, the tables and sample data
  images/        placeholder images made for this project (original, no copyright)

DATABASE TABLES
  users, categories, desserts, orders, messages
  desserts.category_id -> categories.id     orders.user_id -> users.id
  orders.dessert_id -> desserts.id          users.email is UNIQUE


