<?php
session_start();

// ===== SERVER-SIDE VALIDATION =====
if (!isset($_POST['username']) || !isset($_POST['weight']) || !isset($_POST['height'])) {
    die("Error: Form not submitted properly.");
}

$name = trim($_POST['username']);
$weight = $_POST['weight'];
$height = $_POST['height'];

if (empty($name) || empty($weight) || empty($height)) {
    die("Error: All fields are required.");
}

if (!is_numeric($weight) || !is_numeric($height) || $weight <= 0 || $height <= 0) {
    die("Error: Invalid input values.");
}

// ===== BMI CALCULATION =====
$height_m = $height / 100;
$bmi = round($weight / ($height_m * $height_m), 2);

// ===== STORE IN SESSION =====
$_SESSION['username'] = $name;
$_SESSION['bmi'] = $bmi;

if ($bmi < 18.5) {
    $status = "Underweight";
} elseif ($bmi < 24.9) {
    $status = "Normal weight";
} elseif ($bmi < 29.9) {
    $status = "Overweight";
} else {
    $status = "Obese";
}

$_SESSION['status'] = $status;

// ===== REDIRECT BEFORE ANY OUTPUT =====
header("Location: result.php");
exit();
?>
