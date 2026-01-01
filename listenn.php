<?php
include 'conn.php';

$id = intval($_GET['id'] ?? 0);

// Get song info
$stmt = $conn->prepare("SELECT * FROM songs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$song = $result->fetch_assoc();
$stmt->close();

if (!$song || !file_exists("song/" . $song['file_url'])) {
    http_response_code(404);
    echo "File not found.";
    exit;
}

// Optional: You could track download count here if needed
// $conn->query("UPDATE songs SET downloads = downloads + 1 WHERE id = $id");

$filePath = "song/" . $song['file_url'];
$fileName = basename($filePath);

// Force download headers
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header("Content-Disposition: attachment; filename=\"$fileName\"");
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));

// Clean output buffer
ob_clean();
flush();
readfile($filePath);
exit;
?>
