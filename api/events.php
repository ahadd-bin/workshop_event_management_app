<?php
require_once __DIR__ . '/db.php';

function optionalInt($value) {
    return ($value === '' || $value === null) ? null : (int) $value;
}

function validOptionalDate($value) {
    if ($value === '' || $value === null) return true;
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

try {
    $action = getAction();
    if ($action === 'list') {
        $sql = 'SELECT e.*, o.name AS organizer_name, v.venue_name
                FROM events e
                LEFT JOIN organizers o ON o.organizer_id = e.organizer_id
                LEFT JOIN venues v ON v.venue_id = e.venue_id
                ORDER BY e.event_date DESC, e.event_id DESC';
        $rows = $pdo->query($sql)->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['event_id'];
        sendJson(true, $rows);
    }

    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $name = trim($input['event_name'] ?? '');
        $feeInput = $input['fee'] ?? '0';
        $capacityInput = $input['capacity'] ?? '';
        $eventDate = $input['event_date'] ?? '';
        if ($name === '') sendJson(false, null, 'Event name is required.');
        if (!is_numeric($feeInput) || (float) $feeInput < 0) sendJson(false, null, 'Fee must be a number that is zero or greater.');
        if ($capacityInput !== '' && (!filter_var($capacityInput, FILTER_VALIDATE_INT) || (int) $capacityInput < 1)) sendJson(false, null, 'Capacity must be a positive whole number.');
        if (!validOptionalDate($eventDate)) sendJson(false, null, 'Enter a valid event date.');

        $values = [
            'event_name' => $name,
            'event_type' => trim($input['event_type'] ?? '') ?: null,
            'description' => trim($input['description'] ?? '') ?: null,
            'event_date' => $eventDate ?: null,
            'fee' => (float) $feeInput,
            'capacity' => $capacityInput === '' ? null : (int) $capacityInput,
            'organizer_id' => optionalInt($input['organizer_id'] ?? null),
            'venue_id' => optionalInt($input['venue_id'] ?? null)
        ];

        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO events (event_name,event_type,description,event_date,fee,capacity,organizer_id,venue_id) VALUES (:event_name,:event_type,:description,:event_date,:fee,:capacity,:organizer_id,:venue_id)');
            $statement->execute($values);
            sendJson(true, ['event_id' => $pdo->lastInsertId()], 'Event added successfully.');
        }

        $id = (int) ($input['id'] ?? 0);
        if ($id < 1) sendJson(false, null, 'A valid event ID is required.');
        if ($values['capacity'] !== null) {
            $count = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id=:id AND status='Confirmed'");
            $count->execute(['id' => $id]);
            if ((int) $count->fetchColumn() > $values['capacity']) sendJson(false, null, 'Capacity cannot be lower than the number of confirmed registrations.');
        }
        $values['id'] = $id;
        $statement = $pdo->prepare('UPDATE events SET event_name=:event_name,event_type=:event_type,description=:description,event_date=:event_date,fee=:fee,capacity=:capacity,organizer_id=:organizer_id,venue_id=:venue_id WHERE event_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Event updated successfully.');
    }

    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM events WHERE event_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Event deleted successfully.');
    }
    sendJson(false, null, 'Unknown events action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'Cannot delete or modify this event because it is linked to other records.'); }
    http_response_code(500);
    sendJson(false, null, 'Event operation failed.');
}
