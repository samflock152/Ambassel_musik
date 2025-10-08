<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$song_id = intval($_POST['song_id']);
$playlist_id = intval($_POST['playlist_id'] ?? 0);

// Check that playlist belongs to this user
$stmt = $conn->prepare("SELECT id FROM playlists WHERE id=? AND user_id=? LIMIT 1");
$stmt->bind_param("ii", $playlist_id, $user_id);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
    // Prevent duplicate track in same playlist
    $check = $conn->prepare("SELECT id FROM playlist_tracks WHERE playlist_id=? AND track_id=? LIMIT 1");
    $check->bind_param("ii", $playlist_id, $song_id);
    $check->execute();
    $check->store_result();

    if($check->num_rows == 0){
        $insert = $conn->prepare("INSERT INTO playlist_tracks (playlist_id, track_id) VALUES (?, ?)");
        $insert->bind_param("ii", $playlist_id, $song_id);
        $insert->execute();
    }
}

header("Location: playlist.php");
exit;
