<?php
require_once __DIR__ . '/db.php';
try {
    $action = getAction();
    if ($action === 'list') {
        $rows = $pdo->query('SELECT * FROM participants ORDER BY participant_id DESC')->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['participant_id'];
        sendJson(true, $rows);
    }

    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        if ($name === '') sendJson(false, null, 'Participant name is required.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendJson(false, null, 'Enter a valid participant email address.');
        $values = ['name' => $name, 'email' => $email, 'phone' => trim($input['phone'] ?? '') ?: null];
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO participants(name,email,phone) VALUES(:name,:email,:phone)');
            $statement->execute($values);
            sendJson(true, ['participant_id' => $pdo->lastInsertId()], 'Participant added successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        if ($values['id'] < 1) sendJson(false, null, 'A valid participant ID is required.');
        $statement = $pdo->prepare('UPDATE participants SET name=:name,email=:email,phone=:phone WHERE participant_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Participant updated successfully.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM participants WHERE participant_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Participant deleted successfully.');
    }
    sendJson(false, null, 'Unknown participants action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'This participant is linked to a registration and cannot be deleted.'); }
    http_response_code(500); sendJson(false, null, 'Participant operation failed.');
}
