<?php
// Temporary script to set proper password hashes for test accounts
$conn = new mysqli('localhost', 'root', '', 'event_booking');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$adminHash = password_hash('Admin@123', PASSWORD_DEFAULT);
$userHash = password_hash('User@123', PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");

$id = 1;
$stmt->bind_param('si', $adminHash, $id);
$stmt->execute();
echo "Admin password updated.\n";

$id = 2;
$stmt->bind_param('si', $userHash, $id);
$stmt->execute();
echo "User john@example.com password updated.\n";

$id = 3;
$stmt->bind_param('si', $userHash, $id);
$stmt->execute();
echo "User jane@example.com password updated.\n";

$stmt->close();
$conn->close();
echo "All passwords fixed!\n";
