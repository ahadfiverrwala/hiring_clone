<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'candidate') {
  echo "<script>window.location.href='login.php';</script>"; exit;
}
$conn = getDBConnection();
$job_id = $_POST['job_id'];
$user_id = $_SESSION['user']['id'];
$res = $conn->query("SELECT resume FROM candidates WHERE user_id=$user_id");
$data = $res->fetch_assoc();
$resume = $data['resume'];

$already_applied = $conn->query("SELECT * FROM applications WHERE user_id=$user_id AND job_id=$job_id");
if ($already_applied->num_rows == 0) {
  $conn->query("INSERT INTO applications (user_id, job_id, resume) VALUES ($user_id, $job_id, '$resume')");
  echo "<script>alert('Application submitted!'); window.location.href='dashboard_candidate.php';</script>";
} else {
  echo "<script>alert('You already applied!'); window.location.href='dashboard_candidate.php';</script>";
}
?>
