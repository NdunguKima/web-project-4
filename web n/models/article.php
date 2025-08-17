<?php

require_once __DIR__ . "/../Database.php";

class ArticleModel {
    private mysqli $conn;
    public function __construct() { $this->conn = (new Database())->getConnection(); }

    public function create(array $a): bool {
        $sql = "INSERT INTO articles (authorId, article_title, article_full_text, article_display, article_order)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssi", $a['authorId'], $a['article_title'], $a['article_full_text'], $a['article_display'], $a['article_order']);
        return $stmt->execute();
    }

    public function update(int $id, array $a): bool {
        $sql = "UPDATE articles SET article_title=?, article_full_text=?, article_display=?, article_order=? WHERE articleId=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $a['article_title'], $a['article_full_text'], $a['article_display'], $a['article_order'], $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM articles WHERE articleId = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function find(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT a.*, u.Full_Name FROM articles a JOIN users u ON a.authorId=u.userId WHERE articleId = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function byAuthor(int $authorId): array {
        $stmt = $this->conn->prepare("SELECT * FROM articles WHERE authorId = ? ORDER BY article_created_date DESC");
        $stmt->bind_param("i", $authorId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function latest(int $limit = 6): array {
        $stmt = $this->conn->prepare("SELECT a.*, u.Full_Name FROM articles a JOIN users u ON a.authorId=u.userId
                                      WHERE a.article_display='yes'
                                      ORDER BY a.article_created_date DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function all(): array {
        $res = $this->conn->query("SELECT a.*, u.Full_Name FROM articles a JOIN users u ON a.authorId=u.userId ORDER BY a.article_created_date DESC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}
