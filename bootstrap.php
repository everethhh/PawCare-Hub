<?php
require_once __DIR__ . '/db.php';
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
session_start();
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $page): never { header('Location: '.$page); exit; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf()).'">'; }
function check_csrf(): void {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals(csrf(), $_POST['csrf'])) { http_response_code(403); exit('Invalid request token. Return to the previous page and try again.'); }
}
function post(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function flash(string $message, string $kind='success'): void { $_SESSION['flash'] = [$message,$kind]; }
function show_flash(): void { if (isset($_SESSION['flash'])) { [$m,$k] = $_SESSION['flash']; unset($_SESSION['flash']); echo '<div role="status" class="notice '.e($k).'">'.e($m).'</div>'; } }
function current_user(): ?array {
    if (empty($_SESSION['uid'])) return null;
    // Read current role and status on each protected request, not only at login.
    $q = db()->prepare('SELECT id,full_name,username,email,role,status,created_at FROM users WHERE id=?');
    $q->execute([$_SESSION['uid']]); $u=$q->fetch();
    if (!$u || $u['status'] !== 'approved') {
        unset($_SESSION['uid']); session_regenerate_id(true); flash('Your account no longer has access. Contact an administrator.', 'error'); return null;
    }
    return $u;
}
function require_user(bool $admin=false): array {
    $u=current_user(); if (!$u) redirect('login.php');
    if ($admin && $u['role'] !== 'admin') { http_response_code(403); page_start('Access denied',$u); echo '<section class="panel"><h1>Access denied</h1><p>Only administrators can access user management.</p><a class="button" href="dashboard.php">Back to dashboard</a></section>'; page_end(); exit; }
    return $u;
}
function page_start(string $title, ?array $u=null): void { ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($title)?> | PawCare Hub</title><link rel="stylesheet" href="assets/style.css"><script src="assets/app.js" defer></script></head><body>
<header class="header"><nav class="nav"><a class="brand" href="index.php"><span class="brand-icon" aria-hidden="true">✦</span> PawCare<span>Hub</span></a><div class="links"><a href="index.php#services">Services</a><a href="products.php">Products</a><?php if($u): ?><a href="dashboard.php">Dashboard</a><?php if($u['role']==='admin'): ?><a href="users.php">Manage users</a><?php endif; ?><form action="logout.php" method="post"><?=csrf_field()?><button class="outline" type="submit">Sign out</button></form><?php else: ?><a href="login.php">Sign in</a><a class="button small" href="register.php">Register</a><?php endif; ?></div></nav></header>
<main class="wrap"><?php show_flash(); }
function page_end(): void { ?><footer><div class="wrap footer-inner"><strong>PawCare Hub</strong><span>Pet care made simple. · Academic demonstration website</span></div></footer></main></body></html><?php }
