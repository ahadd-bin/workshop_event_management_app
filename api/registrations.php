<?php
require_once __DIR__ . '/db.php';

try {
    $action = getAction();
    if ($action === 'list') {
        $sql = 'SELECT r.*, p.name AS participant_name, e.event_name
                FROM registrations r
                INNER JOIN participants p ON p.participant_id = r.participant_id
                INNER JOIN events e ON e.event_id = r.event_id
                ORDER BY r.registration_id DESC';
        $rows = $pdo->query($sql)->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['registration_id'];
        sendJson(true, $rows);
    }

    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $values = [
            'participant_id' => (int) ($input['participant_id'] ?? 0),
            'event_id' => (int) ($input['event_id'] ?? 0),
            'registration_date' => ($input['registration_date'] ?? '') ?: null,
            'status' => trim($input['status'] ?? 'Confirmed')
        ];
        if (!$values['participant_id'] || !$values['event_id']) sendJson(false, null, 'Choose a participant and event.');

        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO registrations (participant_id,event_id,registration_date,status) VALUES (:participant_id,:event_id,:registration_date,:status)');
            $statement->execute($values);
            sendJson(true, ['registration_id' => $pdo->lastInsertId()], 'Registration added successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        $statement = $pdo->prepare('UPDATE registrations SET participant_id=:participant_id,event_id=:event_id,registration_date=:registration_date,status=:status WHERE registration_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Registration updated successfully.');
    }

    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM registrations WHERE registration_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Registration deleted successfully.');
    }
    sendJson(false, null, 'Unknown registrations action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') {
        http_response_code(409);
        sendJson(false, null, 'Duplicate registration or linked records exist. Remove linked attendance, payment, and feedback first.');
    }
    http_response_code(500);
    sendJson(false, null, 'Registration operation failed.');
}
