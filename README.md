# Workshop & Event Management System

A beginner-friendly PHP/MySQL application for a university workshop and event administration project.

## Requirements

- XAMPP with Apache and MySQL/MariaDB
- PHP 8+
- Modern web browser
- Optional C++ compiler (G++, MinGW, or Visual Studio)

## Installation

1. Copy this `workshop_event_management_app` folder into `C:\xampp\htdocs\`.
2. In phpMyAdmin, create/import the database `workshop_event_management` using `workshop_event_management.sql`.
3. Open `config.php` if needed. XAMPP defaults are:
   - Host: `127.0.0.1`
   - Database: `workshop_event_management`
   - Username: `root`
   - Password: blank
4. Start Apache and MySQL in XAMPP.
5. Open `http://localhost/workshop_event_management_app/`.

## Database

The application uses the existing eight tables and relationships without changing the schema:

- `events`
- `participants`
- `organizers`
- `venues`
- `registrations`
- `attendance`
- `payments`
- `feedback`

Prepared PDO statements are used for all insert, update, and delete operations.

## Testing

Use the sidebar to test all modules. The system prevents duplicate participant/event registrations. Child-record foreign-key restrictions are handled and explained through notifications. Delete a dependent attendance, payment, or feedback record before deleting its registration, and remove dependent registrations before deleting a participant or event.

## C++ Queue Module

Compile and run:

```bat
cd cpp
g++ registration_queue.cpp -o registration_queue.exe
registration_queue.exe
```

The module demonstrates an array-based FIFO waiting queue.
