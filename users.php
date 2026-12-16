<?php require __DIR__.'/bootstrap.php'; $u=require_user(true);
$filter=is_string($_GET['status']??null)?$_GET['status']:''; $search=is_string($_GET['q']??null)?trim($_GET['q']):'';
$sql='SELECT id,full_name,username,email,role,status,created_at FROM users WHERE 1=1'; $params=[];
if(in_array($filter,['pending','approved','disabled'],true)) { $sql.=' AND status=?'; $params[]=$filter; }
if($search!=='') { $sql.=' AND (full_name LIKE ? OR username LIKE ? OR email LIKE ?)'; $s='%'.$search.'%'; array_push($params,$s,$s,$s); }
$sql.=' ORDER BY created_at DESC,id DESC'; $q=db()->prepare($sql); $q->execute($params); $users=$q->fetchAll(); page_start('Manage users',$u); ?>
<section class="section"><p class="eyebrow">ADMINISTRATOR ONLY</p><h1>User management</h1><p>Approve pending registrations or manage existing accounts.</p></section>
<section class="panel"><form method="get" class="filters"><label>Search<input name="q" value="<?=e($search)?>" placeholder="Name, username or email"></label><label>Status<select name="status"><option value="">All statuses</option><?php foreach(['pending','approved','disabled'] as $st): ?><option value="<?=e($st)?>" <?=$filter===$st?'selected':''?>><?=e(ucfirst($st))?></option><?php endforeach; ?></select></label><button class="button" type="submit">Filter</button><a href="users.php">Reset</a></form>
<div class="table-scroll"><table><thead><tr><th>Name / username</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach($users as $row): ?><tr><td><strong><?=e($row['full_name'])?></strong><small><?=e($row['username'])?></small></td><td><?=e($row['email'])?></td><td><?=e(ucfirst($row['role']))?></td><td><span class="status <?=e($row['status'])?>"><?=e(ucfirst($row['status']))?></span></td><td><?php if($row['role']==='admin'): ?>Protected<?php else: ?><div class="actions">
<?php if($row['status']!=='approved'): ?><form method="post" action="user_action.php"><?=csrf_field()?><input type="hidden" name="id" value="<?=e($row['id'])?>"><input type="hidden" name="action" value="approve"><button class="button small" type="submit"><?=$row['status']==='disabled'?'Reactivate':'Approve'?></button></form><?php endif; ?>
<?php if($row['status']!=='disabled'): ?><form method="post" action="user_action.php" data-confirm="Disable this account?"><?=csrf_field()?><input type="hidden" name="id" value="<?=e($row['id'])?>"><input type="hidden" name="action" value="disable"><button class="outline small danger" type="submit">Disable</button></form><?php endif; ?></div><?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$users): ?><tr><td colspan="5">No matching accounts.</td></tr><?php endif; ?></tbody></table></div></section>
<?php page_end(); ?>
