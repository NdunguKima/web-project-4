<?php
require_once "Database.php";

$db = new Database();
$conn = $db->getConnection();

$username = 'super';
$email = 'super@example.com';
$pass = password_hash('super123', PASSWORD_DEFAULT);





$stmt = $conn->prepare("INSERT INTO users (Full_Name, email, phone_Number, User_Name, Password, UserType, profile_Image, Address)
VALUES ('Main Super', ?, '0700000000', ?, ?, 'Super_User', NULL, 'HQ')");

$stmt->bind_param("sss", $email, $username, $pass);
if ($stmt->execute()) {
    echo "Seeded Super_User. Username: super  Password: super123";
} else {
    echo "Seed failed (maybe already exists): " . $conn->error;
}
