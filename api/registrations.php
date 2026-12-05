<?php
require_once __DIR__ . '/db.php';

try {
    $action = getAction();
    if ($action === 'list') {
        $sql = 'SELECT r.*, p.name AS participant_name, e.event_name, e.event_date, e.capacity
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
        $participantId = (int) ($input['participant_id'] ?? 0);
        $eventId = (int) ($input['event_id'] ?? 0);
        $status = trim($input['status'] ?? 'Confirmed');
        $registrationDate = $input['registration_date'] ?? '';
        if ($participantId < 1 || $eventId < 1) sendJson(false, null, 'Choose a participant and event.');
        if ($status === '') sendJson(false, null, 'Registration status is required.');
        if ($registrationDate !== '') {
            $date = DateTime::createFromFormat('Y-m-d', $registrationDate);
            if (!$date || $date->format('Y-m-d') !== $registrationDate) sendJson(false, null, 'Enter a valid registration date.');
        }
        $id = (int) ($input['id'] ?? 0);

        // Lock the event row so simultaneous registrations cannot exceed capacity.
        $pdo->beginTransaction();
        $eventQuery = $pdo->prepare('SELECT capacity FROM events WHERE event_id=:event_id FOR UPDATE');
        $eventQuery->execute(['event_id' => $eventId]);
        $event = $eventQuery->fetch();
        if (!$event) { $pdo->rollBack(); sendJson(false, null, 'The selected event does not exist.'); }

        if ($status === 'Confirmed' && $event['capacity'] !== null) {
            $countSql = "SELECT COUNT(*) FROM registrations WHERE event_id=:event_id AND status='Confirmed'";
            if ($action === 'update') $countSql .= ' AND registration_id<>:id';
            $count = $pdo->prepare($countSql);
            $params = ['event_id' => $eventId];
            if ($action === 'update') $params['id'] = $id;
            $count->execute($params);
            if ((int) $count->fetchColumn() >= (int) $event['capacity']) {
                $pdo->rollBack();
                sendJson(false, null, 'This event is full. Increase its capacity or choose another event.');
            }
        }

        $values = ['participant_id' => $participantId, 'event_id' => $eventId, 'registration_date' => $registrationDate ?: null, 'status' => $status];
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO registrations (participant_id,event_id,registration_date,status) VALUES (:participant_id,:event_id,:registration_date,:status)');
            $statement->execute($values);
            $newId = $pdo->lastInsertId();
            $pdo->commit();
            sendJson(true, ['registration_id' => $newId], 'Registration added successfully.');
        }
        if ($id < 1) { $pdo->rollBack(); sendJson(false, null, 'A valid registration ID is required.'); }
        $values['id'] = $id;
        $statement = $pdo->prepare('UPDATE registrations SET participant_id=:participant_id,event_id=:event_id,registration_date=:registration_date,status=:status WHERE registration_id=:id');
        $statement->execute($values);
        $pdo->commit();
        sendJson(true, null, 'Registration updated successfully.');
    }

    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM registrations WHERE registration_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Registration deleted successfully.');
    }
    sendJson(false, null, 'Unknown registrations action.');
} catch (PDOException $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'Duplicate registration or linked records exist. Remove linked attendance, payment, and feedback first.'); }
    http_response_code(500); sendJson(false, null, 'Registration operation failed.');
} catch (Throwable $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500); sendJson(false, null, 'Registration operation failed.');
}
