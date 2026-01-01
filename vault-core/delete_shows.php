<?php
include 'conn.php';

if (!isset($conn)) {
    die("❌ Database connection not established.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        die("❌ Invalid video ID.");
    }

    // First, get the file names for thumbnail and video to delete from disk
    $stmt = $conn->prepare("SELECT thumbnail_url, file_url FROM songs WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($thumbnail, $songs);
    if (!$stmt->fetch()) {
        $stmt->close();
        die("❌ Video not found.");
    }
    $stmt->close();

    // Paths to files
    $thumbPath = __DIR__ . '/../thumbnail/' . $thumbnail;
    $songsPath = __DIR__ . '/../song/' . $songs;

    // Delete video record from DB
    $delStmt = $conn->prepare("DELETE FROM songs WHERE id = ?");
    $delStmt->bind_param('i', $id);
    if ($delStmt->execute()) {
        $delStmt->close();

        // Try deleting the files
        if (file_exists($thumbPath)) {
            unlink($thumbPath);
        }
        if (file_exists($songsPath)) {
            unlink($songsPath);
        }

        header("Location: list_music.php?msg=deleted");
        exit;
    } else {
        $delStmt->close();
        die("❌ Failed to delete Music from database.");
    }
} else {
    die("❌ Invalid request method.");
}
?>
