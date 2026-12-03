# Cinema Reservation System

![PHP](https://img.shields.io/badge/PHP-8-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-jQuery-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/Status-Academic%20Project-4c1?style=for-the-badge)

A cinema website where visitors browse the movies now showing and coming soon, watch trailers, create an account and book seats on an interactive seat map. Administrators manage the listings from their own panel.

---

## ✨ Features

**Visitors and members**
- 🎬 Movie pages with poster, description, category, rating and trailer (modal player)
- 📅 "Now showing" and "Coming soon" sections
- 👤 Registration and login
- 💺 Interactive seat map (free, selected and reserved seats) with date and time
- 🚫 Double-booking prevention: a seat can only be reserved once per screening

**Administrators**
- 🛡 Role-based access: admin pages are reachable only by admin accounts
- ➕ Add and delete movies and upcoming releases, with image upload
- 👥 Create new admin accounts

---

## 🛠 Tech Stack

| Technology | Role |
|---|---|
| PHP 8 | Server-side pages and booking logic |
| MySQLi and PDO (prepared statements) | Database access |
| MySQL / MariaDB | Users, movies, reservations |
| HTML5, CSS3, JavaScript, jQuery | UI, seat map, trailer modal |
| Bootstrap 3 | Responsive layout |

---

## 🏛 How It Works

```
Visitor ──▶ main.php / Ταινιες.php ──▶ Movie.php (details + seat map)
                                            │
                                            ▼
                              process_reservation.php ──▶ reservations table
                              (checks the seat is still free)

Admin ──▶ admin.php ──▶ insert_* / delete_* ──▶ movies, shortly tables
```

---

## 🔐 Security

- All database queries use **prepared statements** (no SQL injection)
- Passwords hashed with **bcrypt** (`password_hash` / `password_verify`)
- Session ID regenerated on login
- Every admin page and action checks the user's role on the server

---

## 🗄 Database

Defined in [`database/schema.sql`](database/schema.sql):

| Table | Purpose |
|---|---|
| `users` | Members and admins (`role` column) |
| `movies` | Movies now showing (poster and rating stored as images) |
| `shortly` | Upcoming releases |
| `reservations` | Seat bookings, unique per movie, date, time and seat |

---

## 📁 Project Structure

```
├── main.php, Ταινιες.php, Προσεχως.php, Επικοινωνια.php   # Public pages
├── Movie.php, movies_shorlty.php                          # Movie details + seat map
├── process_reservation.php                                # Booking logic
├── loginSite.php, registerSite.php, login.php, registration.php, destroy.php
├── admin.php, insert_*.php, delete_*.php                  # Admin panel
├── registerAdminSite.php, admin_registration.php          # Admin accounts
├── db_connection.php                                      # Database connection
├── database/schema.sql
└── Css/, Images/, trailer-modal.js
```

---

## 🚀 Run Locally

1. Install [XAMPP](https://www.apachefriends.org/) and clone this repo into `htdocs/`.
2. Run `database/schema.sql` in phpMyAdmin or the MySQL client.
3. The database settings default to `localhost` / `root` / no password / `cinema`. To change them, set `CINEMA_DB_HOST`, `CINEMA_DB_USER`, `CINEMA_DB_PASS` and `CINEMA_DB_NAME`.
4. Open `http://localhost/cinema-reservation-system/main.php` and register an account.
5. Make the first admin in the database:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
   ```

---

## 🔭 Future Improvements

- Online payment for tickets
- E-mail confirmation with a QR ticket
- Store poster images as files instead of database BLOBs

## 🎓 Academic Context

University project, BSc (Hons) Computer Science, University of East London / Metropolitan College.

## 👤 Author

**Giorgos Koutsogiannopoulos** · [GitHub](https://github.com/koytsou) · [LinkedIn](https://www.linkedin.com/in/giorgoskoytso)
