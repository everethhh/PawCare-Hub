<?php
require __DIR__.'/bootstrap.php'; if(current_user()) redirect('dashboard.php');
$error=''; $identity='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf(); $identity=trim(post('identity')); $password=post('password');
    $q=db()->prepare('SELECT id,password_hash,status FROM users WHERE username=? OR email=? LIMIT 1'); $q->execute([$identity,$identity]); $u=$q->fetch();
    if(!$u || strlen($password)>72 || !password_verify($password,$u['password_hash'])) $error='Incorrect username, email or password.';
    elseif($u['status']==='pending') $error='Your account is pending administrator approval.';
    elseif($u['status']!=='approved') $error='Your account is disabled. Contact an administrator.';
    else { session_regenerate_id(true); $_SESSION['uid']=$u['id']; unset($_SESSION['csrf']); redirect('dashboard.php'); }
}
page_start('Sign in'); ?>
<section class="auth panel"><p class="eyebrow">WELCOME BACK</p><h1>Sign in</h1><p>Access your PawCare account.</p><?php if($error): ?><div class="notice error" role="alert"><?=e($error)?></div><?php endif; ?>
<form method="post" class="stack"><?=csrf_field()?>
<label>Username or email<input name="identity" required maxlength="191" autocomplete="username" value="<?=e($identity)?>"></label>
<label>Password<input id="login-password" type="password" name="password" required autocomplete="current-password" maxlength="72"></label><label class="check"><input type="checkbox" data-toggle="login-password"> Show password</label>
<button class="button" type="submit">Sign in</button></form><p>New to PawCare? <a href="register.php">Create an account</a></p></section>
<?php page_end(); ?>
