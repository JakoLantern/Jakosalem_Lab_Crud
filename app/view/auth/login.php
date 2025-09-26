<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Login</h1>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger rounded-pill">Invalid email or password.</div>
                    <?php endif; ?>
                    <form action="index.php?action=login" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control rounded-pill" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control rounded-pill" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn w-100 rounded-pill" style="background-color: var(--primary-teal); color: var(--white);">Login</button>
                    </form>
                    <p class="text-center mt-3">Don't have an account? <a href="index.php?action=register-form">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
