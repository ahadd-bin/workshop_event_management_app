<?php
require_once __DIR__ . '/db.php';
try {
    $action = getAction();
    if ($action === 'list') {
        $rows = $pdo->query('SELECT * FROM organizers ORDER BY organizer_id DESC')->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['organizer_id'];
        sendJson(true, $rows);
    }

    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        if ($name === '') sendJson(false, null, 'Organizer name is required.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendJson(false, null, 'Enter a valid organizer email address.');
        $values = ['name' => $name, 'email' => $email, 'phone' => trim($input['phone'] ?? '') ?: null];
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO organizers(name,email,phone) VALUES(:name,:email,:phone)');
            $statement->execute($values);
            sendJson(true, ['organizer_id' => $pdo->lastInsertId()], 'Organizer added successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        if ($values['id'] < 1) sendJson(false, null, 'A valid organizer ID is required.');
        $statement = $pdo->prepare('UPDATE organizers SET name=:name,email=:email,phone=:phone WHERE organizer_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Organizer updated successfully.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM organizers WHERE organizer_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Organizer deleted successfully.');
    }
    sendJson(false, null, 'Unknown organizers action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'This organizer is linked to an event and cannot be deleted.'); }
    http_response_code(500); sendJson(false, null, 'Organizer operation failed.');
}
