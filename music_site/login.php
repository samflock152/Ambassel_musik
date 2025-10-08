<?php
// login.php
require 'db.php';
session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param('ss', $u, $u);
    $stmt->execute();
    $stmt->bind_result($id, $hash);
    if ($stmt->fetch() && password_verify($p, $hash)) {
        $_SESSION['user_id'] = $id;
        header('Location: index_old.php');
        exit;
    } else {
        $err = "Invalid credentials.";
    }
}

?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="card">
    <h2>Login</h2>

    <form method="post">
      <input name="username" placeholder="Username or Email" required>
      <input name="password" placeholder="Password" type="password" required>
      <button type="submit">Log in</button>
    </form>
    <p>No account? <a href="register.php">Register</a></p>
  </div>
</body>
</html>
