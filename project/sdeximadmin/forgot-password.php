<?php
session_start();

if (!empty($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password - Admin Panel</title>
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: grid;
            place-items: center;
            background: #ffffff;
            color: #111827;
            font-family: Arial, Helvetica, sans-serif;
        }
        main { width: min(100%, 360px); text-align: center; }
        h1 { margin: 0 0 16px; font-size: 26px; }
        p { margin: 0 0 22px; color: #4b5563; line-height: 1.6; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <main>
        <h1>Forgot password?</h1>
        <p>Password resets are managed by your site administrator. Please contact them to restore access to your account.</p>
        <a href="index.php">Back to login</a>
    </main>
</body>
</html>
