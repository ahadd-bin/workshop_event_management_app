<?php
require_once __DIR__ . '/db.php';
try {
    $action = getAction();
    if ($action === 'list') {
        $rows = $pdo->query('SELECT * FROM venues ORDER BY venue_id DESC')->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['venue_id'];
        sendJson(true, $rows);
    }

    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $name = trim($input['venue_name'] ?? '');
        $capacityInput = $input['capacity'] ?? '';
        if ($name === '') sendJson(false, null, 'Venue name is required.');
        if ($capacityInput !== '' && (!filter_var($capacityInput, FILTER_VALIDATE_INT) || (int) $capacityInput < 1)) sendJson(false, null, 'Venue capacity must be a positive whole number.');
        $values = ['venue_name' => $name, 'location' => trim($input['location'] ?? '') ?: null, 'capacity' => $capacityInput === '' ? null : (int) $capacityInput];
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO venues(venue_name,location,capacity) VALUES(:venue_name,:location,:capacity)');
            $statement->execute($values);
            sendJson(true, ['venue_id' => $pdo->lastInsertId()], 'Venue added successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        if ($values['id'] < 1) sendJson(false, null, 'A valid venue ID is required.');
        $statement = $pdo->prepare('UPDATE venues SET venue_name=:venue_name,location=:location,capacity=:capacity WHERE venue_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Venue updated successfully.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM venues WHERE venue_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Venue deleted successfully.');
    }
    sendJson(false, null, 'Unknown venues action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'This venue is linked to an event and cannot be deleted.'); }
    http_response_code(500); sendJson(false, null, 'Venue operation failed.');
}
