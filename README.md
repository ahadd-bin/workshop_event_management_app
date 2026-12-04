# Workshop & Event Management System

This is a general-purpose event operations dashboard for independent organizers, companies, organizations, event agencies, and communities. It can be used to manage workshops, seminars, conferences, training sessions, and other events.

## Technology
- HTML5, CSS3, and vanilla JavaScript
- PHP with PDO prepared statements
- MySQL/MariaDB
- Optional standalone C++ FIFO registration waiting queue (`cpp/registration_queue.cpp`)

## Existing database and data safety
The application connects to the existing `workshop_event_management` database and uses its eight existing tables: `events`, `participants`, `organizers`, `venues`, `registrations`, `attendance`, `payments`, and `feedback`.

Do not import or run a database reset script over a database containing records you want to keep. The application code does not create or recreate the existing tables and does not delete existing records.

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

## Test the app
1. Open each sidebar module and check that existing database records appear.
2. Add a test participant and edit their details.
3. Add an event and select an existing organizer and venue.
4. Register a participant for an event. Duplicate participant/event registrations are rejected by the existing database unique key.
5. Add or update attendance, payment, and feedback for a registration.

## C++ queue demo
```sh
cd cpp
g++ -std=c++11 -Wall -Wextra registration_queue.cpp -o registration_queue
./registration_queue
```

## Local-project security note
This project is intended for local XAMPP demonstration. It has no administrator authentication or CSRF protection; do not expose it directly to the public internet without appropriate security controls.
