<?php
session_start();
include "db.php";

// Make sure user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all playlists of this user
$playlists = $conn->query("SELECT * FROM playlists WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Playlists</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>🎧 My Playlists</h1>
<a href="index_old.php">⬅ Back to Home</a>

<?php while($pl = $playlists->fetch_assoc()): ?>
    <div class="playlist">
        <h2><?= htmlspecialchars($pl['name']) ?></h2>

        <?php
        // Get tracks inside this playlist
        $pid = $pl['id'];
        $tracks = $conn->query("
            SELECT songs.* FROM playlist_tracks
            JOIN songs ON playlist_tracks.track_id = songs.id
            WHERE playlist_tracks.playlist_id = $pid
            ORDER BY playlist_tracks.added_at DESC
        ");
        ?>

        <?php if($tracks->num_rows > 0): ?>
            <?php while($song = $tracks->fetch_assoc()): ?>
                <div class="song">
                    <h3><?= htmlspecialchars($song['title']) ?> - <?= htmlspecialchars($song['artist']) ?></h3>
                    <audio controls>
                        <source src="<?= htmlspecialchars($song['file_path']) ?>" type="audio/mpeg">
                    </audio>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No songs in this playlist yet.</p>
        <?php endif; ?>
    </div>
<?php endwhile; ?>

</body>
</html>
