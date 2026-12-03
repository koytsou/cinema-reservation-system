# Cinema Reservation System

A cinema website where visitors browse the movies now showing and coming soon, watch trailers, create an account and book seats on an interactive seat map. Administrators manage the movie listings from their own panel.

## Features

**Visitors and members**
- Movie pages with poster, description, category, rating and trailer (modal player)
- "Now showing" and "Coming soon" sections
- Registration and login
- Seat selection on a visual seat map (free, selected and reserved seats), with date and time
- Double-booking prevention: a seat can only be reserved once per screening

**Administrators**
- Role-based access: admin pages are only reachable by admin accounts
- Add and delete movies and upcoming releases, with image upload
- Create new admin accounts

**Security**
- All database queries use prepared statements (no SQL injection)
- Passwords hashed with bcrypt (`password_hash` / `password_verify`)
- Session ID regenerated on login

## Tech stack

PHP 8 · MySQL / MariaDB (MySQLi and PDO) · HTML5 · CSS3 · JavaScript · Bootstrap 3 · jQuery

## Project structure

```
├── main.php, Ταινιες.php, Προσεχως.php, Επικοινωνια.php   # Public pages
├── Movie.php, movies_shorlty.php                          # Movie detail pages + seat map
├── process_reservation.php                                # Booking logic
├── loginSite.php, registerSite.php, login.php, registration.php, destroy.php
├── admin.php, insert_*.php, delete_*.php, registerAdminSite.php, admin_registration.php
├── db_connection.php                                      # Database connection
├── database/schema.sql                                    # Database schema
├── Css/, Images/, trailer-modal.js
```

## Run locally

1. Install [XAMPP](https://www.apachefriends.org/) and clone this repo into `htdocs/`.
2. Run `database/schema.sql` in phpMyAdmin or the MySQL client.
3. Database settings default to `localhost` / `root` / no password / `cinema`. To change them, set `CINEMA_DB_HOST`, `CINEMA_DB_USER`, `CINEMA_DB_PASS` and `CINEMA_DB_NAME`.
4. Open `http://localhost/cinema-reservation-system/main.php` and register an account.
5. To make the first admin, update the role in the database:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
   ```

## Author

**Giorgos Koutsogiannopoulos** · [GitHub](https://github.com/koytsou)

University project · BSc (Hons) Computer Science, University of East London / Metropolitan College
