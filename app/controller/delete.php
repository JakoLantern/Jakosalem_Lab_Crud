<?php
require_once __DIR__ . '/../model/Task.php';

class DeleteController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function delete($id) {
        try {
            $student_id = $_SESSION['student_id'];
            $stmt = $this->pdo->prepare("DELETE FROM tasks WHERE id=? AND student_id=?");
            $stmt->execute([$id, $student_id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
