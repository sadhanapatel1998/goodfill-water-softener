<?php
ob_start();
include('include/data.php');
?>
<!--Page Title-->
<section class="page-title centred" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <h1>Gallery</h1>
            <ul class="bread-crumb clearfix d-flex align-center justify-content-center">
                <li style="color:#fff">
                    <a href="index.php" style="color:#fff">
                        <i class="fas fa-home"></i> Home
                    </a>
                    &nbsp; / &nbsp;
                </li>
                <li style="color:#fff">Gallery</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->


<!-- Gallery Section -->
<section class="goodfill-gallery-section sec-pad">
    <div class="auto-container">

        <div class="sec-title centred mb-5">
            <span>Our Media Gallery</span>
            <h1 class="remove-before">Photos & Videos</h1>
        </div>

        <div class="row clearfix">
            <?php foreach ($gallery_images as $image) { ?>
                <div class="col-lg-3 col-md-3 col-sm-6 col-6 gallery-block">
                    <div class="gallery-item">
                        <a data-fancybox="goodfill-gallery" href="assets/images/gallery/<?php echo $image; ?>">
                            <img src="assets/images/gallery/<?php echo $image; ?>" alt="">
                            <div class="overlay-box">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require 'layout.php';
?>