<?php

require_once __DIR__ . "/../Database.php";

class UserModel {
    private mysqli $conn;
    public function __construct() { $this->conn = (new Database())->getConnection(); }

    public function create(array $data): bool {
        $sql = "INSERT INTO users (Full_Name, email, phone_Number, User_Name, Password, UserType, profile_Image, Address)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $pass = password_hash($data['Password'], PASSWORD_DEFAULT);
        $stmt->bind_param(
            "ssssssss",
            $data['Full_Name'], $data['email'], $data['phone_Number'], $data['User_Name'],
            $pass, $data['UserType'], $data['profile_Image'], $data['Address']
        );
        return $stmt->execute();
    }

    public function all(?string $roleFilter = null): array {
        if ($roleFilter) {
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE UserType = ? ORDER BY userId DESC");
            $stmt->bind_param("s", $roleFilter);
        } else {
            $stmt = $this->conn->prepare("SELECT * FROM users ORDER BY userId DESC");
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function find(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE userId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function update(int $id, array $data): bool {
        $fields = "Full_Name=?, email=?, phone_Number=?, profile_Image=?, Address=?";
        $types = "sssss";
        $params = [
            $data['Full_Name'], $data['email'], $data['phone_Number'],
            $data['profile_Image'], $data['Address']
        ];
        if (!empty($data['Password'])) {
            $fields .= ", Password=?";
            $types  .= "s";
            $params[] = password_hash($data['Password'], PASSWORD_DEFAULT);
        }
        $sql = "UPDATE users SET $fields WHERE userId = ?";
        $types .= "i";
        $params[] = $id;

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE userId = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function findByUsername(string $username): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE User_Name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
}
