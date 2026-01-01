<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>


<?php

include 'header.php';
include 'conn.php';

if (!isset($conn)) {
    die("❌ Database connection not established.");
}
if (!isset($_GET['id'])) {
    die("❌ Video ID missing.");
}

$id = intval($_GET['id']);
if ($id <= 0) {
    die("❌ Invalid video ID.");
}

// Fetch existing data including series_id and episode_number
$stmt = $conn->prepare("SELECT title, duration, thumbnail_url, file_url, artist_id, album_id FROM songs WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($title, $duration, $thumbnail_url, $file_url, $artist_id, $album_id);

if (!$stmt->fetch()) {
    $stmt->close();
    die("❌ Vide not found.");
}
// Till here done
$stmt->close();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newTitle = trim($_POST['title'] ?? '');
    $newDuration = trim($_POST['duration'] ?? '');
    $newArtistID = intval($_POST['artist_id'] ?? 0);
    $newAlbumID = intval($_POST['album_id'] ?? 0);

    if ($newTitle === '') {
        $errors[] = "Title cannot be empty.";
    }
    if ($newArtistID <= 0) {
        $errors[] = "Artist ID must be a positive number.";
    }
    if ($newAlbumID <= 0) {
        $errors[] = "Album ID must be a positive number.";
    }

    $newThumbnailName = $thumbnail_url;
    $newSongName = $file_url;

    // Handle thumbnail upload
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
        $thumbTmp = $_FILES['thumbnail']['tmp_name'];
        $thumbName = basename($_FILES['thumbnail']['name']);
        $thumbExt = strtolower(pathinfo($thumbName, PATHINFO_EXTENSION));
        $allowedThumbExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($thumbExt, $allowedThumbExts)) {
            $errors[] = "Invalid thumbnail file type.";
        } else {
            $newThumbnailName = uniqid('thumb_') . '.' . $thumbExt;
            $targetThumb = __DIR__ . '/../thumbnail/' . $newThumbnailName;

            if (!move_uploaded_file($thumbTmp, $targetThumb)) {
                $errors[] = "Failed to upload thumbnail.";
            } else {
                $oldThumbPath = __DIR__ . '/../thumbnail/' . $thumbnail_url;
                if (file_exists($oldThumbPath))
                    unlink($oldThumbPath);
            }
        }
    }

    // Handle video upload
    if (isset($_FILES['song']) && $_FILES['song']['error'] === UPLOAD_ERR_OK) {
        $songTmp = $_FILES['song']['tmp_name'];
        $songName = basename($_FILES['song']['name']);
        $songExt = strtolower(pathinfo($songName, PATHINFO_EXTENSION));
        $allowedsongExts = ['mp3', 'mp4' , 'mkv', 'avi', 'mov', 'webm'];

        if (!in_array($songExt, $allowedsongExts)) {
            $errors[] = "Invalid song file type.";
        } else {
            $newsongName = uniqid('song_') . '.' . $songExt;
            $targetsong = __DIR__ . '/../song/' . $newsongName;

            if (!move_uploaded_file($songTmp, $targetsong)) {
                $errors[] = "Failed to upload song.";
            } else {
                $oldsongPath = __DIR__ . '/../song/' . $file_url;
                if (file_exists($oldsongPath))
                    unlink($oldsongPath);
            }
        }
    }

    if (empty($errors)) {
        $updateStmt = $conn->prepare("UPDATE songs SET title = ?, duration = ?, thumbnail_url = ?, file_url = ?, artist_id = ?, album_id = ? WHERE id = ?");
        $updateStmt->bind_param('ssssiii', $newTitle, $newDuration, $newThumbnailName, $newSongName, $newArtistID, $newAlbumID, $id);
        if ($updateStmt->execute()) {
            $success = true;
            $title = $newTitle;
            $duration = $newDuration;
            $thumbnail_url = $newThumbnailName;
            $file_url = $newSongName;
            $artist_id = $newArtistID;
            $album_id = $newAlbumID;
        } else {
            $errors[] = "Failed to update video in database.";
        }
        $updateStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Update Video</title>
    <style>
        body {
    background: #121212;
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
    padding: 30px 50px;
}

h1 {
    color: #EB1616;
    text-align: center;
    margin-bottom: 30px;
}

form {
    max-width: 900px; /* wider max width for laptops */
    margin: auto;
    background: #1e1e1e;
    padding: 25px 40px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(255, 0, 0, 0.1);
}

/* Container for side-by-side inputs */
.row {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
}

.row > label {
    flex: 1;
}

/* Label styles */
label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

input[type="text"],
textarea,
input[type="file"],
input[type="number"] {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #444;
    background: #2a2a2a;
    color: #fff;
    margin-top: 5px;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

.messages {
    margin-bottom: 20px;
    padding: 15px;
    border-radius: 8px;
}

.success {
    background: #2dff2d1f;
    border: 1px solid #00ff73;
    color: #0f0;
}

.error {
    background: #ff2d2d1f;
    border: 1px solid #ff4444;
    color: #f44;
}

img.thumbnail, video {
    max-width: 100%;
    border-radius: 10px;
    margin-bottom: 20px;
}

button {
    width: 100%;
    padding: 14px;
    background: #ff1616;
    border: none;
    color: white;
    font-size: 1.1rem;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s ease;
}

button:hover {
    background: #c40000;
}

.back-link {
    text-align: center;
    margin-top: 20px;
}

.back-link a {
    color: #00bfff;
    text-decoration: none;
    font-weight: bold;
}

.back-link a:hover {
    text-decoration: underline;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    body {
        padding: 20px 15px;
    }

    form {
        padding: 20px 15px;
    }

    .row {
        flex-direction: column;
    }
}

    </style>
</head>

<body>
    <h1>🔧 Update Video</h1>

    <?php if ($success): ?>
        <div class="messages success">✅ Video updated successfully!</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="messages error">
            <?php foreach ($errors as $error): ?>
                <div>❌ <?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>
            Title:
            <input type="text" name="title" value="<?= htmlspecialchars($title) ?>" required />
        </label>

        <div class="half-width">
            <label for="series_id">Series ID</label>
            <input type="number" id="series_id" name="series_id" min="1"
                value="<?= htmlspecialchars($artist_id ?? '') ?>">
        </div>

        <div class="half-width">
            <label for="episode_number">Episode Number</label>
            <input type="number" id="episode_number" name="episode_number" min="1"
                value="<?= htmlspecialchars($album_id ?? '') ?>">
        </div>


        <label>
            Description:
            <textarea name="description"><?= htmlspecialchars($duration) ?></textarea>
        </label>

        <?php if ($thumbnail_url): ?>
            <label>Current Thumbnail:</label>
            <img src="../thumbnail/<?= htmlspecialchars($thumbnail_url) ?>" alt="Thumbnail" class="thumbnail" />
        <?php endif; ?>

        <label>
            Change Thumbnail (optional):
            <input type="file" name="thumbnail" accept="image/*" />
        </label>

        <?php if ($file_url): ?>
            <label>Current Song:</label>
            <audio controls>
            <source src="../song/<?= htmlspecialchars($file_url) ?>" type="audio/<?= pathinfo($file_url, PATHINFO_EXTENSION) ?>" />
                Your browser does not support the video tag.
            </audio>
        <?php endif; ?>

        <label>
            Change Video (optional):
            <input type="file" name="song" accept="audio/*,video/*" />
        </label>

        <button type="submit">💾 Update Video</button>
    </form>

    <div class="back-link">
        <a href="list_shows.php">← Back to video list</a>
    </div>

    <?php include 'footer.php'; ?>
</body>

</html>