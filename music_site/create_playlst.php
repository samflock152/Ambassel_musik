<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$err = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['playlist_name']);
    if($name === ''){
        $err = "Playlist name cannot be empty.";
    } else {
        $stmt = $conn->prepare("INSERT INTO playlists (user_id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $name);
        $stmt->execute();
        $success = "Playlist '$name' created successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Playlist</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Create a New Playlist</h1>
<a href="index.php">⬅ Back to Home</a>

<?php if($err) echo "<p style='color:red;'>$err</p>"; ?>
<?php if($success) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">
    <input type="text" name="playlist_name" placeholder="Playlist Name" required>
    <button type="submit">Create Playlist</button>
</form>

</body>
</html>
