<h1 class="mb-4 mt-5 fw-bold">Task List</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-pill" role="alert">
        Operation completed successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-pill" role="alert">
        An error occurred. Please try again.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span></span>
    <a href="index.php?action=create-form" class="btn rounded-pill" style="background-color: var(--primary-teal); color: var(--white);"><i class="bi bi-plus me-1 text-white"></i>Add New Task</a>
</div>

<?php if (empty($tasks)): ?>
    <div class="alert alert-info rounded-pill text-center py-5">No tasks found.</div>
<?php else: ?>
    <div class="table-responsive p-3">
        <table class="table table-striped table-hover rounded-pill">
            <thead class="table-dark rounded-pill">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task->id) ?></td>
                        <td><?= htmlspecialchars($task->title) ?></td>
                        <td>
                            <span class="badge bg-<?= $task->status == 'completed' ? 'info' : 'warning' ?> rounded-pill">
                                <?= htmlspecialchars($task->status) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($task->created_at) ?></td>
                        <td>
                            <a href="index.php?action=edit-form&id=<?= $task->id ?>" class="btn btn-sm rounded-pill me-1 edit-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="index.php?action=delete&id=<?= $task->id ?>" class="btn btn-sm rounded-pill delete-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this task?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>