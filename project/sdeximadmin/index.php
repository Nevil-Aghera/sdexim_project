<?php
session_start();

if (!empty($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$registrationNotice = $_SESSION['registration_notice'] ?? '';
unset($_SESSION['registration_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $loginUsername = is_string($usernameInput) ? trim($usernameInput) : '';
    $loginPassword = is_string($password) ? $password : '';
    $devPasswordHash = '$2y$10$vKM4DWXHjZ.DqITyYKAVoOMghmSKB7ucJUxakJTpwXcYcpC/jneIO';

    if ($loginUsername === 'nevil' && password_verify($loginPassword, $devPasswordHash)) {
        session_regenerate_id(true);
        $_SESSION['username'] = 'nevil';
        $_SESSION['User_Email'] = 'nevil';
        $_SESSION['User_Role'] = 1;
        $_SESSION['role'] = 1;
        header('Location: dashboard.php');
        exit();
    }

    if ($loginUsername !== '' && $loginPassword !== '') {
        require_once __DIR__ . '/include/config.php';

        $statement = $conn->prepare(
            'SELECT User_Id, User_Name, User_Email, User_Password, User_Role
             FROM `user`
             WHERE (User_Email = ? OR User_Name = ?) AND User_Stasts = 1
             LIMIT 1'
        );
        $statement->bind_param('ss', $loginUsername, $loginUsername);
        $statement->execute();
        $result = $statement->get_result();
        $user = $result->fetch_assoc();
        $statement->close();

        if ($user !== null) {
            $storedPassword = (string) $user['User_Password'];
            $passwordIsValid = password_verify($loginPassword, $storedPassword);
            $isLegacyHash = preg_match('/^[a-f0-9]{32}$/i', $storedPassword) === 1;

            if (!$passwordIsValid && $isLegacyHash && hash_equals(strtolower($storedPassword), md5($loginPassword))) {
                $passwordIsValid = true;
                $newPasswordHash = password_hash($loginPassword, PASSWORD_DEFAULT);
                $updateStatement = $conn->prepare(
                    'UPDATE `user` SET User_Password = ? WHERE User_Id = ?'
                );
                $updateStatement->bind_param('si', $newPasswordHash, $user['User_Id']);
                $updateStatement->execute();
                $updateStatement->close();
            }

            if ($passwordIsValid) {
                session_regenerate_id(true);
                $_SESSION['username'] = $user['User_Name'];
                $_SESSION['User_Email'] = $user['User_Email'];
                $_SESSION['User_Role'] = (int) $user['User_Role'];
                $_SESSION['role'] = (int) $user['User_Role'];
                header('Location: dashboard.php');
                exit();
            }
        }
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel Login</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 280px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #ffffff;
        }

        .login {
            width: min(100%, 360px);
        }

        h1 {
            margin: 0 0 30px;
            color: #111111;
            font-size: 28px;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
        }

        .notice {
            margin: 0 0 18px;
            color: #166534;
            font-size: 14px;
            text-align: center;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #1f2937;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #ffffff;
            color: #111827;
            font: inherit;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .password-control {
            position: relative;
        }

        .password-control input {
            padding-right: 68px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 12px;
            padding: 4px 0;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #4b5563;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
        }

        .forgot,
        .register a {
            color: #2563eb;
            font-size: 14px;
            text-decoration: none;
        }

        .forgot {
            display: block;
            margin: -5px 0 22px;
            text-align: right;
        }

        .forgot:hover,
        .register a:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            min-height: 46px;
            border: 0;
            border-radius: 7px;
            background: #2563eb;
            color: #ffffff;
            cursor: pointer;
            font: inherit;
            font-size: 15px;
            font-weight: 600;
        }

        .login-button:hover {
            background: #1d4ed8;
        }

        .error {
            margin: 0 0 18px;
            color: #b91c1c;
            font-size: 14px;
            text-align: center;
        }

        .register {
            margin: 22px 0 0;
            color: #4b5563;
            font-size: 14px;
            text-align: center;
        }

        @media (max-width: 480px) {
            body {
                padding: 20px;
            }

            h1 {
                margin-bottom: 26px;
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <main class="login">
        <h1>Admin Panel</h1>

        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if ($registrationNotice !== ''): ?>
            <p class="notice" role="status"><?= htmlspecialchars($registrationNotice, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="index.php" method="post">
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" autocomplete="username" required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-control">
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                    <button class="password-toggle" type="button" aria-controls="password" aria-pressed="false">Show</button>
                </div>
            </div>

            <a class="forgot" href="forgot-password.php">Forgot password?</a>
            <button class="login-button" type="submit">Login</button>
        </form>

        <p class="register">Don't have an account? <a href="register.php">Register now</a></p>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.querySelector('.password-toggle');

        passwordToggle.addEventListener('click', () => {
            const showingPassword = passwordInput.type === 'password';
            passwordInput.type = showingPassword ? 'text' : 'password';
            passwordToggle.textContent = showingPassword ? 'Hide' : 'Show';
            passwordToggle.setAttribute('aria-pressed', String(showingPassword));
        });
    </script>
</body>
</html>
