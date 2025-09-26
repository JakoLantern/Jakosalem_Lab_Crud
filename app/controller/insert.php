<?php
require_once __DIR__ . '/../model/Task.php';

class InsertController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function showForm() {
        $title = 'Add New Task';
        $content = __DIR__ . '/../view/tasks/create.php';
        require __DIR__ . '/../view/layout.php';
    }

    public function insert($title) {
        $title = trim($title);
        if (empty($title)) {
            return false;
        }
        try {
            $student_id = $_SESSION['student_id'];
            $stmt = $this->pdo->prepare("INSERT INTO tasks (student_id, title) VALUES (?, ?)");
            $stmt->execute([$student_id, $title]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
