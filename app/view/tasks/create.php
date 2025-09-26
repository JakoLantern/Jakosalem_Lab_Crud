<h1 class="mb-4">Add New Task</h1>

<form action="index.php?action=create" method="POST" class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">Task Title</label>
        <input type="text" class="form-control rounded-pill" id="title" name="title" placeholder="Enter task title" required>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-light rounded-pill"><i class="bi bi-check-circle me-1"></i>Add Task</button>
        <a href="index.php?action=tasks" class="btn btn-secondary rounded-pill ms-2">Cancel</a>
    </div>
</form>