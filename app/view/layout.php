<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Task Manager'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style>
        .poppins-thin { font-family: "Poppins", sans-serif; font-weight: 100; font-style: normal; }
        .poppins-extralight { font-family: "Poppins", sans-serif; font-weight: 200; font-style: normal; }
        .poppins-light { font-family: "Poppins", sans-serif; font-weight: 300; font-style: normal; }
        .poppins-regular { font-family: "Poppins", sans-serif; font-weight: 400; font-style: normal; }
        .poppins-medium { font-family: "Poppins", sans-serif; font-weight: 500; font-style: normal; }
        .poppins-semibold { font-family: "Poppins", sans-serif; font-weight: 600; font-style: normal; }
        .poppins-bold { font-family: "Poppins", sans-serif; font-weight: 700; font-style: normal; }
        .poppins-extrabold { font-family: "Poppins", sans-serif; font-weight: 800; font-style: normal; }
        .poppins-black { font-family: "Poppins", sans-serif; font-weight: 900; font-style: normal; }
        .poppins-thin-italic { font-family: "Poppins", sans-serif; font-weight: 100; font-style: italic; }
        .poppins-extralight-italic { font-family: "Poppins", sans-serif; font-weight: 200; font-style: italic; }
        .poppins-light-italic { font-family: "Poppins", sans-serif; font-weight: 300; font-style: italic; }
        .poppins-regular-italic { font-family: "Poppins", sans-serif; font-weight: 400; font-style: italic; }
        .poppins-medium-italic { font-family: "Poppins", sans-serif; font-weight: 500; font-style: italic; }
        .poppins-semibold-italic { font-family: "Poppins", sans-serif; font-weight: 600; font-style: italic; }
        .poppins-bold-italic { font-family: "Poppins", sans-serif; font-weight: 700; font-style: italic; }
        .poppins-extrabold-italic { font-family: "Poppins", sans-serif; font-weight: 800; font-style: italic; }
        .poppins-black-italic { font-family: "Poppins", sans-serif; font-weight: 900; font-style: italic; }

        :root {
            --primary-dark: #17252A;
            --primary-teal: #2B7A78;
            --primary-light-teal: #3AAFA9;
            --light-gray: #DEF2F1;
            --white: #FEFFFF;
            --accent-orange: #FF8C00; 
            --pastel-orange: #FFDAB9; 
            --pastel-red: #FFB3BA; /* Pastel red for delete button */
        }

        body { 
            font-family: "Poppins", sans-serif; 
            color: var(--primary-dark) !important; 
        }

        .card, .btn, .form-control, .alert, .table, .navbar, .hero-section {
            border-radius: 15px !important;
        }


        .btn-light:hover { 
            background-color: var(--bs-dark); 
            border-color: var(--bs-dark); 
            color: var(--bs-light); 
        }
        .btn-secondary:hover { 
            background-color: var(--bs-dark); 
            border-color: var(--bs-dark); 
            color: var(--bs-light); 
        }

        /* Hero Section */
        .hero-section { 
            background-color: var(--primary-light-teal) !important; 
            color: var(--primary-dark) !important; 
        }

        /* Cards */
        .card { 
            background-color: var(--primary-light-teal) !important; 
            border: none; 
            color: var(--white); 
            min-height: 150px; 
            display: flex; 
            flex-direction: column; 
        }
        .card-body { 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between; 
            align-items: center; 
            height: 100%; 
            text-align: center; 
        }
        .card .bi { 
            font-size: 3rem; /* Larger icons */ 
            margin-bottom: 1rem; 
        }
        .card-title { color: var(--white); font-weight: bold; }
        .card-text { color: var(--white); }

        /* Icons */
        .bi { 
            color: var(--primary-dark) !important; 
            /* Removed stroke for cleaner look */
        }

        /* Table */
        .table { 
            color: var(--primary-dark); 
            background-color: var(--white); 
        }
        .table-dark { background-color: var(--primary-dark) !important; }
        .badge.bg-success { background-color: var(--primary-teal) !important; color: var(--white); }
        .badge.bg-warning { background-color: var(--accent-orange) !important; color: var(--white); }

        /* Alerts */
        .alert-success { 
            background-color: var(--primary-teal); 
            border: none; 
            color: var(--white); 
        }
        .alert-danger { 
            background-color: var(--accent-orange); 
            border: none; 
            color: var(--white); 
        }
        .alert-info { 
            background-color: var(--light-gray); 
            border: none; 
            color: var(--primary-dark); 
        }
        .alert-warning { 
            background-color: var(--accent-orange); 
            border: none; 
            color: var(--white); 
        }

        /* Form Controls */
        .form-control { 
            background-color: var(--white); 
            border-color: var(--primary-teal); 
            color: var(--primary-dark); 
        }
        .form-control:focus { 
            border-color: var(--primary-dark); 
            box-shadow: 0 0 0 0.2rem rgba(23, 37, 42, 0.25); 
        }

        /* Action Buttons */
        .edit-btn { 
            background-color: var(--white); 
            border: none; 
            color: var(--primary-dark); 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        }
        .edit-btn:hover { 
            background-color: var(--primary-light-teal); 
            color: var(--white); 
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
        }
        .delete-btn { 
            background-color: var(--pastel-red); 
            border: none; 
            color: var(--white); 
        }
        .delete-btn:hover { 
            background-color: #E57373; /* Darker pastel red */ 
            color: var(--white); 
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg rounded-pill mx-auto" style="width: 85%; top: 10px; margin-top: 20px; margin-bottom: 20px; z-index: 1030; padding: 20px">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-check-circle me-2 text-dark"></i>
                <span class="fw-bold">Task Manager</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <?php if (isset($_SESSION['student_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=tasks">Tasks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=logout">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=login-form">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=register-form">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php include $content; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>