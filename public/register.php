<?php
declare(strict_types=1);
// ITCS333 A6 starter — registration page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Check the CSRF token
    if (!csrf_validate($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // 2. Validate the fields, then create the user (user_create hashes the password)
    if (strlen($username) < 3) {
        $message = "Username must be at least 3 characters";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters";
    } elseif (!user_create($username, $password)) {
        $message = "Username is already taken";
    } else {
        header("Location: login.php");
        exit();
    }
}
// TODO: on POST validate CSRF + fields, create the user with a HASHED password,
//       then redirect to login.php. On GET render the form (include a CSRF token field).
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <form method="post" action="register.php">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>
</body></html>
