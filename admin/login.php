<?php
require_once __DIR__.'/../config/constants.php';
if(!empty($_SESSION['admin_id']))cc_redirect('admin/index.php');
$error='';$username='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 cc_csrf();$username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');
 if(!cc_attempt('admin_attempt'))$error='Too many attempts. Try again in five minutes.';
 elseif($username!=='' && $password!=='' && ($user=cc_login($conn,'tbl_admin',$username,$password))){$_SESSION['admin_id']=$user['id'];$_SESSION['user']=$user['username'];unset($_SESSION['admin_attempt']);cc_redirect('admin/index.php');}
 else $error='Invalid username or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | ChipChaat</title><link rel="stylesheet" href="../css/admin.css"></head><body class="auth-page"><main class="auth-card"><div class="auth-brand">Chip<span>Chaat.</span></div><div class="kicker">STORE MANAGEMENT</div><h1>Welcome back</h1><p>Sign in to manage your store.</p><?php if($error): ?><div class="error" role="alert"><?=cc_escape($error)?></div><?php endif; ?><form method="post"><?=cc_field()?><label for="username">Username</label><input id="username" name="username" autocomplete="username" required value="<?=cc_escape($username)?>"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required><button class="btn-primary" type="submit">Sign in</button></form><a href="<?=SITEURL?>">← Back to storefront</a></main></body></html>
