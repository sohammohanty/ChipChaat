<?php
require_once __DIR__.'/config/constants.php';
if(!empty($_SESSION['u_id']))cc_redirect('index.php');
$error='';$username='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 cc_csrf();$username=trim((string)($_POST['username']??''));$password=(string)($_POST['password']??'');
 if(!cc_attempt('customer_attempt'))$error='Too many attempts. Try again in five minutes.';
 elseif($username!=='' && $password!=='' && ($user=cc_login($conn,'users',$username,$password))){$_SESSION['loggedin']=true;$_SESSION['u_id']=$user['id'];$_SESSION['username']=$user['username'];unset($_SESSION['customer_attempt']);cc_redirect('index.php');}
 else $error='Invalid username or password.';
}
include __DIR__.'/partials-front/menu.php'; ?>
<section class="auth-shell"><div class="container"><span class="eyebrow">YOUR CHIPCHAAT ACCOUNT</span><h2>Welcome back!</h2><p>Sign in to order your favourites.</p><?php if(isset($_GET['registered'])): ?><div class="success">Account created. Please sign in.</div><?php endif; ?><?php if($error): ?><div class="error" role="alert"><?=e($error)?></div><?php endif; ?><form method="post"><?=cc_field()?><div class="form-group"><label for="username">Username</label><input class="form-control" id="username" name="username" autocomplete="username" required value="<?=e($username)?>"></div><div class="form-group"><label for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div><button class="btn btn-primary auth-submit">Sign in</button><p>New here? <a href="register.php">Create an account</a>.</p></form></div></section><?php include __DIR__.'/partials-front/footer.php'; ?>
