<!-- main header -->
<header class="main-header">
    <div class="outer-container">
        <div class="header-upper clearfix">
            <div class="upper-left pull-left clearfix">
                <figure class="logo-box"><a href="index.php"><img src="assets/images/logo.png" alt=""></a></figure>
                <div class="info-box">
                    <div class="box">
                        <div class="icon-box"><i class="flaticon-telephone"></i></div>
                        <div class="text">Get Free Delivery</div>
                        <h3><a href="tel:919971038271">+91 99710 38271</a></h3>
                    </div>
                </div>
            </div>
            <div class="upper-right pull-right clearfix">
                <div class="menu-area pull-left">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler">
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                    </div>
                    <nav class="main-menu navbar-expand-md navbar-light">
                        <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            <?php
                            $current_page = basename($_SERVER['PHP_SELF']);
                            ?>

                            <ul class="navigation clearfix">

                                <li class="<?php echo ($current_page == 'index.php') ? 'current' : ''; ?>">
                                    <a href="index.php">Home</a>
                                </li>

                                <li class="<?php echo ($current_page == 'about-us.php') ? 'current' : ''; ?>">
                                    <a href="about-us.php">About Us</a>
                                </li>

                                <li class="dropdown <?php echo (
                                    $current_page == 'shop.php' ||
                                    $current_page == 'shop-details.php'
                                ) ? 'current' : ''; ?>">

                                    <a href="#">Products</a>
                                    <ul>
                                        <li>
                                            <a href="water-softeners.php">
                                                Water Softeners
                                            </a>
                                        </li>
                                        <li>
                                            <a href="industrial-filters.php">
                                                Industrial Water Filters
                                            </a>
                                        </li>
                                        <li>
                                            <a href="ro-alkaline-water.php">
                                                Alkaline, Ionized & RO Water Systems
                                            </a>
                                        </li>
                                        <li>
                                            <a href="tap-filters.php">
                                                Tap & Shower Filters
                                            </a>
                                        </li>
                                        <li>
                                            <a href="appliance-filters.php">
                                                Appliance Filters
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="<?php echo ($current_page == 'gallery.php') ? 'current' : ''; ?>">
                                    <a href="gallery.php">Gallery</a>
                                </li>

                                <li class="<?php echo ($current_page == 'blog.php') ? 'current' : ''; ?>">
                                    <a href="blog.php">Blog</a>
                                </li>

                                <li class="<?php echo ($current_page == 'contact-us.php') ? 'current' : ''; ?>">
                                    <a href="contact-us.php">Contact Us</a>
                                </li>

                            </ul>
                        </div>
                    </nav>
                </div>
                <div class="menu-right-content pull-left clearfix">
                    <a href="contact-us.php" class="theme-btn style-one">Get a Quote</a>
                </div>
            </div>
        </div>
    </div>

    <!--sticky Header-->
    <div class="sticky-header">
        <div class="auto-container clearfix">
            <figure class="logo-box"><a href="index.php"><img src="assets/images/logo-2.png" alt=""></a></figure>
            <div class="menu-area">
                <nav class="main-menu clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- main-header end -->

<!-- Mobile Menu  -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo"><a href="index.php"><img src="assets/images/logo.png" alt="Logo" title="" style="width: 120px;border-radius:8px;" class="bg-white p-2"></a></div>
        <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
        <div class="contact-info">
            <h4>Contact Info</h4>
            <ul>
                <li>24/4A, top floor, Mall Rd, Old Market, tilak nagar, Tilak Nagar, Delhi, 110018</li>
                <li><a href="tel:+919971038271">+91 99710 38271</a></li>
                <li><a href="mailto:goodfillwatersoftener@gmail.com">goodfillwatersoftener@gmail.com</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                <li><a href="https://www.instagram.com/goodfillwatersoftener/" target="_blank"><span class="fab fa-instagram"></span></a></li>
                <li><a href="https://www.facebook.com/goodfillwatersoftener/" target="_blank"><span class="fab fa-facebook-square"></span></a></li>
                <li><a href="#" target="_blank"><span class="fab fa-pinterest-p"></span></a></li>
                <li><a href="#" target="_blank"><span class="fab fa-instagram"></span></a></li>
                <li><a href="#" target="_blank"><span class="fab fa-youtube"></span></a></li>
            </ul>
        </div>
    </nav>
</div><!-- End Mobile Menu -->