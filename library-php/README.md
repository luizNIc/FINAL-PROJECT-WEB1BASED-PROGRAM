# 📚 UMU Library Book Borrowing System (PHP Version)
**CSC 2202 — Web-based System Programming | Uganda Martyrs University**

---

## Tech Stack
| Layer    | Technology           |
|----------|----------------------|
| Frontend | HTML, CSS, JavaScript|
| Backend  | PHP 8               |
| Database | MySQL (via WAMP)     |
| Auth     | PHP Sessions + password_hash |

---

## Setup Instructions (WAMP)

### Step 1 — Make sure WAMP is running
- Open WAMP Server
- Wait for the icon to turn GREEN 🟢

### Step 2 — Copy project folder into WAMP www folder
Copy the entire `library-php` folder into:
```
C:\wamp64\www\
```
So the path becomes:
```
C:\wamp64\www\library-php\
```

### Step 3 — Import the database
1. Open your browser → go to `http://localhost/phpmyadmin`
2. Login: username `root`, password *(blank)*
3. Click **Import** tab at the top
4. Click **Choose File** → select `library_db.sql`
5. Scroll down → click **Import**
6. You should see ✅ Import successful

### Step 4 — Open the app
Go to:
```
http://localhost/library-php/
```

---

## Default Login
| Role    | Email             | Password |
|---------|-------------------|----------|
| Admin   | admin@umu.ac.ug   | password |
| Student | Register new      | —        |

---

## Project Structure
```
library-php/
├── index.html            ← Login page
├── register.html         ← Register page
├── books.html            ← Browse / manage books
├── borrowings.html       ← Borrowing history
├── library_db.sql        ← Database (import in phpMyAdmin)
├── css/
│   └── style.css         ← All styles
├── js/
│   └── shared.js         ← Shared JS (API calls, helpers)
├── config/
│   ├── db.php            ← MySQL connection
│   └── session.php       ← Session + auth helpers
└── api/
    ├── auth/index.php    ← Register, Login, Logout, Me
    ├── books/index.php   ← Books CRUD + Search
    └── borrowings/index.php ← Borrow & Return
```
