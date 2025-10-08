<?php
// stream.php?id=TRACK_ID
require 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("HTTP/1.1 400 Bad Request"); exit;
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT filename, mime_type, size FROM tracks WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($filename, $mime, $size);
if (!$stmt->fetch()) {
    header("HTTP/1.1 404 Not Found"); exit;
}
$stmt->close();

$path = __DIR__ . '/uploads/' . $filename;
if (!file_exists($path)) { header("HTTP/1.1 404 Not Found"); exit; }

$fp = fopen($path, 'rb');

$start = 0;
$end = $size - 1;

if (isset($_SERVER['HTTP_RANGE'])) {
    // parse range header
    if (preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches)) {
        if ($matches[1] !== '') $start = intval($matches[1]);
        if ($matches[2] !== '') $end = intval($matches[2]);
    }
    if ($start > $end || $start > $size - 1) {
        header("HTTP/1.1 416 Requested Range Not Satisfiable");
        header("Content-Range: bytes */$size");
        exit;
    }
    header("HTTP/1.1 206 Partial Content");
} else {
    header("HTTP/1.1 200 OK");
}

$length = $end - $start + 1;
header("Content-Type: $mime");
header("Accept-Ranges: bytes");
header("Content-Length: $length");
header("Content-Range: bytes $start-$end/$size");

// seek and stream
fseek($fp, $start);
$bufferSize = 8192;
$bytesSent = 0;
while (!feof($fp) && $bytesSent < $length) {
    $read = min($bufferSize, $length - $bytesSent);
    $data = fread($fp, $read);
    echo $data;
    flush();
    $bytesSent += strlen($data);
}
fclose($fp);
exit;
