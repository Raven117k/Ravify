<?php
header("Content-Type: application/json");
include 'conn.php';

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

$SongId = intval($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$SongId || !in_array($action, ['like', 'dislike'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
    exit;
}

if ($action === 'like') {
    $stmt = $conn->prepare("UPDATE songs SET likes = likes + 1 WHERE id = ?");
} else {
    $stmt = $conn->prepare("UPDATE songs SET dislikes = dislikes + 1 WHERE id = ?");
}

$stmt->bind_param("i", $SongId);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("SELECT likes, dislikes FROM songs WHERE id = ?");
$stmt->bind_param("i", $SongId);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

echo json_encode([
    'status' => 'success',
    'likes' => (int) $data['likes'],
    'dislikes' => (int) $data['dislikes']
]);
?>
