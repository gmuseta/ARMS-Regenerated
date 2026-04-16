<?php
session_start();
require_once 'includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$role = trim($_POST['role'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($first_name === '' || $last_name === '' || $username === '' || $email === '' || $phone === '' || $role === '' || $password === '' || $confirm === '') {
    set_flash('All fields are required.', 'error');
    header('Location: register.php'); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('Please enter a valid email address.', 'error');
    header('Location: register.php'); exit;
}
if ($password !== $confirm) {
    set_flash('Passwords do not match.', 'error');
    header('Location: register.php'); exit;
}
if (!is_strong_password($password)) {
    set_flash('Password must be 8-20 characters and include uppercase, lowercase, number, and special character.', 'error');
    header('Location: register.php'); exit;
}
$exists = scalar_query($conn, "SELECT COUNT(*) FROM users WHERE username = ? OR email = ?", [$username, $email], 'ss');
if ($exists > 0) {
    set_flash('Username or email already exists.', 'error');
    header('Location: register.php'); exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$status = 'pending';
$stmt = $conn->prepare("INSERT INTO users (first_name,last_name,username,email,phone,role,password,status,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
$stmt->bind_param('ssssssss', $first_name, $last_name, $username, $email, $phone, $role, $hash, $status);
if ($stmt->execute()) {
    set_flash('Registration successful. Await administrator approval.', 'success');
} else {
    set_flash('Registration failed: ' . $stmt->error, 'error');
}
$stmt->close();
header('Location: register.php');
exit;
?>