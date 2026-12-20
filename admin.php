<?php
require 'config.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Admin access only.'); }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $name=trim($_POST['name']??'');$specialization=trim($_POST['specialization']??'');$qualification=trim($_POST['qualification']??'');
 $experience=max(0,(int)($_POST['experience_years']??0));$fee=max(0,(float)($_POST['consultation_fee']??0));$days=trim($_POST['available_days']??'');
 if($name===''||$specialization==='')$error='Doctor name and specialization are required.';
 else{$q=$pdo->prepare('INSERT INTO doctors(name,specialization,qualification,experience_years,consultation_fee,available_days) VALUES(?,?,?,?,?,?)');$q->execute([$name,$specialization,$qualification,$experience,$fee,$days]);header('Location: admin.php?added=1');exit;}
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin</title><link rel="stylesheet" href="assets/style.css"></head><body><header><a class="brand" href="index.php">E-Healthcare</a><nav><a href="doctors.php">Doctors</a><a href="appointments.php">Appointments</a><a href="logout.php">Logout</a></nav></header><main class="form-wrap"><h1>Admin · Add doctor</h1><?php if(isset($_GET['added'])): ?><p class="success">Doctor added.</p><?php endif; ?><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Doctor name</label><input name="name" required><label>Specialization</label><input name="specialization" required><label>Qualification</label><input name="qualification"><label>Experience (years)</label><input type="number" min="0" name="experience_years" value="0"><label>Consultation fee (INR)</label><input type="number" min="0" step="0.01" name="consultation_fee" value="0"><label>Available days</label><input name="available_days" placeholder="Monday-Friday"><button class="button">Add doctor</button></form></main></body></html>