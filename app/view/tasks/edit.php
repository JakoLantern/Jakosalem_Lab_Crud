<h1 class="mb-4">Edit Task</h1>
<?php if (!$task): ?>
    <div class="alert alert-warning rounded-pill">Task not found.</div>
    <a href="index.php?action=tasks" class="btn btn-secondary rounded-pill">Back to Task List</a>
<?php else: ?>
<form action="index.php?action=update" method="POST" class="row g-3">
    <input type="hidden" name="id" value="<?= htmlspecialchars($task->id) ?>">
    <div class="col-md-6">
        <label for="title" class="form-label">Task Title</label>
        <input type="text" class="form-control rounded-pill" id="title" name="title" value="<?= htmlspecialchars($task->title) ?>" placeholder="Task title" required>
    </div>
    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select class="form-select rounded-pill" id="status" name="status">
            <option value="pending" <?= $task->status == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="completed" <?= $task->status == 'completed' ? 'selected' : '' ?>>Completed</option>
        </select>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-light rounded-pill"><i class="bi bi-save me-1"></i>Update Task</button>
        <a href="index.php?action=tasks" class="btn btn-secondary rounded-pill ms-2">Cancel</a>
    </div>
</form>
<?php endif; ?>
