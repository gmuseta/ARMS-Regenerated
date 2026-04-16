<?php
require_once 'includes/helpers.php';
$username = 'admin';
$email = 'admin@arms.local';
$exists = scalar_query($conn, "SELECT COUNT(*) FROM users WHERE username = ? OR email = ?", [$username, $email], 'ss');
if ($exists > 0) {
    echo "Administrator already exists.<br>Username: admin<br>Password: Admin@12345";
    exit;
}
$first_name = 'System';
$last_name = 'Administrator';
$phone = '0770000000';
$role = 'Administrator';
$password = password_hash('Admin@12345', PASSWORD_DEFAULT);
$status = 'approved';
$stmt = $conn->prepare("INSERT INTO users (first_name,last_name,username,email,phone,role,password,status,created_at) VALUES (?,?,?,?,?,?,?,?,NOW())");
$stmt->bind_param('ssssssss', $first_name, $last_name, $username, $email, $phone, $role, $password, $status);
if ($stmt->execute()) {
    echo "Administrator account created successfully.<br>Username: admin<br>Password: Admin@12345";
} else {
    echo "Failed to create administrator: " . $stmt->error;
}
$stmt->close();
?>