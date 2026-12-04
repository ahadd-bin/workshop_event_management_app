# Workshop & Event Management System

A complete, beginner-friendly workshop/event admin dashboard using plain HTML, CSS, vanilla JavaScript, PHP PDO, and MySQL/MariaDB. It uses the supplied `workshop_event_management` schema and sample records.

## Requirements
- XAMPP (Apache, MySQL/MariaDB, PHP 8 recommended)
- Browser with JavaScript enabled
- Optional: G++/MinGW for the C++ queue demo

## Install on XAMPP
1. Download the repository ZIP from GitHub (`Code` → `Download ZIP`) and extract it, or clone the repository.
2. Put the project folder in `C:\xampp\htdocs\workshop_event_management_app` (Windows) or your XAMPP `htdocs` directory.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin/`.
5. Import `workshop_event_management.sql` using the **Import** tab. This script creates the database and tables and inserts the supplied sample rows. **Importing drops/recreates the eight project tables**, so do not import over data you need to keep.
6. Verify `config.php`: host `127.0.0.1`, database `workshop_event_management`, username `root`, blank password are XAMPP defaults. Update if your local credentials differ.
7. Visit `http://localhost/workshop_event_management_app/`.

## Features
- Dashboard totals and paid amount statistics.
- Read/create/update/delete screens for events, participants, organizers, venues, registrations, attendance, payments, and feedback.
- Related organizer, venue, participant, event, and registration names shown with basic JOIN queries.
- Search for events, people, organizers, and venues.
- PDO prepared statements and understandable foreign-key/duplicate-registration errors.
- Responsive sidebar, data tables, forms, and notifications.
- `cpp/registration_queue.cpp`: independent fixed-size circular FIFO queue demonstration.

## Testing checklist
- Open each sidebar section and check that imported sample records load.
- Add a participant, edit their phone, search by name/email, then delete if not referenced.
- Add/edit an organizer and venue; create an event selecting them.
- Register a participant for an event. Try to register the same participant/event pair again: the existing unique key rejects duplicates.
- Add attendance, payment, and feedback for a registration; edit each and verify the table refreshes.
- Try deleting a referenced participant, event, venue, or registration. The app preserves foreign-key safety and reports that related records must be removed first.
- Check dashboard counts and the paid payments total after changes.

## C++ queue
From a terminal, compile and run (G++):

```sh
cd cpp
g++ -std=c++11 -Wall -Wextra registration_queue.cpp -o registration_queue
./registration_queue
```

On Windows, run `registration_queue.exe` after compilation. The bounded array queue supports enqueue, dequeue, display, front, empty, and full checks using FIFO order.

## Notes
- No framework, external API, authentication, or schema changes are required.
- This is a local university project. It is not hardened for public internet deployment; add authentication and CSRF protection before exposing it beyond localhost.
