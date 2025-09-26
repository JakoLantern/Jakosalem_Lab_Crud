<?php
session_start();
require_once __DIR__ . '/../config/db_setup.php';
require_once __DIR__ . '/../app/controller/insert.php';
require_once __DIR__ . '/../app/controller/select.php';
require_once __DIR__ . '/../app/controller/update.php';
require_once __DIR__ . '/../app/controller/delete.php';
require_once __DIR__ . '/../app/controller/AuthController.php';

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create-form':
        $authCtrl = new AuthController($pdo);
        if (!$authCtrl->isLoggedIn()) {
            header("Location: index.php?action=login-form");
            exit;
        }
        $ctrl = new InsertController($pdo);
        $ctrl->showForm();
        break;

    case 'create':
        $authCtrl = new AuthController($pdo);
        if (!$authCtrl->isLoggedIn()) {
            header("Location: index.php?action=login-form");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl = new InsertController($pdo);
            if ($ctrl->insert($_POST['title'])) {
                header("Location: index.php?action=tasks&success");
            } else {
                header("Location: index.php?action=tasks&error");
            }
            exit;
        }
        break;

    case 'edit-form':
        $authCtrl = new AuthController($pdo);
        if (!$authCtrl->isLoggedIn()) {
            header("Location: index.php?action=login-form");
            exit;
        }
        if ($id) {
            $ctrl = new UpdateController($pdo);
            $ctrl->showForm($id);
        }
        break;

    case 'update':
        $authCtrl = new AuthController($pdo);
        if (!$authCtrl->isLoggedIn()) {
            header("Location: index.php?action=login-form");
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl = new UpdateController($pdo);
            if ($ctrl->update($_POST['id'], $_POST['title'], $_POST['status'])) {
                header("Location: index.php?action=tasks&success");
            } else {
                header("Location: index.php?action=tasks&error");
            }
            exit;
        }
        break;

    case 'delete':
        $authCtrl = new AuthController($pdo);
        if (!$authCtrl->isLoggedIn()) {
            header("Location: index.php?action=login-form");
            exit;
        }
        if ($id) {
            $ctrl = new DeleteController($pdo);
            if ($ctrl->delete($id)) {
                header("Location: index.php?action=tasks&success");
            } else {
                header("Location: index.php?action=tasks&error");
            }
            exit;
        }
        break;

    case 'tasks':
        $authCtrl = new AuthController($pdo);
        if (!$authCtrl->isLoggedIn()) {
            header("Location: index.php?action=login-form");
            exit;
        }
        $ctrl = new SelectController($pdo);
        $ctrl->getAllTasks();
        break;

    case 'login-form':
        $ctrl = new AuthController($pdo);
        $ctrl->showLogin();
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl = new AuthController($pdo);
            if ($ctrl->login($_POST['email'], $_POST['password'])) {
                header("Location: index.php?action=tasks");
            } else {
                header("Location: index.php?action=login-form&error");
            }
            exit;
        }
        break;

    case 'register-form':
        $ctrl = new AuthController($pdo);
        $ctrl->showRegister();
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl = new AuthController($pdo);
            $result = $ctrl->register($_POST['username'], $_POST['email'], $_POST['password']);
            if ($result['success']) {
                // Show success page
                $title = 'Registration Successful';
                $message = $result['message'];
                $content = __DIR__ . '/../app/view/auth/success.php';
                require __DIR__ . '/../app/view/layout.php';
            } else {
                header("Location: index.php?action=register-form&error=" . urlencode($result['message']));
            }
            exit;
        }
        break;

    case 'logout':
        $ctrl = new AuthController($pdo);
        $ctrl->logout();
        break;

    default:
        $authCtrl = new AuthController($pdo);
        if ($authCtrl->isLoggedIn()) {
            header("Location: index.php?action=tasks");
            exit;
        }
        $title = 'Task Manager - Home';
        $content = __DIR__ . '/../app/view/landing.php';
        require __DIR__ . '/../app/view/layout.php';
        break;
}
