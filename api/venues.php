<?php
require_once __DIR__ . '/db.php';
try {
    $action=getAction();
    if($action==='list'){ $rows=$pdo->query('SELECT * FROM venues ORDER BY venue_id DESC')->fetchAll(); foreach($rows as &$r)$r['primaryId']=$r['venue_id']; sendJson(true,$rows); }
    $input=getInput();
    if($action==='create'){ $s=$pdo->prepare('INSERT INTO venues(venue_name,location,capacity) VALUES(:venue_name,:location,:capacity)'); $s->execute(['venue_name'=>trim($input['venue_name']),'location'=>trim($input['location']??''),'capacity'=>$input['capacity']!==''?$input['capacity']:null]); sendJson(true,['venue_id'=>$pdo->lastInsertId()],'Venue added successfully.'); }
    if($action==='update'){ $s=$pdo->prepare('UPDATE venues SET venue_name=:venue_name,location=:location,capacity=:capacity WHERE venue_id=:id'); $s->execute(['venue_name'=>trim($input['venue_name']),'location'=>trim($input['location']??''),'capacity'=>$input['capacity']!==''?$input['capacity']:null,'id'=>(int)$input['id']]); sendJson(true,null,'Venue updated successfully.'); }
    if($action==='delete'){ $s=$pdo->prepare('DELETE FROM venues WHERE venue_id=:id'); $s->execute(['id'=>(int)$input['id']]); sendJson(true,null,'Venue deleted successfully.'); }
    sendJson(false,null,'Unknown venues action.');
} catch(PDOException $e){ if($e->getCode()==='23000'){http_response_code(409);sendJson(false,null,'This venue is linked to an event and cannot be deleted.');} http_response_code(500);sendJson(false,null,'Venue operation failed.'); }
