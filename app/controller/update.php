<?php
require_once __DIR__ . '/../model/Task.php';
require_once __DIR__ . '/select.php';

class UpdateController {
    private $pdo;
    private $selectCtrl;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->selectCtrl = new SelectController($pdo);
    }

    public function showForm($id) {
        $task = $this->selectCtrl->findTask($id);
        $title = 'Edit Task';
        $content = __DIR__ . '/../view/tasks/edit.php';
        require __DIR__ . '/../view/layout.php';
    }

    public function update($id, $title, $status) {
        $title = trim($title);
        if (empty($title)) {
            return false;
        }
        // Check if there are changes
        $currentTask = $this->selectCtrl->findTask($id);
        if (!$currentTask || ($currentTask->title === $title && $currentTask->status === $status)) {
            return true; // No changes or task not found, consider as success
        }
        try {
            $stmt = $this->pdo->prepare("UPDATE tasks SET title=?, status=? WHERE id=? AND student_id=?");
            $student_id = $_SESSION['student_id'];
            $stmt->execute([$title, $status, $id, $student_id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
