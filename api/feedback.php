<?php
require_once __DIR__ . '/db.php';
try {
    $action = getAction();
    if ($action === 'list') {
        $sql = 'SELECT f.*, r.participant_id, r.event_id, p.name AS participant_name, e.event_name
                FROM feedback f
                INNER JOIN registrations r ON r.registration_id=f.registration_id
                INNER JOIN participants p ON p.participant_id=r.participant_id
                INNER JOIN events e ON e.event_id=r.event_id
                ORDER BY f.feedback_id DESC';
        $rows = $pdo->query($sql)->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['feedback_id'];
        sendJson(true, $rows);
    }
    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $rating = (int) ($input['rating'] ?? 0);
        $values = ['registration_id' => (int) ($input['registration_id'] ?? 0), 'rating' => $rating ?: null, 'comments' => trim($input['comments'] ?? '') ?: null];
        if (!$values['registration_id']) sendJson(false, null, 'Choose a registration.');
        if ($rating < 1 || $rating > 5) sendJson(false, null, 'Rating must be between 1 and 5.');
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO feedback (registration_id,rating,comments) VALUES (:registration_id,:rating,:comments)');
            $statement->execute($values);
            sendJson(true, ['feedback_id' => $pdo->lastInsertId()], 'Feedback added successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        $statement = $pdo->prepare('UPDATE feedback SET registration_id=:registration_id,rating=:rating,comments=:comments WHERE feedback_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Feedback updated successfully.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM feedback WHERE feedback_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Feedback deleted successfully.');
    }
    sendJson(false, null, 'Unknown feedback action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'This registration already has feedback.'); }
    http_response_code(500); sendJson(false, null, 'Feedback operation failed.');
}
