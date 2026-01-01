<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin-login.php");
    exit();
}
?>
<?php
include 'header.php';
// include your database connection
include 'conn.php';
if (!isset($conn)) {
    die("❌ \$conn is NOT set in list_shows.php");
}

$sql = "SELECT * FROM songs ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<head>
    <title>Admin Panel - List Videos</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        img.thumbnail {
            width: 100px;
            height: auto;
            border-radius: 8px;
        }

        .video-table-container {
            padding: 20px;
            overflow-x: auto;
        }

        .video-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .video-table th,
        .video-table td {
            padding: 12px 15px;
            text-align: left;
        }

        .video-table img {
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container-fluid pt-4 px-4">
        <div class="row vh-100 bg-secondary rounded mx-0">
            <div class="video-table-container">
                <h1>All Uploaded Music</h1>
                <a href="add_music.php">+ Add New Music</a>
                <br><br>

                <table class="video-table">
                    <thead>
                        <tr>
                            <th>Thumbnail</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Episodes</th>
                            <th>Views</th>
                            <th>Likes</th>
                            <th>Dislikes</th>
                            <th>Upload Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($row['thumbnail_url'])): ?>
                                            <img class="thumbnail" src="../thumbnail/<?= htmlspecialchars($row['thumbnail_url']) ?>"
                                                alt="Thumbnail">
                                        <?php else: ?>
                                            <span>No Thumbnail</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                    <td><?= htmlspecialchars($row['duration']) ?></td>
                                    <td><?= htmlspecialchars($row['album_id']) ?></td>
                                    <td><?= (int) $row['views'] ?></td>
                                    <td><?= (int) $row['likes'] ?></td> <!-- ✅ Added likes -->
                                    <td><?= (int) $row['dislikes'] ?></td> <!-- ✅ Added dislikes -->
                                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                                    <td>
                                        <a href="update_music.php?id=<?= $row['id'] ?>">Update</a> |
                                        <form method="POST" action="delete_shows.php" style="display:inline;"
                                            onsubmit="return confirm('Are you sure you want to delete this video?');">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9">No videos uploaded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <br>
    <br>
    <br>
    <br>
    <br>
    <br>
</body>
<br>
<br>
<?php
include 'footer.php';
?>