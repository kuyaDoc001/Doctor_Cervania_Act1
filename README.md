## Library_System
*A Transaction Processing System Project*
---

## 📝 Description / Overview
The **Library Management System** is a **Transaction Processing System (TPS)** designed to efficiently handle daily library operations such as borrowing, returning, and managing books and user records. It ensures accurate, fast, and reliable processing of transactions, helping librarians and users manage the library’s resources effectively.

This project was developed as part of our **Midterm Examination** to demonstrate understanding of **Transaction Processing Systems** and using **LARAVEL**.

---

## 🎯 Objectives
- To design and implement a simple transaction processing system.  
- To automate the process of book borrowing and returning.  
- To maintain accurate records of library users and books.  
- To demonstrate understanding of database operations such as CRUD (Create, Read, Update, Delete).  
- To enhance programming and system development skills.

---

## ⚙️ Features / Functionality
- 📖 **Book Management:** Add, update, delete, and search books in the library.  
- 👤 **User Management:** Register, edit, and manage library users.  
- 🔄 **Borrowing & Returning:** Process book loans and returns with timestamps and status tracking.  
- 📋 **Transaction History:** View detailed logs of all borrowing and returning transactions.  
- 🔎 **Search & Filter:** Easily locate books or users using search filters.  
- 🧾 **Reports (optional):** Generate simple transaction or inventory reports.  

---

### Quickstart for this Library System

1. Copy env file and set MySQL credentials
```
cp .env.example .env
```
Edit `.env` and set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

2. Install dependencies and generate key
```
composer install
php artisan key:generate
```

3. Run migrations and serve
```
php artisan migrate
php artisan serve
```

Visit http://localhost:8000 to use the library system.
---

## 🚀 Usage

- Login or Register as an admin or librarian.

- Add Books using the “Add Book” form.

- Register Users who will borrow books.

- Borrow a Book by selecting a registered user and available book.

- Return a Book once the user has finished reading.

- View Transaction History to check records of borrowing and returning.

---

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
