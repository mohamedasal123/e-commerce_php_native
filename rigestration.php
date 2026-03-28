<?php
session_start();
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
    <title>Registration</title>

    <link href="admin/css/bootstrap.min.css" rel="stylesheet">
    <link href="admin/css/styles.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h3 class="text-center mb-4">Register</h3>

                <?php if (isset($errors['db_error'])): ?>
                    <div class="alert alert-danger">
                        <?= $errors['db_error']; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="function/server.php">

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" value="<?= $old_data['username'] ?? '' ?>" class="form-control" id="username" placeholder="Username is required">
                        <div class="text-danger" style="font-size: 0.9em;">
                            <?= $errors['username'] ?? '' ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" value="<?= $old_data['email'] ?? '' ?>" class="form-control" id="email" placeholder="We'll never share your email with anyone else.">
                        <div class="text-danger" style="font-size: 0.9em;">
                            <?= $errors['email'] ?? '' ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Password at least 8 char">
                        <div class="text-danger" style="font-size: 0.9em;">
                            <?= $errors['password'] ?? '' ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" id="confirm_password" placeholder="Confirm the same password">
                    </div>

                    <button type="submit" name="reg_post" class="btn btn-primary w-100">Submit</button>

                    <div class="mt-3 text-center">
                        <a href="login.php">Already have an account? Login</a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>