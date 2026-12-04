# Workshop & Event Management System

EventSphere is a general-purpose event operations dashboard for independent organizers, companies, organizations, event agencies, and communities. Use it to manage workshops, seminars, conferences, training sessions, and other events. It is not limited to schools, colleges, or universities.

## Technology
- HTML5, CSS3, and vanilla JavaScript
- PHP with PDO prepared statements
- MySQL/MariaDB
- Optional standalone C++ FIFO registration waiting queue (`cpp/registration_queue.cpp`)

## Existing database and data safety
The application connects to the existing `workshop_event_management` database and uses its eight existing tables: `events`, `participants`, `organizers`, `venues`, `registrations`, `attendance`, `payments`, and `feedback`.

**Do not import `workshop_event_management.sql` over a database containing records you want to keep.** The supplied setup dump contains `DROP TABLE` statements and sample-data inserts. Importing it would remove/recreate tables and replace data. This application does not need a database reset or schema change: point `config.php` at your already imported database and keep using it.

## XAMPP setup
1. Put the project directory at `C:\xampp\htdocs\workshop_event_management_app`.
2. Start Apache and MySQL in XAMPP.
3. Set `config.php` to your database connection. Typical local XAMPP settings are host `127.0.0.1`, database `workshop_event_management`, username `root`, and a blank password.
4. Open `http://localhost/workshop_event_management_app/`.

## Modules
- Dashboard statistics and recent events
- Events: create, view, edit, delete, and search
- Participants, organizers, and venues: create, view, edit, delete, and search
- Registrations with participant/event names, duplicate protection, and status updates
- Attendance, payments, and feedback management
- Relationship-aware foreign key error messages

All records and relationships are read from and written to MySQL. The current interface is the administration dashboard; there is no login page or separate public attendee portal in this version. Adding authentication or attendee self-service requires additional functionality and, for accounts, a suitable user-account design.

## Test the app
1. Open each sidebar module and check that existing database records appear.
2. Add a test participant and edit their details.
3. Add an event and select an existing organizer and venue.
4. Register a participant for an event. A duplicate participant/event registration is rejected by the existing database unique key.
5. Add or update attendance, payment, and feedback for a registration.
6. Check the dashboard statistics, then remove test records only where no foreign-key-linked child records remain.

## C++ queue demo
From a terminal, compile and run with G++:

```sh
cd cpp
g++ -std=c++11 -Wall -Wextra registration_queue.cpp -o registration_queue
./registration_queue
```

The array-based circular queue demonstrates enqueue, dequeue, display, front, empty, and full operations using FIFO order.

## Local-project security note
This project is intended for local XAMPP demonstration. It has no administrator authentication or CSRF protection; do not expose it directly to the public internet without adding appropriate security controls.
