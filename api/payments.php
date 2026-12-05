<?php
require_once __DIR__ . '/db.php';
try {
    $action = getAction();
    if ($action === 'list') {
        $sql = 'SELECT pay.*, r.participant_id, r.event_id, p.name AS participant_name, e.event_name
                FROM payments pay
                INNER JOIN registrations r ON r.registration_id=pay.registration_id
                INNER JOIN participants p ON p.participant_id=r.participant_id
                INNER JOIN events e ON e.event_id=r.event_id
                ORDER BY pay.payment_id DESC';
        $rows = $pdo->query($sql)->fetchAll();
        foreach ($rows as &$row) $row['primaryId'] = (int) $row['payment_id'];
        sendJson(true, $rows);
    }
    $input = getInput();
    if ($action === 'create' || $action === 'update') {
        $amountInput = $input['amount'] ?? '';
        if ($amountInput === '' || !is_numeric($amountInput) || (float) $amountInput < 0) sendJson(false, null, 'Payment amount must be a number that is zero or greater.');
        $values = [
            'registration_id' => (int) ($input['registration_id'] ?? 0),
            'amount' => (float) $amountInput,
            'payment_method' => trim($input['payment_method'] ?? '') ?: null,
            'payment_status' => trim($input['payment_status'] ?? 'Pending') ?: null,
            'payment_date' => ($input['payment_date'] ?? '') ?: null
        ];
        if (!$values['registration_id']) sendJson(false, null, 'Choose a registration.');
        if ($action === 'create') {
            $statement = $pdo->prepare('INSERT INTO payments (registration_id,amount,payment_method,payment_status,payment_date) VALUES (:registration_id,:amount,:payment_method,:payment_status,:payment_date)');
            $statement->execute($values);
            sendJson(true, ['payment_id' => $pdo->lastInsertId()], 'Payment recorded successfully.');
        }
        $values['id'] = (int) ($input['id'] ?? 0);
        if ($values['id'] < 1) sendJson(false, null, 'A valid payment ID is required.');
        $statement = $pdo->prepare('UPDATE payments SET registration_id=:registration_id,amount=:amount,payment_method=:payment_method,payment_status=:payment_status,payment_date=:payment_date WHERE payment_id=:id');
        $statement->execute($values);
        sendJson(true, null, 'Payment updated successfully.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM payments WHERE payment_id=:id');
        $statement->execute(['id' => (int) ($input['id'] ?? 0)]);
        sendJson(true, null, 'Payment deleted successfully.');
    }
    sendJson(false, null, 'Unknown payments action.');
} catch (PDOException $error) {
    if ($error->getCode() === '23000') { http_response_code(409); sendJson(false, null, 'This registration already has a payment record.'); }
    http_response_code(500); sendJson(false, null, 'Payment operation failed.');
}
