<?php
require 'config.php'; require_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: appointments.php');exit;}
verify_csrf();
$q=$pdo->prepare("UPDATE appointments SET status='Cancelled' WHERE id=? AND user_id=? AND status='Booked' AND appointment_date>=CURDATE()");
$q->execute([(int)($_POST['appointment_id']??0),$_SESSION['user_id']]);
header('Location: appointments.php?cancelled=1');exit;
?>