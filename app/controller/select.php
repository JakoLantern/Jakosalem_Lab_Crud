<?php
require_once __DIR__ . '/../model/Task.php';

class SelectController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllTasks() {
        try {
            $student_id = $_SESSION['student_id'];
            $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE student_id = ? ORDER BY created_at DESC");
            $stmt->execute([$student_id]);

            $tasks = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $tasks[] = new Task($row['id'], $row['student_id'], $row['title'], $row['status'], $row['created_at']);
            }

            $title = 'Task List';
            $content = __DIR__ . '/../view/tasks/list.php';
            require __DIR__ . '/../view/layout.php';
        } catch (PDOException $e) {
            // Handle error, perhaps log or display
            echo "Error: " . $e->getMessage();
        }
    }

    public function findTask($id) {
        try {
            $student_id = $_SESSION['student_id'];
            $stmt = $this->pdo->prepare("SELECT * FROM tasks WHERE id=? AND student_id=?");
            $stmt->execute([$id, $student_id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                return new Task($row['id'], $row['student_id'], $row['title'], $row['status'], $row['created_at']);
            }
            return null;
        } catch (PDOException $e) {
            // Handle error
            return null;
        }
    }
}
