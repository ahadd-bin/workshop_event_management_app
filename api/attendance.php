<?php
require_once __DIR__ . '/db.php';
try {
    $action = getAction();
    if ($action === 'list') {
        $sql = 'SELECT a.*, r.participant_id, r.event_id, p.name AS participant_name, e.event_name
                FROM attendance a
                INNER JOIN registrations r ON r.registration_id=a.registration_id
                INNER JOIN participants p ON p.participant_id=r.participant_id
                INNER JOIN events e ON e.event_id=r.event_id
                ORDER BY a.attendance_id DESC';
        $rows = $pdo->query($sql)->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['attendance_id'];
        sendJson(true, $rows);
    }
    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $values = ['registration_id' => (int) ($input['registration_id'] ?? 0), 'attendance_status' => trim($input['attendance_status'] ?? 'Present')];
        if (!$values['registration_id']) sendJson(false, null, 'Choose a registration.');
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO attendance (registration_id,attendance_status) VALUES (:registration_id,:attendance_status)');
            $statement->execute($values);
            sendJson(true, ['attendance_id' => $pdo->lastInsertId()], 'Attendance added successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        $statement = $pdo->prepare('UPDATE attendance SET registration_id=:registration_id,attendance_status=:attendance_status WHERE attendance_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Attendance updated successfully.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM attendance WHERE attendance_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Attendance record deleted.');
    }
    sendJson(false, null, 'Unknown attendance action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'This registration already has an attendance record.'); }
    http_response_code(500); sendJson(false, null, 'Attendance operation failed.');
}
