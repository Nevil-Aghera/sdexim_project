<?php
session_start();

if (!empty($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

require_once __DIR__ . '/include/config.php';

if (empty($_SESSION['registration_token'])) {
    $_SESSION['registration_token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['registration_token'] ?? '';
    $usernameInput = $_POST['username'] ?? '';
    $passwordInput = $_POST['password'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';
    $password = is_string($passwordInput) ? $passwordInput : '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['registration_token'], $token) ||
        $username === '' ||
        $password === ''
    ) {
        $message = 'Please complete all fields and try again.';
    } elseif (preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username) !== 1) {
        $message = 'Username must be 3 to 50 characters and use only letters, numbers, dots, underscores, or hyphens.';
    } else {
        $lookup = $conn->prepare('SELECT 1 FROM `user` WHERE User_Name = ? LIMIT 1');
        $lookup->bind_param('s', $username);
        $lookup->execute();
        $usernameExists = $lookup->get_result()->num_rows > 0;
        $lookup->close();

        if ($usernameExists) {
            $message = 'That username is already registered.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $emailPlaceholder = $username . '@local.invalid';
            $mobilePlaceholder = 0;
            $statement = $conn->prepare(
                'INSERT INTO `user`
                    (User_Name, User_Email, User_Mobile_Number, User_Password, User_Role, User_Stasts)
                 VALUES (?, ?, ?, ?, 2, 0)'
            );
            $statement->bind_param('ssis', $username, $emailPlaceholder, $mobilePlaceholder, $passwordHash);

            if ($statement->execute()) {
                $statement->close();
                $_SESSION['registration_notice'] = 'Registration complete. An administrator must activate your account before you can sign in.';
                $_SESSION['registration_token'] = bin2hex(random_bytes(32));
                header('Location: index.php');
                exit();
            } else {
                $statement->close();
                $message = 'Registration could not be completed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Registration</title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" />
        <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css" />
        <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css" />
        <link rel="stylesheet" href="dist/css/adminlte.min.css" />
    </head>
    <body class="hold-transition register-page">
        <div class="register-box">
            <div class="card">
                <div class="card-body register-card-body">
                    <p class="login-box-msg">Register a new membership</p>

                    <?php if ($message !== ''): ?>
                        <p class="text-<?= $messageType === 'success' ? 'success' : 'danger' ?>" role="status">
                            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>

                    <form action="register.php" method="post">
                        <input type="hidden" name="registration_token" value="<?= htmlspecialchars($_SESSION['registration_token'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="username" placeholder="Username" autocomplete="username" minlength="3" maxlength="50" pattern="[A-Za-z0-9_.-]+" title="Use 3 to 50 letters, numbers, dots, underscores, or hyphens." required />
                            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-user"></span></div></div>
                        </div>
                        <div class="input-group mb-3">
                            <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="new-password" required />
                            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </form>
                    <p class="mt-3 mb-0"><a href="index.php">Back to login</a></p>
                </div>
            </div>
        </div>
    </body>
</html>
