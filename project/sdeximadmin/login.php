<?php
/**
 * SD EXIM - Admin Login & Register Page
 * Clean, single-file modern authentication with PDO and vanilla JS/CSS
 */

session_start();

// If already authenticated, redirect to admin index.php
if (!empty($_SESSION['admin_user_id']) || !empty($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

// Load database connection & settings
require_once __DIR__ . '/include/db.php';

$allow_register = defined('ALLOW_REGISTER') ? (bool)ALLOW_REGISTER : true;

$error = '';
$success = '';
$active_tab = 'login'; // 'login' or 'register'

$login_username = '';
$reg_username = '';
$reg_email = '';

// Handle POST request
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $active_tab = 'login';
        $login_username = isset($_POST['login_username']) ? trim($_POST['login_username']) : '';
        $login_password = $_POST['login_password'] ?? '';

        if ($login_username === '' || $login_password === '') {
            $error = 'Please enter both username and password.';
        } else {
            try {
                // Prepared statement accepting username
                $stmt = $pdo->prepare(
                    "SELECT `id`, `username`, `email`, `password` 
                     FROM `admin_users` 
                     WHERE `username` = :username 
                     LIMIT 1"
                );
                $stmt->execute([':username' => $login_username]);
                $user = $stmt->fetch();

                // Fallback check in legacy user table if not found in admin_users
                if (!$user) {
                    $stmtLegacy = $pdo->prepare(
                        "SELECT `User_Id` as `id`, `User_Name` as `username`, `User_Email` as `email`, `User_Password` as `password` 
                         FROM `user` 
                         WHERE `User_Name` = :username AND `User_Stasts` = 1 
                         LIMIT 1"
                    );
                    $stmtLegacy->execute([':username' => $login_username]);
                    $user = $stmtLegacy->fetch();
                }

                if ($user && password_verify($login_password, $user['password'])) {
                    // Regenerate session id to protect against session fixation
                    session_regenerate_id(true);

                    // Store session data
                    $_SESSION['admin_user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['admin_email'] = $user['email'];
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['role'] = 1;
                    $_SESSION['User_Role'] = 1;

                    header('Location: index.php');
                    exit();
                } else {
                    $error = 'Invalid username or password.';
                }
            } catch (PDOException $e) {
                $error = 'A database error occurred during sign in. Please try again.';
            }
        }
    } elseif ($action === 'register') {
        $active_tab = 'register';

        if (!$allow_register) {
            $error = 'Registration is currently disabled.';
        } else {
            $reg_username = isset($_POST['reg_username']) ? trim($_POST['reg_username']) : '';
            $reg_email = isset($_POST['reg_email']) ? trim($_POST['reg_email']) : '';
            $reg_password = $_POST['reg_password'] ?? '';

            // Input validations (Password: minimum 4 characters)
            if ($reg_username === '' || $reg_email === '' || $reg_password === '') {
                $error = 'Please fill in all registration fields.';
            } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $reg_username)) {
                $error = 'Username must be 3-30 characters (letters, numbers, underscores only).';
            } elseif (!filter_var($reg_email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (strlen($reg_password) < 4) {
                $error = 'Password must be at least 4 characters long.';
            } else {
                try {
                    // Check duplicate username or email using prepared statement
                    $stmt = $pdo->prepare(
                        "SELECT `id`, `username`, `email` 
                         FROM `admin_users` 
                         WHERE `username` = :username OR `email` = :email 
                         LIMIT 1"
                    );
                    $stmt->execute([
                        ':username' => $reg_username,
                        ':email'    => $reg_email
                    ]);
                    $existing = $stmt->fetch();

                    if ($existing) {
                        if (strcasecmp($existing['username'], $reg_username) === 0) {
                            $error = 'This username is already taken. Please choose another.';
                        } else {
                            $error = 'An account with this email address already exists.';
                        }
                    } else {
                        // Secure password hashing
                        $passwordHash = password_hash($reg_password, PASSWORD_DEFAULT);

                        $insertStmt = $pdo->prepare(
                            "INSERT INTO `admin_users` (`username`, `email`, `password`, `created_at`) 
                             VALUES (:username, :email, :password, NOW())"
                        );
                        $insertStmt->execute([
                            ':username' => $reg_username,
                            ':email'    => $reg_email,
                            ':password' => $passwordHash
                        ]);

                        $success = 'Account created successfully! You can now sign in.';
                        $active_tab = 'login';
                        $login_username = $reg_username; // Prefill login username
                        $reg_username = '';
                        $reg_email = '';
                    }
                } catch (PDOException $e) {
                    $error = 'Registration failed due to a database error. Please try again.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SD EXIM - Admin Login</title>
    <style>
        /* Modern reset */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f4f6f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #1a252c;
            -webkit-font-smoothing: antialiased;
        }

        /* Centered White Card */
        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 380px;
            border-radius: 14px;
            padding: 32px 30px;
            box-shadow: 0 8px 24px rgba(15, 27, 45, 0.10);
        }

        /* Brand Title & Subtitle */
        .auth-title {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            color: #2F6F82;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .auth-subtitle {
            text-align: center;
            font-size: 13px;
            color: #5b6b73;
            margin-bottom: 24px;
        }

        /* Pill Tab Switcher */
        .tab-switcher {
            background-color: #F1F4F5;
            border-radius: 8px;
            padding: 3px;
            display: flex;
            gap: 2px;
            margin-bottom: 22px;
        }

        .tab-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 8px 12px;
            font-size: 13px;
            color: #718087;
            font-weight: 500;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
        }

        .tab-btn.active {
            background-color: #ffffff;
            color: #2F6F82;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        /* Message Boxes */
        .alert-box {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.4;
            margin-bottom: 18px;
        }

        .alert-error {
            background-color: #fde8e8;
            color: #9b1c1c;
            border: 1px solid #f8b4b4;
        }

        .alert-success {
            background-color: #def7ec;
            color: #03543f;
            border: 1px solid #84e1bc;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            color: #44525a;
            font-weight: 600;
            letter-spacing: .5px;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            border: 1px solid #DDE3E6;
            border-radius: 8px;
            padding: 11px 12px;
            font-size: 14px;
            color: #1a252c;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-group input:focus {
            border-color: #2F6F82;
            box-shadow: 0 0 0 3px rgba(47, 111, 130, 0.15);
        }

        /* Action Button */
        .submit-btn {
            width: 100%;
            background-color: #2F6F82;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
            margin-top: 6px;
        }

        .submit-btn:hover {
            background-color: #265b6b;
        }

        .submit-btn:active {
            transform: scale(0.99);
        }

        /* Tab visibility toggling */
        .auth-form {
            display: none;
        }

        .auth-form.active-form {
            display: block;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <!-- Title & Subtitle -->
        <h1 class="auth-title">SD EXIM</h1>
        <p class="auth-subtitle">Import-Export Admin Panel</p>

        <!-- Tab Switcher -->
        <?php if ($allow_register): ?>
        <div class="tab-switcher" role="tablist">
            <button 
                type="button" 
                id="loginTabBtn" 
                class="tab-btn <?php echo $active_tab === 'login' ? 'active' : ''; ?>" 
                onclick="switchTab('login')">Login</button>
            <button 
                type="button" 
                id="registerTabBtn" 
                class="tab-btn <?php echo $active_tab === 'register' ? 'active' : ''; ?>" 
                onclick="switchTab('register')">Register</button>
        </div>
        <?php endif; ?>

        <!-- Alerts -->
        <?php if ($error !== ''): ?>
            <div class="alert-box alert-error" role="alert">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert-box alert-success" role="alert">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <!-- LOGIN FORM -->
        <form 
            id="loginForm" 
            class="auth-form <?php echo $active_tab === 'login' ? 'active-form' : ''; ?>" 
            method="POST" 
            action="login.php" 
            autocomplete="on">
            <input type="hidden" name="action" value="login">

            <div class="form-group">
                <label for="login_username">Username</label>
                <input 
                    type="text" 
                    id="login_username" 
                    name="login_username" 
                    value="<?php echo htmlspecialchars($login_username, ENT_QUOTES, 'UTF-8'); ?>" 
                    required 
                    autofocus>
            </div>

            <div class="form-group">
                <label for="login_password">Password</label>
                <input 
                    type="password" 
                    id="login_password" 
                    name="login_password" 
                    required>
            </div>

            <button type="submit" class="submit-btn">Sign in</button>
        </form>

        <!-- REGISTER FORM -->
        <?php if ($allow_register): ?>
        <form 
            id="registerForm" 
            class="auth-form <?php echo $active_tab === 'register' ? 'active-form' : ''; ?>" 
            method="POST" 
            action="login.php" 
            autocomplete="off">
            <input type="hidden" name="action" value="register">

            <div class="form-group">
                <label for="reg_username">Username</label>
                <input 
                    type="text" 
                    id="reg_username" 
                    name="reg_username" 
                    value="<?php echo htmlspecialchars($reg_username, ENT_QUOTES, 'UTF-8'); ?>" 
                    pattern="[a-zA-Z0-9_]{3,30}" 
                    title="3-30 characters (letters, numbers, underscores only)" 
                    required>
            </div>

            <div class="form-group">
                <label for="reg_email">Email address</label>
                <input 
                    type="email" 
                    id="reg_email" 
                    name="reg_email" 
                    value="<?php echo htmlspecialchars($reg_email, ENT_QUOTES, 'UTF-8'); ?>" 
                    required>
            </div>

            <div class="form-group">
                <label for="reg_password">Password</label>
                <input 
                    type="password" 
                    id="reg_password" 
                    name="reg_password" 
                    minlength="4" 
                    title="Minimum 4 characters" 
                    required>
            </div>

            <button type="submit" class="submit-btn">Create account</button>
        </form>
        <?php endif; ?>
    </div>

    <!-- Vanilla JavaScript for Tab Switching without Page Reload -->
    <script>
        function switchTab(tab) {
            const loginTabBtn = document.getElementById('loginTabBtn');
            const registerTabBtn = document.getElementById('registerTabBtn');
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');

            if (!registerTabBtn || !registerForm) return;

            if (tab === 'register') {
                loginTabBtn.classList.remove('active');
                registerTabBtn.classList.add('active');
                loginForm.classList.remove('active-form');
                registerForm.classList.add('active-form');

                // Focus first input in register form
                const regFirstInput = document.getElementById('reg_username');
                if (regFirstInput) regFirstInput.focus();
            } else {
                registerTabBtn.classList.remove('active');
                loginTabBtn.classList.add('active');
                registerForm.classList.remove('active-form');
                loginForm.classList.add('active-form');

                // Focus first input in login form
                const loginFirstInput = document.getElementById('login_username');
                if (loginFirstInput) loginFirstInput.focus();
            }
        }
    </script>
</body>
</html>
