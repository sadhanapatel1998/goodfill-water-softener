<?php
ob_start();
?>
<!--Page Title-->
<section class="page-title centred" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <h1>Blogs</h1>
            <ul class="bread-crumb clearfix d-flex align-center justify-content-center">
                <li style="color:#fff">
                    <a href="index.php" style="color:#fff">
                        <i class="fas fa-home"></i> Home
                    </a>
                    &nbsp; / &nbsp;
                </li>
                <li style="color:#fff">Blogs</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->


<!-- news-section -->
<section class="news-section">
    <div class="large-container">
        <div class="top-title clearfix">
            <div class="title-inner">
                <div class="sec-title">
                    <span>
                        Latest Blogs
                    </span>
                    <h1>
                        Water Purification Insights
                    </h1>
                </div>
            </div>
            <div class="text-inner">
                <div class="text">
                    Explore useful tips, guides, and latest updates about
                    water purification systems, healthy drinking water,
                    and advanced filtration technologies.
                </div>
            </div>
        </div>


        <div class="row clearfix">
            <!-- Blog 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                <div class="news-block-one wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <figure class="image-box">
                            <a href="javascript:void(0);">
                                <img src="assets/images/blog/1.jpg" alt="">
                            </a>
                        </figure>
                        <div class="lower-content">
                            <div class="inner">
                                <h2>
                                    <a href="javascript:void(0);">
                                        Benefits of Installing a Water Softener at Home
                                    </a>
                                </h2>
                                <div class="text px-0">
                                    Discover how water softeners help protect pipelines,
                                    appliances, and improve water quality for daily use...
                                </div>
                                <div class="lower-box clearfix">
                                    <div class="btn-box pull-left">
                                        <a href="javascript:void(0);">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Blog 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                <div class="news-block-one wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <figure class="image-box">
                            <a href="javascript:void(0);">
                                <img src="assets/images/blog/2.jpg" alt="">
                            </a>
                        </figure>
                        <div class="lower-content">
                            <div class="inner">
                                <h2>
                                    <a href="javascript:void(0);">
                                        Why RO Water Purifiers Are Important for Health
                                    </a>
                                </h2>
                                <div class="text px-0">
                                    Learn how RO purification systems remove impurities,
                                    bacteria, and harmful contaminants from water...
                                </div>
                                <div class="lower-box clearfix">
                                    <div class="btn-box pull-left">
                                        <a href="javascript:void(0);">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Blog 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                <div class="news-block-one wow fadeInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <figure class="image-box">
                            <a href="javascript:void(0);">
                                <img src="assets/images/blog/3.jpg" alt="">
                            </a>
                        </figure>
                        <div class="lower-content">
                            <div class="inner">
                                <h2>
                                    <a href="javascript:void(0);">
                                        Industrial Water Filtration Systems Explained
                                    </a>
                                </h2>
                                <div class="text px-0">
                                    Understand the importance of industrial filtration
                                    systems for factories and commercial applications...
                                </div>
                                <div class="lower-box clearfix">
                                    <div class="btn-box pull-left">
                                        <a href="javascript:void(0);">
                                            Read More
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- news-section end -->





<?php
$content = ob_get_clean();
require 'layout.php';
?>