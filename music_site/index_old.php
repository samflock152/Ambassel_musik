<?php
require 'functions.php';
require 'db.php';

$search = trim($_GET['q'] ?? '');

$sql = "SELECT t.id, t.title, t.artist, t.album, t.cover, u.username FROM tracks t JOIN users u ON t.user_id = u.id";
$params = [];
if ($search !== '') {
    $sql .= " WHERE t.title LIKE ? OR t.artist LIKE ? OR t.album LIKE ?";
    $like = "%$search%";
    $params = [$like, $like, $like];
}
$sql .= " ORDER BY t.created_at DESC LIMIT 200";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param(str_repeat('s', count($params)), ...$params);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Ambassel musika</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Ambassel musika</h1>
    <a href="register.php" input type="button">
    <div class="nav">
      <?php if(isLoggedIn()): ?>
        <a href="upload.php">Upload</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </div>
    <form method="get" class="search">
      <input name="q" placeholder="Search title, artist, album" value="<?php echo esc($search); ?>">
      <button>Search</button>
    </form>
  </header>

  <main>
    <section class="library">
      <?php while($row = $res->fetch_assoc()): ?>
        <article class="track">
          <img src="<?php echo $row['cover'] ? 'covers/'.esc($row['cover']) : 'placeholder-cover.png'; ?>" alt="" class="cover">
          <div class="meta">
            <h3><?php echo esc($row['title']); ?></h3>
            <p><?php echo esc($row['artist']); ?> — <?php echo esc($row['album']); ?></p>
            <p class="uploader">Uploaded by <?php echo esc($row['username']); ?></p>
            <div class="controls">
              <button onclick="playTrack(<?php echo $row['id']; ?>, '<?php echo esc(addslashes($row['title'])); ?>')">Play</button>
              <?php if(isLoggedIn()): ?>
                <a href="add_to_playlist.php?track=<?php echo $row['id']; ?>">+ Add to playlist</a>
              <?php endif; ?>
     
            </div>
          </div>
        </article>
      <?php endwhile; ?>
    </section>

    <aside class="player-panel">
      <div id="now">
        <h4 id="now-title">No track selected</h4>
      </div>
      <audio id="audio" controls preload="none">
        Your browser doesn't support audio.
      </audio>
    </aside>
  </main>

<script>
function playTrack(id, title) {
  const audio = document.getElementById('audio');
  const now = document.getElementById('now-title');
  audio.src = 'stream.php?id=' + encodeURIComponent(id);
  audio.play();
  now.textContent = title;
}


</script>
</body>

<!-- ======= Footer Section ======= -->
<footer style="
  background-color: #111;
  color: #ddd;
  text-align: center;
  padding: 25px 10px;
  margin-top: 40px;
  font-size: 14px;
  border-top: 1px solid #333;
  font-family: Arial, sans-serif;
">
  <div style="max-width: 900px; margin: 0 auto;">
    <p style="font-size: 16px; color: #fff; margin-bottom: 8px;">
      🎧 <strong>My Music Streaming</strong> — Enjoy your favorite tunes anywhere!
    </p>

    <p style="margin: 6px 0;">
      📞 Call:
      <a href="tel:0953972747" style="color:#4caf50; text-decoration:none;">0953972747</a> |
      📧 Email:
      <a href="mailto:samuelbeza@gmail.com" style="color:#4caf50; text-decoration:none;">samuelbeza@gmail.com</a>
    </p>

    <p style="margin-top:10px; color:#aaa;">
      © <?php echo date('Y'); ?> My Music Streaming. All rights reserved.
    </p>
  </div>
</footer>
<!-- ======= End Footer Section ======= -->

</html>
