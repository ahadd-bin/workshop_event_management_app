<?php
require_once __DIR__ . '/db.php';
try {
    $action=getAction();
    if($action==='list'){ $rows=$pdo->query('SELECT * FROM participants ORDER BY participant_id DESC')->fetchAll(); foreach($rows as &$r)$r['primaryId']=$r['participant_id']; sendJson(true,$rows); }
    $input=getInput();
    if($action==='create'){ $s=$pdo->prepare('INSERT INTO participants(name,email,phone) VALUES(:name,:email,:phone)'); $s->execute(['name'=>trim($input['name']),'email'=>trim($input['email']),'phone'=>trim($input['phone']??'')]); sendJson(true,['participant_id'=>$pdo->lastInsertId()],'Participant added successfully.'); }
    if($action==='update'){ $s=$pdo->prepare('UPDATE participants SET name=:name,email=:email,phone=:phone WHERE participant_id=:id'); $s->execute(['name'=>trim($input['name']),'email'=>trim($input['email']),'phone'=>trim($input['phone']??''),'id'=>(int)$input['id']]); sendJson(true,null,'Participant updated successfully.'); }
    if($action==='delete'){ $s=$pdo->prepare('DELETE FROM participants WHERE participant_id=:id'); $s->execute(['id'=>(int)$input['id']]); sendJson(true,null,'Participant deleted successfully.'); }
    sendJson(false,null,'Unknown participants action.');
} catch(PDOException $e){ if($e->getCode()==='23000'){http_response_code(409);sendJson(false,null,'This participant is linked to a registration and cannot be deleted.');} http_response_code(500);sendJson(false,null,'Participant operation failed.'); }
