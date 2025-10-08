<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if(isset($_POST['song_id'])){
    $song_id = intval($_POST['song_id']);
    $conn->query("UPDATE songs SET likes = likes + 1 WHERE id = $song_id");
}

header("Location: index_old.php");
exit;
