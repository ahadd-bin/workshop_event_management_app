<?php
require_once __DIR__ . '/db.php';
try {
    $action=getAction();
    if($action==='list'){ $rows=$pdo->query('SELECT * FROM organizers ORDER BY organizer_id DESC')->fetchAll(); foreach($rows as &$r)$r['primaryId']=$r['organizer_id']; sendJson(true,$rows); }
    $input=getInput();
    if($action==='create'){ $s=$pdo->prepare('INSERT INTO organizers(name,email,phone) VALUES(:name,:email,:phone)'); $s->execute(['name'=>trim($input['name']),'email'=>trim($input['email']),'phone'=>trim($input['phone']??'')]); sendJson(true,['organizer_id'=>$pdo->lastInsertId()],'Organizer added successfully.'); }
    if($action==='update'){ $s=$pdo->prepare('UPDATE organizers SET name=:name,email=:email,phone=:phone WHERE organizer_id=:id'); $s->execute(['name'=>trim($input['name']),'email'=>trim($input['email']),'phone'=>trim($input['phone']??''),'id'=>(int)$input['id']]); sendJson(true,null,'Organizer updated successfully.'); }
    if($action==='delete'){ $s=$pdo->prepare('DELETE FROM organizers WHERE organizer_id=:id'); $s->execute(['id'=>(int)$input['id']]); sendJson(true,null,'Organizer deleted successfully.'); }
    sendJson(false,null,'Unknown organizers action.');
} catch(PDOException $e){ if($e->getCode()==='23000'){http_response_code(409);sendJson(false,null,'This organizer is linked to an event and cannot be deleted.');} http_response_code(500);sendJson(false,null,'Organizer operation failed.'); }
