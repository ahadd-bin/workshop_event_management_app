# Workshop & Event Management System

General-purpose management dashboard for workshops, seminars, conferences, training sessions, and other events. Built with HTML, CSS, vanilla JavaScript, PHP/PDO, and MySQL/MariaDB.

## Existing database safety
The app connects to the existing `workshop_event_management` database and its eight tables. It does not reset the database. The setup SQL now uses `CREATE TABLE IF NOT EXISTS` and `INSERT IGNORE`; it contains no DROP/TRUNCATE statements. Re-importing it will not delete or overwrite existing records. Existing tables are not migrated or modified by this script.

## XAMPP
1. Place the project in `C:\xampp\htdocs\workshop_event_management_app`.
2. Start Apache and MySQL.
3. Set connection values through environment variables if needed. Standard local defaults are `127.0.0.1`, database `workshop_event_management`, username `root`, blank password. You may create an untracked `config.local.php` for local-only overrides; never commit real passwords.
4. Open `http://localhost/workshop_event_management_app/`.
5. Do not import the setup SQL over production data. It is intended for initial setup and is idempotent, but existing schema differences still require manual review.

## Modules
Dashboard; events; participants; organizers; venues; registrations; attendance; payments; feedback. PHP APIs use PDO prepared statements and validate names, email addresses, event capacity, dates, and non-negative payment amounts. Registration capacity checks lock the selected event row during writes. Foreign keys and unique constraints remain authoritative.

## Security
This project is a local XAMPP demo. There is no administrator login or CSRF protection. Do not host it publicly as-is; add authenticated sessions and CSRF defenses before any public deployment.

## C++ queue
`cpp/registration_queue.cpp` is a standalone educational FIFO queue demo. It is not connected to the website or MySQL.

```sh
cd cpp
g++ -std=c++11 -Wall -Wextra registration_queue.cpp -o registration_queue
./registration_queue
```
