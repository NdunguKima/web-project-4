<?php

session_start();

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}
function require_login(): void {
    if (!is_logged_in()) {
        header("Location: index.php");
        exit();
    }
}
function require_role(array $allowed): void {
    require_login();
    $u = current_user();
    if (!$u || !in_array($u['UserType'], $allowed, true)) {
        header("HTTP/1.1 403 Forbidden");
        echo "<p>403: Forbidden</p><p><a href='index.php'>Back</a></p>";
        exit();
    }
}
function refresh_session_user(mysqli $conn, int $userId): void {
    $stmt = $conn->prepare("SELECT * FROM users WHERE userId = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $_SESSION['user'] = $stmt->get_result()->fetch_assoc();
}
