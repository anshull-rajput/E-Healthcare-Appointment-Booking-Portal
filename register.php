<?php
require 'config.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $password=$_POST['password']??'';
 if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) $error='Enter a name, valid email and password of at least 8 characters.';
 else {
  try { $q=$pdo->prepare('INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)'); $q->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]); header('Location: login.php?registered=1'); exit; }
  catch(PDOException $ex) { $error='This email may already be registered.'; }
 }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register</title><link rel="stylesheet" href="assets/style.css"></head><body><header><a class="brand" href="index.php">E-Healthcare</a><nav><a href="login.php">Login</a></nav></header><main class="form-wrap"><h1>Create patient account</h1><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Full name</label><input name="name" required maxlength="100"><label>Email</label><input type="email" name="email" required><label>Phone</label><input name="phone" maxlength="20"><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required><button class="button">Register</button></form></main></body></html>