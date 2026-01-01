<?php
include 'header.php';
include 'conn.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$searchQuery = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

$sql = "SELECT * FROM songs WHERE title LIKE '%$searchQuery%'";
$result = $conn->query($sql);
?>
<style>
    h3{
        color: white;
    }
</style>

<div class="container pt-5">
    <h3>All Music :</h3>
    <br>
    <div class="row">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg" data-setbg="/thumbnail/' . htmlspecialchars($row['thumbnail_url']) . '">
                            <div class="comment"><i class="fa fa-comments"></i></div>
                            <div class="view"><i class="fa fa-eye"></i> ' . $row['views'] . '</div>
                        </div>
                        <div class="product__item__text">
                            <h5><a href="listen.php?id=' . $row['id'] . '">' . htmlspecialchars($row['title']) . '</a></h5>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<p>No results found.</p>';
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
