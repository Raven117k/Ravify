<?php
include 'header.php';
include 'conn.php'; // your DB connection file

// Fetch trending songs from DB
$query = "SELECT * FROM songs ORDER BY views DESC LIMIT 6";
$result = mysqli_query($conn, $query);
?>

<!-- Product Section Begin -->
<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="trending__product">
                    <div class="row">
                        <div class="col-lg-8 col-md-8 col-sm-8">
                            <div class="section-title">
                                <h4>Trending Now:</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="product__item">
                                    <div class="product__item__pic set-bg"
                                        data-setbg="/thumbnail/<?php echo htmlspecialchars($row['thumbnail_url']); ?>">
                                        <div class="view"><i class="fa fa-eye"></i> <?php echo $row['views']; ?></div>
                                    </div>
                                    <div class="product__item__text">
                                    <h5><a href="listen.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h5>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product Section End -->

<?php
include 'footer.php';
?>