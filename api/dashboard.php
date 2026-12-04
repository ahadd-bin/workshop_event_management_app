<?php
require_once __DIR__ . '/db.php';

try {
    $action = getAction();

    if ($action === 'stats') {
        $data = [
            'events' => (int) $pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(),
            'participants' => (int) $pdo->query('SELECT COUNT(*) FROM participants')->fetchColumn(),
            'registrations' => (int) $pdo->query('SELECT COUNT(*) FROM registrations')->fetchColumn(),
            'organizers' => (int) $pdo->query('SELECT COUNT(*) FROM organizers')->fetchColumn(),
            'venues' => (int) $pdo->query('SELECT COUNT(*) FROM venues')->fetchColumn(),
            'collected' => (float) $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='Paid'")->fetchColumn()
        ];
        sendJson(true, $data);
    }

    if ($action === 'recent') {
        $sql = 'SELECT e.event_name, e.event_type, e.event_date, v.venue_name
                FROM events e
                LEFT JOIN venues v ON v.venue_id = e.venue_id
                ORDER BY e.event_date DESC LIMIT 5';
        sendJson(true, $pdo->query($sql)->fetchAll());
    }

    sendJson(false, null, 'Unknown dashboard action.');
} catch (PDOException $error) {
    http_response_code(500);
    sendJson(false, null, 'Unable to load dashboard statistics.');
}
