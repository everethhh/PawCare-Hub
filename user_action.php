<?php
require __DIR__.'/bootstrap.php'; require_user(true);
if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('POST required.'); }
check_csrf(); $id=filter_var(post('id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]); $action=post('action');
if(!$id || !in_array($action,['approve','disable'],true)) { http_response_code(400); exit('Invalid action.'); }
$status=$action==='approve'?'approved':'disabled';
// The SQL itself prevents changes to any administrator account.
$q=db()->prepare("UPDATE users SET status=? WHERE id=? AND role='user' AND status<>?"); $q->execute([$status,$id,$status]);
flash($q->rowCount()?'Account status updated.':'No eligible account changed.', $q->rowCount()?'success':'error'); redirect('users.php');
