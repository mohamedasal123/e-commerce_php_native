<?php
session_start();

include("admin/func/conn.php"); 
if (!isset($_SESSION['username']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $token_hash = hash('sha256', $token);
    
    $check_token = "SELECT * FROM users WHERE remember_token = '$token_hash'";
    $result = $conn->query($check_token);
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['id'] = $user['id'];
        header("Location: index.php");
        exit();
    } else {
        setcookie('remember_token', '', time() - 3600, "/");
    }
}

if(isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
unset($_SESSION['errors']);
unset($_SESSION['old_data']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <link href="admin/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin/css/styles.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h3 class="text-center mb-4">Login</h3>

                <?php if (isset($errors['login_error'])): ?>
                    <div class="alert alert-danger">
                        <?= $errors['login_error']; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="function/server.php">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" value="<?= $old_data['email'] ?? '' ?>" class="form-control" id="email" placeholder="Enter your email">
                        <div class="text-danger" style="font-size: 0.9em;">
                            <?= $errors['email'] ?? '' ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password">
                        <div class="text-danger" style="font-size: 0.9em;">
                            <?= $errors['password'] ?? '' ?>
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                        <label class="form-check-label" for="remember_me">Remember Me</label>
                    </div>

                    <button type="submit" name="login_post" class="btn btn-primary w-100">Login</button>
                    
                    <div class="mt-3 text-center">
                        <a href="rigestration.php">Don't have an account? Register</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>