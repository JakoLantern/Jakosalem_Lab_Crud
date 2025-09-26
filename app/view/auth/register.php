<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Register</h1>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger rounded-pill"><?php echo htmlspecialchars($_GET['error']); ?></div>
                    <?php endif; ?>
                    <form action="index.php?action=register" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control rounded-pill" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control rounded-pill" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn w-100 rounded-pill" style="background-color: var(--primary-teal); color: var(--white);">Register</button>
                    </form>
                    <p class="text-center mt-3">Already have an account? <a href="index.php?action=login-form">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
