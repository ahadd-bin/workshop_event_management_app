<?php
require_once __DIR__ . '/db.php';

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

    if ($action === 'create') {
        $sql = 'INSERT INTO events (event_name,event_type,description,event_date,fee,capacity,organizer_id,venue_id)
                VALUES (:event_name,:event_type,:description,:event_date,:fee,:capacity,:organizer_id,:venue_id)';
        $statement = $pdo->prepare($sql);
        $statement->execute([
            'event_name' => trim($input['event_name'] ?? ''), 'event_type' => trim($input['event_type'] ?? ''),
            'description' => trim($input['description'] ?? ''), 'event_date' => $input['event_date'] ?: null,
            'fee' => $input['fee'] !== '' ? $input['fee'] : 0, 'capacity' => $input['capacity'] !== '' ? $input['capacity'] : null,
            'organizer_id' => $input['organizer_id'] !== '' ? $input['organizer_id'] : null,
            'venue_id' => $input['venue_id'] !== '' ? $input['venue_id'] : null
        ]);
        sendJson(true, ['event_id' => $pdo->lastInsertId()], 'Event added successfully.');
    }

    if ($action === 'update') {
        $sql = 'UPDATE events SET event_name=:event_name,event_type=:event_type,description=:description,
                event_date=:event_date,fee=:fee,capacity=:capacity,organizer_id=:organizer_id,venue_id=:venue_id
                WHERE event_id=:event_id';
        $statement = $pdo->prepare($sql);
        $statement->execute([
            'event_name' => trim($input['event_name'] ?? ''), 'event_type' => trim($input['event_type'] ?? ''),
            'description' => trim($input['description'] ?? ''), 'event_date' => $input['event_date'] ?: null,
            'fee' => $input['fee'] !== '' ? $input['fee'] : 0, 'capacity' => $input['capacity'] !== '' ? $input['capacity'] : null,
            'organizer_id' => $input['organizer_id'] !== '' ? $input['organizer_id'] : null,
            'venue_id' => $input['venue_id'] !== '' ? $input['venue_id'] : null, 'event_id' => (int) $input['id']
        ]);
        sendJson(true, null, 'Event updated successfully.');
    }

    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM events WHERE event_id=:event_id');
        $statement->execute(['event_id' => (int) $input['id']]);
        sendJson(true, null, 'Event deleted successfully.');
    }

    sendJson(false, null, 'Unknown events action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        http_response_code(409); sendJson(false, null, 'Cannot delete or modify this record because it is linked to other records.');
    }
    http_response_code(500); sendJson(false, null, 'Event operation failed.');
}
