<?php
require __DIR__.'/bootstrap.php';
if(current_user()) redirect('dashboard.php');
$errors=[]; $name=$username=$email='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    check_csrf(); $name=trim(post('full_name')); $username=trim(post('username')); $email=strtolower(trim(post('email'))); $password=post('password');
    if(strlen($name)<2 || strlen($name)>100) $errors[]='Enter a name of 2–100 characters.';
    if(!preg_match('/^[a-zA-Z0-9_]{3,30}$/',$username)) $errors[]='Username must contain 3–30 letters, numbers or underscores.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>191) $errors[]='Enter a valid email address.';
    if(strlen($password)<8 || strlen($password)>72 || str_contains($password,"\0")) $errors[]='Password must contain 8–72 bytes and no null characters.';
    if($password!==post('confirm_password')) $errors[]='Passwords do not match.';
    if(!$errors) {
        try {
            $q=db()->prepare("INSERT INTO users(full_name,username,email,password_hash,role,status) VALUES(?,?,?,?,'user','pending')");
            $q->execute([$name,$username,$email,password_hash($password,PASSWORD_DEFAULT)]);
            flash('Registration successful! Please wait for administrator approval before signing in.'); redirect('login.php');
        } catch(PDOException $ex) { if($ex->getCode()==='23000') $errors[]='That username or email is already registered.'; else throw $ex; }
    }
}
page_start('Register'); ?>
<section class="auth panel"><p class="eyebrow">JOIN PAWCARE</p><h1>Create an account</h1><p>New accounts are reviewed by our administrator.</p>
<?php foreach($errors as $error): ?><div class="notice error" role="alert"><?=e($error)?></div><?php endforeach; ?>
<form method="post" class="stack"><?=csrf_field()?>
<label>Full name<input name="full_name" required maxlength="100" autocomplete="name" value="<?=e($name)?>"></label>
<label>Username<input name="username" required pattern="[A-Za-z0-9_]{3,30}" autocomplete="username" value="<?=e($username)?>"></label>
<label>Email<input type="email" name="email" required maxlength="191" autocomplete="email" value="<?=e($email)?>"></label>
<label>Password<input type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password"></label>
<label>Confirm password<input type="password" name="confirm_password" required minlength="8" maxlength="72" autocomplete="new-password"></label>
<button type="submit" class="button">Register</button></form><p>Already registered? <a href="login.php">Sign in</a></p></section>
<?php page_end(); ?>
