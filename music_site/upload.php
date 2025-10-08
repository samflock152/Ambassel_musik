<?php
// upload.php
require 'functions.php';
if (!isLoggedIn()) {
    header('Location: login.php'); exit;
}
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $album = trim($_POST['album'] ?? '');

    // file checks
    if (!isset($_FILES['audio']) || $_FILES['audio']['error'] !== UPLOAD_ERR_OK) {
        $err[] = "Audio file required.";
    } else {
        $audio = $_FILES['audio'];
        $allowed = ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/x-wav', 'audio/ogg', 'audio/x-flac'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $audio['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) $err[] = "Unsupported audio type: $mime";
        if ($audio['size'] > 50 * 1024 * 1024) $err[] = "File too large (max 50MB).";
    }

    // cover optional
    $coverFilename = null;
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK) {
        $cv = $_FILES['cover'];
        $cfinfo = finfo_open(FILEINFO_MIME_TYPE);
        $cmime = finfo_file($cfinfo, $cv['tmp_name']);
        finfo_close($cfinfo);
        if (!in_array($cmime, ['image/jpeg','image/png','image/webp'])) $err[] = "Cover must be jpg/png/webp.";
        if ($cv['size'] > 5*1024*1024) $err[] = "Cover too large (max 5MB).";
    }

    if (!$title) $err[] = "Title is required.";

    if (empty($err)) {
        // move files
        $uploadsDir = __DIR__ . '/uploads/';
        $coversDir = __DIR__ . '/covers/';
        if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
        if (!is_dir($coversDir)) mkdir($coversDir, 0755, true);

        $audName = bin2hex(random_bytes(8)) . '-' . basename($audio['name']);
        $audPath = $uploadsDir . $audName;
        if (!move_uploaded_file($audio['tmp_name'], $audPath)) {
            $err[] = "Failed to save audio.";
        } else {
            if (isset($cv) && $cv['error'] === UPLOAD_ERR_OK) {
                $coverFilename = bin2hex(random_bytes(8)) . '-' . basename($cv['name']);
                move_uploaded_file($cv['tmp_name'], $coversDir . $coverFilename);
            }
            // insert DB
            $stmt = $conn->prepare("INSERT INTO tracks (user_id, title, artist, album, filename, cover, mime_type, size) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $uid = currentUserId();
            $size = $audio['size'];
            $stmt->bind_param('issssssi', $uid, $title, $artist, $album, $audName, $coverFilename, $mime, $size);
            $stmt->execute();
            header('Location: index_old.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Upload Track</title><link rel="stylesheet" href="style.css"></head>
<body>
  <div class="card">
    <h2>Upload Track</h2>
    <?php foreach($err as $e) echo "<p class='error'>".esc($e)."</p>"; ?>
    <form method="post" enctype="multipart/form-data">
      <input name="title" placeholder="Title" required>
      <input name="artist" placeholder="Artist">
      <input name="album" placeholder="Album">
      <label>Audio file (mp3/wav/ogg):</label>
      <input type="file" name="audio" accept="audio/*" required>
      <label>Cover (optional jpg/png):</label>
      <input type="file" name="cover" accept="image/*">
      <button type="submit">Upload</button>
    </form>
    <p><a href="index_old.php">Back to library</a></p>
  </div>
</body>
</html>
