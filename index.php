<?php
require_once __DIR__ . '/config.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'register') {
        $name = trim($_POST['name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $pass = $_POST['password'] ?? '';
        if (!$name || !$email || strlen($pass) < 8) $error = 'Enter your name, a valid email and a password of at least 8 characters.';
        else {
            try {
                $q = db()->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)');
                $q->execute([$name,$email,password_hash($pass, PASSWORD_DEFAULT)]);
                $_SESSION['user_id'] = (int)db()->lastInsertId();
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                header('Location: dashboard.php'); exit;
            } catch (PDOException $ex) { $error = 'This email may already be registered.'; }
        }
    } elseif ($action === 'login') {
        $q = db()->prepare('SELECT * FROM users WHERE email=?');
        $q->execute([trim($_POST['email'] ?? '')]);
        $u = $q->fetch();
        if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
            $_SESSION['user_id']=(int)$u['id']; $_SESSION['user_name']=$u['name']; $_SESSION['user_email']=$u['email'];
            header('Location: dashboard.php'); exit;
        } else $error = 'Incorrect email or password.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>HomeEase AI</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head>
<body class="login-bg"><main class="container py-5"><div class="row align-items-center min-vh-75 g-4"><div class="col-lg-6 text-white"><div class="brand-mark">⌂</div><p class="eyebrow">YOUR HOME, IN HARMONY</p><h1 class="display-4 fw-bold">A smarter way to manage everyday life.</h1><p class="lead text-white-50">Plan chores, track household spending, organize groceries and never miss a bill.</p><div class="d-flex gap-2 flex-wrap"><span class="pill">AI helper</span><span class="pill">Family tasks</span><span class="pill">Smart reminders</span></div></div>
<div class="col-lg-5 ms-lg-auto"><div class="auth-card"><h3 class="fw-bold mb-1">Welcome to HomeEase</h3><p class="text-secondary mb-4">Sign in or create your household account.</p><?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
<ul class="nav nav-pills nav-fill mb-3" id="authTabs"><li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">Login</button></li><li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#register">Create account</button></li></ul>
<div class="tab-content"><div class="tab-pane fade show active" id="login"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="login"><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required><button class="btn btn-home w-100">Login</button></form></div>
<div class="tab-pane fade" id="register"><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="register"><label class="form-label">Full name</label><input class="form-control mb-3" name="name" required><label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Password (minimum 8 characters)</label><input class="form-control mb-3" type="password" name="password" minlength="8" required><button class="btn btn-home w-100">Create account</button></form></div></div></div></div></div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
