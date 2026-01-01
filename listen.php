<?php
include 'header.php';
include 'conn.php';

$SongId = intval($_GET['id'] ?? 0);

$result = $conn->prepare("SELECT * FROM songs WHERE id = ?");
$result->bind_param("i", $SongId);
$result->execute();
$data = $result->get_result();
$songs = $data->fetch_assoc();  // Rename $video to $songs for consistency
$result->close();


// Increment view count
$songId = $_GET['id'] ?? null;
if ($songId) {
    $stmt = $conn->prepare("UPDATE songs SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $songId);
    $stmt->execute();
    $stmt->close();
}


?>

<head>
    <meta charset="UTF-8" />
    <title>Test Plyr</title>
    <style>
        .anime__video__player {
            margin-bottom: 20px;
        }

        .sidebar-card {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 10px;
        }

        .sidebar-card div {
            flex: 1;
        }

        @media (max-width: 991.98px) {
            .sidebar-card {
                flex-direction: row;
            }

            .sidebar-card img {
                width: 80px;
                height: 120px;
                margin-right: 10px;
            }

            .sidebar-card div {
                font-size: 14px;
            }
        }

        @media (max-width: 576px) {
            #like-dislike-buttons {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            #like-btn,
            #dislike-btn {
                width: 60%;
                margin-left: 0 !important;
            }
        }

        .anime__video__player {
            position: relative;
            background: url('/thumbnail/<?php echo htmlspecialchars($songs['thumbnail_url'] ?? 'default.jpg'); ?>') no-repeat center center;
            background-size: cover;
            border-radius: 15px;
            overflow: hidden;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            min-height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .anime__video__player audio {
            width: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 10px;
            padding: 10px;
            backdrop-filter: blur(6px);
        }

        .anime__video__player {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            min-height: 300px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            color: white;
        }

        /* Blurred background */
        .blur-bg {
            position: absolute;
            inset: 0;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            filter: blur(12px);
            transform: scale(1.1);
            z-index: 0;
            transition: background-image 0.5s ease-in-out;
        }

        /* Blue overlay with transparency */
        .overlay {
            position: absolute;
            inset: 0;
            background-color: #0372b1cc;
            /* your #0372b1 with ~80% opacity */
            z-index: 1;
        }

        /* Content on top of blur and overlay */
        .anime__video__player>audio,
        .anime__video__player>.container {
            position: relative;
            z-index: 2;
        }

        /* Make audio player a bit transparent for style */
        .anime__video__player audio {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 10px;
            padding: 10px;
            backdrop-filter: blur(6px);
        }

        .anime__video__player {
            position: relative;
            padding: 20px;
            border-radius: 15px;
            overflow: hidden;
        }

        .blur-bg {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            filter: blur(10px);
            z-index: 0;
        }

        .custom-controls {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .seekbar {
            width: 80%;
            margin-bottom: 20px;
            appearance: none;
            height: 4px;
            background: black;
            border-radius: 5px;
        }

        .seekbar::-webkit-slider-thumb {
            appearance: none;
            width: 12px;
            height: 12px;
            background: white;
            border-radius: 50%;
            cursor: pointer;
        }

        .buttons {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .play-btn {
            font-size: 32px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }

        .control-btn {
            font-size: 24px;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
        }

        #like-dislike-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            z-index: 2;
            position: relative;
        }

        #like-btn,
        #dislike-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        #like-btn {
            background-color: #0372b1;
        }

        #like-btn:hover {
            background-color: #025a99;
        }

        #dislike-btn {
            background-color: #dc3545;
        }   x

        .time-display {
            width: 80%;
            display: flex;
            justify-content: flex-end;
            color: white;
            font-size: 14px;
            margin-bottom: 10px;
            font-family: monospace;
        }

        .section-titles h5 {
            color: #ffffff;
            font-weight: 600;
            line-height: 21px;
            text-transform: uppercase;
            padding-left: 20px;
            position: relative;
            font-family: "Oswald", sans-serif;
            text-align: center;
        }
    </style>
</head>

<!-- Breadcrumb Begin -->
<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__links">
                    <a href="./index.php"><i class="fa fa-home"></i> Home</a>
                    <span><?php echo htmlspecialchars($songs['title']); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Music Section Begin -->
<section class="anime-details spad">
    <div class="container">
        <div class="row">
            <!-- Main Video Player Column -->
            <div class="col-lg-9 col-md-12 mb-4">
                <div class="section-title">
                    <h5><?php echo htmlspecialchars($songs['title'] ?? 'Song Not Found'); ?></h5>
                </div>
                <div class="anime__video__player">
                    <div class="blur-bg"
                        style="background-image: url('/thumbnail/<?php echo htmlspecialchars($songs['thumbnail_url'] ?? 'default.jpg'); ?>');">
                    </div>
                    <br>
                    <br>
                    <audio id="audio-player">
                        <source src="/song/<?php echo htmlspecialchars($songs['file_url'] ?? 'default.mp3'); ?>"
                            type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                    <!-- Custom Controls -->
                    <div class="custom-controls">
                        <input type="range" id="seekbar" value="0" class="seekbar">

                        <div class="time-display">
                            <span id="current-time">0:00</span> / <span id="total-duration">0:00</span>
                        </div>

                        <div class="buttons">
                            <button id="rewind" class="control-btn">⏪</button>
                            <button id="play-pause" class="play-btn">▶️</button>
                            <button id="forward" class="control-btn">⏩</button>
                        </div>
                        <br>
                        <div class="section-titles">
                            <h5>
                                <?php echo htmlspecialchars($songs['title'] ?? 'Song Not Found'); ?>
                            </h5>
                        </div>
                    </div>
                    <br>
                    <div class="container">
                        <div id="like-dislike-buttons" style="margin-top: 20px;">
                            <button id="like-btn"
                                style="padding: 10px 20px; background-color: #0372b1; color: white; border:none; border-radius: 5px; cursor:pointer;">
                                Like
                            </button>
                            <button id="dislike-btn"
                                style="padding: 10px 20px; background-color: #dc3545; color: white; border:none; border-radius: 5px; cursor:pointer; margin-left: 10px;">
                                Dislike
                            </button>
                            <a href="listenn.php?id=<?php echo $songs['id']; ?>" class="btn btn-primary" id="like-btn"
                                download>Download</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-3 col-md-12">
                <div class="section-title" style="color: aliceblue;">
                    <h5>Recommended</h5>
                </div>
                <div
                    style="background-color: #393939; padding: 10px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.5); color: white;">
                    <?php
                    $sidebarResult = $conn->query("SELECT id, title, thumbnail_url, likes, views FROM songs WHERE id != $SongId ORDER BY RAND() LIMIT 3");

                    while ($sidebar = $sidebarResult->fetch_assoc()) {
                        echo '<a href="listen.php?id=' . intval($sidebar['id']) . '" class="sidebar-card">';
                        echo '<img src="/thumbnail/' . htmlspecialchars($sidebar['thumbnail_url']) . '" alt="' . htmlspecialchars($sidebar['title']) . '">';
                        echo '<div>';
                        echo '<span style="font-weight:bold;">' . htmlspecialchars($sidebar['title']) . '</span><br />';
                        echo '<small style="color:#ccc;">Likes ' . intval($sidebar['likes']) . '  Views ' . intval($sidebar['views']) . '</small>';
                        echo '</div>';
                        echo '</a>';
                    }
                    ?>
                </div>
            </div>
        </div>
        <br>
        <div class="row">
            <div class="col-lg-8">
                <div class="anime__details__form">
                    <div class="section-title">
                        <h5>Description :</h5>
                    </div>
                    <div
                        style="background-color: #393939; padding: 10px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.5); color: white;">
                        <p style="color: white;">Title:
                            <?php echo nl2br(htmlspecialchars($songs['title'] ?? 'No description available.')); ?>
                        </p>
                        <p style="color: white;">Views:
                            <?php echo nl2br(htmlspecialchars($songs['views'] ?? 'No description available.')); ?>
                        </p>
                        <p style="color: white;">Duration:
                            <?php echo nl2br(htmlspecialchars($songs['duration'] ?? 'No description available.')); ?>
                        </p>
                        <p style="color: white;">Upload Date:
                            <?php echo nl2br(htmlspecialchars($songs['created_at'] ?? 'No description available.')); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Music Section End -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $('#like-btn').click(function() {
            sendVote('like');
        });

        $('#dislike-btn').click(function() {
            sendVote('dislike');
        });

        function sendVote(action) {
            const songId = <?php echo json_encode($songs['id']); ?>;

            $.ajax({
                url: 'vote.php', // or whatever your external file is named
                method: 'POST',
                data: {
                    id: songId,
                    action: action
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#like-count').text(response.likes);
                        $('#dislike-count').text(response.dislikes);
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Something went wrong with the request 💔');
                }
            });
        }
    });
</script>
<script>
    const audio = document.getElementById('audio-player');
    const playPauseBtn = document.getElementById('play-pause');
    const seekbar = document.getElementById('seekbar');
    const forward = document.getElementById('forward');
    const rewind = document.getElementById('rewind');

    playPauseBtn.addEventListener('click', () => {
        if (audio.paused) {
            audio.play();
            playPauseBtn.textContent = '⏸️';
        } else {
            audio.pause();
            playPauseBtn.textContent = '▶️';
        }
    });

    audio.addEventListener('timeupdate', () => {
        seekbar.value = (audio.currentTime / audio.duration) * 100;
    });

    seekbar.addEventListener('input', () => {
        audio.currentTime = (seekbar.value / 100) * audio.duration;
    });

    forward.addEventListener('click', () => {
        audio.currentTime += 10;
    });

    rewind.addEventListener('click', () => {
        audio.currentTime -= 10;
    });

    const currentTimeEl = document.getElementById('current-time');
    const totalDurationEl = document.getElementById('total-duration');

    audio.addEventListener('loadedmetadata', () => {
        totalDurationEl.textContent = formatTime(audio.duration);
    });

    audio.addEventListener('timeupdate', () => {
        seekbar.value = (audio.currentTime / audio.duration) * 100;
        currentTimeEl.textContent = formatTime(audio.currentTime);
    });

    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${minutes}:${secs < 10 ? '0' + secs : secs}`;
    }

    // Seekbar input control
    seekbar.addEventListener('input', () => {
        const seekTo = (seekbar.value / 100) * audio.duration;
        audio.currentTime = seekTo;
    });

    // Keep seekbar in sync with playback
    audio.addEventListener('timeupdate', () => {
        if (!isSeeking) {
            seekbar.value = (audio.currentTime / audio.duration) * 100;
            currentTimeEl.textContent = formatTime(audio.currentTime);
        }
    });

    let isSeeking = false;

    seekbar.addEventListener('mousedown', () => isSeeking = true);
    seekbar.addEventListener('mouseup', (e) => {
        const seekTo = (seekbar.value / 100) * audio.duration;
        audio.currentTime = seekTo;
        isSeeking = false;
    });
</script>


<?php
include 'footer.php';
?>