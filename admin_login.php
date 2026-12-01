<?php
session_start();
if(isset($_SESSION['admin'])) { header('Location: admin.php'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
  $u=trim($_POST['username']??''); $p=$_POST['password']??'';
  // Demo credentials: admin / admin123. Change these before deployment.
  if($u==='admin' && $p==='admin123'){session_regenerate_id(true);$_SESSION['admin']=true;header('Location: admin.php');exit;}
  $error='Wrong username or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login - Dream Book Shop</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="admin.css"></head><body class="admin-body"><div class="login-card"><div class="logo">📚</div><h1>Admin Login</h1><p>Dream Book Shop management</p><?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?><form method="post"><label>Username<input name="username" required autofocus></label><label>Password<input name="password" type="password" required></label><button class="confirm-btn">Log in</button></form><small>Demo login: admin / admin123</small><a href="index.html">← Back to shop</a></div></body></html>
