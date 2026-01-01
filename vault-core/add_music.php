<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.php");
    exit();
}
?>

<?php
include 'header.php';
include 'conn.php';

if (!isset($conn)) {
    die("❌ Database connection not established.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $artist_id = intval($_POST['artist_id'] ?? 0);
    $album_id = intval($_POST['album_id'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');

    if (empty($title) || empty($duration)) {
        $error = "Title and duration are required.";
    } elseif ($artist_id <= 0 || $album_id <= 0) {
        $error = "Artist ID and Album ID must be positive numbers.";
    } elseif (!isset($_FILES['thumbnail']) || $_FILES['thumbnail']['error'] !== UPLOAD_ERR_OK) {
        $error = "Thumbnail image is required.";
    } elseif (!isset($_FILES['song']) || $_FILES['song']['error'] !== UPLOAD_ERR_OK) {
        $error = "Music file is required.";
    } else {
        $allowedThumbTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $thumbTmpPath = $_FILES['thumbnail']['tmp_name'];
        $thumbName = basename($_FILES['thumbnail']['name']);
        $thumbType = mime_content_type($thumbTmpPath);

        if (!in_array($thumbType, $allowedThumbTypes)) {
            $error = "Invalid thumbnail file type. Only JPG, PNG, and GIF allowed.";
        }

        $allowedSongTypes = ['audio/mpeg', 'audio/mp3'];
        $songTmpPath = $_FILES['song']['tmp_name'];
        $songName = basename($_FILES['song']['name']);
        $songType = mime_content_type($songTmpPath);

        if (!in_array($songType, $allowedSongTypes)) {
            $error = "Invalid song file type. Only MP3 allowed.";
        }

        if (empty($error)) {
            $thumbExt = pathinfo($thumbName, PATHINFO_EXTENSION);
            $songExt = pathinfo($songName, PATHINFO_EXTENSION);

            $newThumbName = uniqid('thumb_', true) . '.' . $thumbExt;
            $newSongName = uniqid('song_', true) . '.' . $songExt;

            $thumbDest = __DIR__ . '/../thumbnail/' . $newThumbName;
            $songDest = __DIR__ . '/../song/' . $newSongName;

            $thumbMoved = move_uploaded_file($thumbTmpPath, $thumbDest);
            $songMoved = move_uploaded_file($songTmpPath, $songDest);

            if ($thumbMoved && $songMoved) {
                $stmt = $conn->prepare("INSERT INTO songs (title, duration, thumbnail_url, file_url, created_at, views, artist_id, album_id) VALUES (?, ?, ?, ?, NOW(), 0, ?, ?)");
                $stmt->bind_param('ssssii', $title, $duration, $newThumbName, $newSongName, $artist_id, $album_id);

                if ($stmt->execute()) {
                    $success = "🎶 Song and thumbnail uploaded successfully!";
                } else {
                    $error = "Database error: " . $stmt->error;
                    unlink($thumbDest);
                    unlink($songDest);
                }
                $stmt->close();
            } else {
                $error = "Failed to move uploaded files.";
                if ($thumbMoved)
                    unlink($thumbDest);
                if ($songMoved)
                    unlink($songDest);
            }
        }
    }
}
?>

<head>
    <title>Admin Panel - Add New Music</title>
    <style>
        /* Container centering with padding */
        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 20px 25px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            background: transparent;
            color: white;
            box-sizing: border-box;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #EB1616;
            font-size: 1.8rem;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 1rem;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1.5px solid #aaa;
            box-sizing: border-box;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        input[type="file"]:focus {
            border-color: #007bff;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }

        .message {
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            margin-bottom: 25px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            box-sizing: border-box;
        }

        .error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .success {
            background-color: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        /* Responsive two-column layout for bigger screens */
        @media (min-width: 600px) {
            form {
                flex-wrap: wrap;
                flex-direction: row;
                gap: 20px;
            }

            label {
                width: 100%;
            }

            input[type="text"],
            input[type="number"],
            textarea,
            input[type="file"] {
                margin-bottom: 15px;
            }

            /* Wrap text inputs in half-width containers */
            .half-width {
                flex: 1 1 calc(50% - 20px);
                min-width: 250px;
                display: flex;
                flex-direction: column;
            }

            textarea {
                min-height: 140px;
                flex-grow: 1;
            }

            /* Full width for textarea */
            .full-width {
                flex: 1 1 100%;
            }

            button {
                flex: 1 1 100%;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Add New Music :</h1>

        <?php if ($error): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" novalidate>
            <div class="half-width">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required maxlength="255"
                    value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            </div>

            <div class="half-width">
                <label for="artist_id">Artist ID *</label>
                <input type="number" id="artist_id" name="artist_id" required min="1"
                    value="<?= htmlspecialchars($_POST['artist_id'] ?? '') ?>">
            </div>

            <div class="half-width">
                <label for="album_id">Album ID *</label>
                <input type="number" id="album_id" name="album_id" required min="1"
                    value="<?= htmlspecialchars($_POST['album_id'] ?? '') ?>">
            </div>

            <div class="half-width">
                <label for="thumbnail">Thumbnail Image (JPG, PNG, GIF) *</label>
                <input type="file" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.gif" required>
            </div>

            <div class="full-width">
                <label for="duration">Duration *</label>
                <input type="text" name="duration" id="duration" required
                    value="<?= htmlspecialchars($_POST['duration'] ?? '') ?>">
            </div>

            <div class="full-width">
                <label for="song">Music File (MP3) *</label>
                <input type="file" id="song" name="song" accept=".mp3" required>
            </div>

            <button type="submit">Add Song</button>
        </form>

    </div>
</body>



<?php include 'footer.php'; ?>