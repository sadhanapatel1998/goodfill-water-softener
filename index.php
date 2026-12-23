<?php
ob_start();
include('include/data.php');
?>
<!-- main-slider -->
<section class="main-slider">
    <div class="pattern-layer" style="background-image: url(assets/images/icons/pattern-1.png);"></div>
    <div class="main-slider-carousel owl-carousel owl-theme">
        <div class="slide pb-0">
            <img src="assets/images/main-slider/banner-1.jpg" alt="Banner 1">
        </div>

        <div class="slide">
            <img src="assets/images/main-slider/banner-2.jpg" alt="Banner 2">
        </div>
    </div>
</section>
<!-- main-slider end -->

<!-- feature-section -->
<section class="feature-section pt-0">
    <div class="border-shap">
        <div class="border-3" style="background-image: url(assets/images/icons/border-3.png);"></div>
    </div>
    <div class="auto-container">
        <div class="inner-content">
            <div class="row clearfix">

                <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-one wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box wow slideInDown" data-wow-delay="250ms" data-wow-duration="1500ms">
                                <i class="flaticon-drop-leaf-table"></i>
                            </div>
                            <h3><a href="#">100% Pure Water</a></h3>
                            <div class="text">
                                Enjoy cleaner, softer, and healthier water with advanced purification technology
                                designed for modern homes.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-one wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box wow slideInDown" data-wow-delay="250ms" data-wow-duration="1500ms">
                                <i class="flaticon-water"></i>
                            </div>
                            <h3><a href="#">Advanced Filtration</a></h3>
                            <div class="text">
                                Multi-stage filtration removes hardness, impurities, and harmful particles for safe
                                everyday usage.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-one wow fadeInLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box wow slideInDown" data-wow-delay="250ms" data-wow-duration="1500ms">
                                <i class="flaticon-teardrop"></i>
                            </div>
                            <h3><a href="#">Scale Protection</a></h3>
                            <div class="text">
                                Protect your appliances, pipelines, and bathroom fittings from hard water damage and
                                scaling.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                    <div class="feature-block-one wow fadeInLeft" data-wow-delay="900ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="icon-box wow slideInDown" data-wow-delay="250ms" data-wow-duration="1500ms">
                                <i class="flaticon-water-barrel"></i>
                            </div>
                            <h3><a href="#">Trusted Quality</a></h3>
                            <div class="text">
                                Reliable and high-performance water softener systems crafted for long-lasting efficiency
                                and purity.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- feature-section end -->

<!-- about-section  -->
<section class="about-section">
    <div class="large-container">
        <div class="row clearfix">
            <div class="col-lg-6 col-md-6 col-sm-12 content-column">
                <div id="content_block_two">
                    <div class="content-box">

                        <div class="sec-title">

                            <h1>
                                Trusted Water Purification Solutions
                            </h1>

                        </div>

                        <div class="text">
                            GoodFill is committed to delivering advanced water purification
                            and filtration systems designed for homes, businesses, and industries.
                            Our innovative technology ensures safe, clean, and healthy water
                            while improving taste and removing harmful impurities effectively.
                        </div>

                        <div class="text">
                            With years of experience and trusted customer service,
                            GoodFill provides reliable RO systems, water softeners,
                            industrial filtration plants, and customized water treatment
                            solutions tailored to every requirement.
                        </div>

                        <div class="bold-text">
                            Need expert guidance for your water solution?
                        </div>

                        <div class="phone">
                            <i class="flaticon-telephone"></i>

                            <a href="tel:919971038271">
                                +91 99710 38271
                            </a>
                        </div>

                        <div class="link">
                            <a href="about-us.php">
                                Learn More About GoodFill
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 inner-column">
                <div class="about-image-box">
                    <img src="assets/images/about/about.jpg" alt="About Image" class="rounded-4">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about-section end -->

<!-- product-section -->
<section class="delivery-section bg-color-1">
    <div class="border-shap">
        <div class="border-1" style="background-image: url(assets/images/icons/border-1.png);"></div>
        <div class="border-2" style="background-image: url(assets/images/icons/border-2.png);"></div>
    </div>
    <div class="large-container">
        <div class="top-title clearfix">

            <div class="title-inner">
                <div class="sec-title">
                    <span class="text-start">
                        Premium Water Solutions
                    </span>

                    <h1>
                        Products We Offer
                    </h1>
                </div>
            </div>

            <div class="text-inner">
                <div class="text">
                    Discover advanced water purification and filtration systems designed for homes,
                    apartments, villas, commercial spaces, and industrial use. GoodFill products
                    deliver clean, safe, and healthy water with reliable performance and modern technology.
                </div>
            </div>

        </div>
        <div class="inner-content">
            <div class="three-column-carousel owl-carousel owl-theme owl-nav-none">
                <?php foreach ($products as $item): ?>
                    <div class="single-shop-block">
                        <div class="inner-box">
                            <div class="border-one"></div>
                            <div class="border-two"></div>
                            <figure class="image-box">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>">
                            </figure>
                            <div class="content-box">
                                <span class="size">
                                    <?php echo $item['subtitle']; ?>
                                </span>
                                <h3>
                                    <a href="<?php echo $item['link']; ?>">
                                        <?php echo $item['title']; ?>
                                    </a>
                                </h3>
                                <div class="cart-btn">
                                    <a href="<?php echo $item['link']; ?>">
                                        SHOP NOW
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<!-- product-section end -->

<!-- composition-section -->
<section class="composition-section">
    <div class="auto-container">

        <div class="sec-title text-center">
            <span>Why Choose Us</span>
            <h1>Why GoodFill Is Trusted</h1>
        </div>

        <div class="upper-content">
            <div class="row clearfix">

                <!-- Left Content -->
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 left-column">
                    <div class="inner-box">
                        <div class="single-item wow slideInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <figure class="icon-box">
                                <span>24</span>
                                <img src="assets/images/icons/water-drop-1.png" alt="">
                            </figure>
                            <h3>24/7 Support</h3>
                            <h5>Always Available</h5>
                            <div class="text px-0">
                                Our expert support team is available anytime to assist
                                you with installation, service, and maintenance.
                            </div>
                        </div>

                        <div class="single-item wow slideInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <figure class="icon-box">
                                <span>99%</span>
                                <img src="assets/images/icons/water-drop-1.png" alt="">
                            </figure>
                            <h3>High Purity</h3>
                            <h5>Healthy Drinking Water</h5>
                            <div class="text px-0">
                                GoodFill systems provide clean and crystal-clear water
                                for healthier living and better protection.
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Center Image -->
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 image-column">
                    <div class="image-box">
                        <div class="pattern-bg" style="background-image: url(assets/images/icons/pattern-2.png);"></div>
                        <figure class="image wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <img src="assets/images/resource/water-glass-1.png" alt="">
                        </figure>
                    </div>
                </div>


                <!-- Right Content -->
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 right-column">
                    <div class="inner-box">
                        <div class="single-item wow slideInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                            <figure class="icon-box">
                                <span>99%</span>
                                <img src="assets/images/icons/water-drop-1.png" alt="">
                            </figure>
                            <h3>High Purity</h3>
                            <h5>Healthy Drinking Water</h5>
                            <div class="text px-0">
                                GoodFill systems provide clean and crystal-clear water
                                for healthier living and better protection.
                            </div>

                        </div>

                        <div class="single-item wow slideInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                            <figure class="icon-box">
                                <span>RO</span>
                                <img src="assets/images/icons/water-drop-1.png" alt="">
                            </figure>
                            <h3>Advanced Filtration</h3>
                            <h5>Pure & Safe Water</h5>

                            <div class="text px-0">
                                Our multi-stage purification systems remove impurities,
                                hardness, and harmful particles effectively.
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- Counter Section -->
        <div class="lower-content clearfix">
            <div class="single-item wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                <h3>5000+</h3>
                <h5>Happy Customers</h5>
            </div>

            <div class="single-item wow slideInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <h3>250+</h3>
                <h5>Projects Completed</h5>
            </div>

            <div class="single-item wow slideInUp" data-wow-delay="400ms" data-wow-duration="1500ms">
                <h3>10+</h3>
                <h5>Years Experience</h5>
            </div>

            <div class="single-item wow slideInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                <h3>100%</h3>
                <h5>Quality Assurance</h5>
            </div>
        </div>
    </div>
</section>
<!-- composition-section end -->


<!-- filtration-process -->
<section class="filtration-process bg-color-2">
    <div class="bg-pattern" style="background-image: url(assets/images/icons/pattern-3.jpeg);"></div>
    <div class="border-shap">
        <div class="border-1" style="background-image: url(assets/images/icons/border-5.png);"></div>
    </div>
    <div class="auto-container">
        <!-- Section Title -->
        <div class="top-title clearfix">
            <div class="title-inner">
                <div class="sec-title">
                    <span class="text-white">
                        Advanced Water Purification Technology
                    </span>
                    <h1>
                        Our Water Treatment Process
                    </h1>
                </div>
            </div>

            <div class="text-inner">

                <div class="text">
                    GoodFill uses advanced multi-stage filtration technology
                    to remove impurities, harmful chemicals, and hardness,
                    delivering pure, healthy, and crystal-clear water
                    for homes and industries.
                </div>

            </div>

        </div>


        <!-- Process Cards -->
        <div class="row clearfix">

            <!-- Item -->
            <div class="col-lg-4 col-md-6 col-sm-12 single-column">
                <div class="single-item wow slideInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="icon-box" style="background-image: url(assets/images/icons/icon-bg-1.png);">
                            <i class="flaticon-water-1"></i>
                        </div>
                        <h3>
                            <a href="#">
                                Sediment & Impurity Removal
                            </a>
                        </h3>
                        <div class="text">
                            Removes dust, sand, rust particles, and other impurities
                            from water through advanced pre-filtration technology.
                        </div>
                    </div>
                </div>
            </div>


            <!-- Item -->
            <div class="col-lg-4 col-md-6 col-sm-12 single-column">
                <div class="single-item wow slideInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="icon-box" style="background-image: url(assets/images/icons/icon-bg-1.png);">
                            <i class="flaticon-water-4"></i>
                        </div>
                        <h3>
                            <a href="#">
                                RO Purification & Sterilization
                            </a>
                        </h3>
                        <div class="text">
                            Advanced RO membranes and UV sterilization
                            eliminate bacteria, viruses, and harmful contaminants.
                        </div>
                    </div>
                </div>
            </div>


            <!-- Item -->
            <div class="col-lg-4 col-md-6 col-sm-12 single-column">
                <div class="single-item wow slideInUp" data-wow-delay="600ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="icon-box" style="background-image: url(assets/images/icons/icon-bg-1.png);">
                            <i class="flaticon-water-3"></i>
                        </div>
                        <h3>
                            <a href="#">
                                Mineral Enhancement & Freshness
                            </a>
                        </h3>
                        <div class="text">
                            Essential minerals are balanced to improve taste,
                            freshness, and provide healthier drinking water.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- filtration-process end -->

<!-- faq-section -->
<section class="faq-section bg-color-1">
    <div class="auto-container">
        <h2 class="faq-title">
            Frequently Asked Questions
        </h2>
        <div class="row clearfix">
            <!-- Image Column -->
            <div class="col-lg-5 col-md-12 col-sm-12 inner-column">
                <div class="inner-box">
                    <img src="assets/images/main-slider/img-2.png" alt="GoodFill Water Purification">
                </div>
            </div>
            <!-- FAQ Column -->
            <div class="col-lg-7 col-md-12 col-sm-12 inner-column">
                <div class="inner-box">
                    <div class="faq-content">
                        <ul class="accordion-box active-block">
                            <!-- FAQ 1 -->
                            <li class="accordion block">
                                <div class="acc-btn active">
                                    <div class="icon-outer">
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                    <h3>
                                        Why should I install a water purifier?
                                    </h3>
                                </div>
                                <div class="acc-content current">
                                    <div class="content">
                                        <div class="text">
                                            A water purifier removes harmful impurities,
                                            bacteria, chemicals, and contaminants to provide
                                            safe, healthy, and clean drinking water for your family.
                                        </div>
                                    </div>
                                </div>
                            </li>


                            <!-- FAQ 2 -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer">
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                    <h3>
                                        What types of water solutions does GoodFill provide?
                                    </h3>
                                </div>
                                <div class="acc-content">
                                    <div class="content">

                                        <div class="text">
                                            GoodFill offers RO systems, water softeners,
                                            industrial filtration plants, alkaline water systems,
                                            and customized water treatment solutions.
                                        </div>

                                    </div>
                                </div>
                            </li>


                            <!-- FAQ 3 -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer">
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                    <h3>
                                        How often should filters be replaced?
                                    </h3>
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                            Filter replacement depends on water quality
                                            and usage, but generally filters should be
                                            replaced every 6 to 12 months for optimal performance.
                                        </div>
                                    </div>
                                </div>
                            </li>

                            <!-- FAQ 4 -->
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer">
                                        <i class="fas fa-angle-right"></i>
                                    </div>
                                    <h3>
                                        Does GoodFill provide installation and support?
                                    </h3>
                                </div>

                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                            Yes, we provide professional installation,
                                            maintenance, and customer support services
                                            to ensure long-lasting performance of your system.
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- faq-section end -->

<!-- testimonial-section  -->
<section class="testimonial-section pb-0">
    <div class="auto-container">
        <div class="top-title clearfix">
            <div class="title-inner">
                <div class="sec-title">
                    <span>
                        Our Testimonials
                    </span>
                    <h1>
                        What Our Clients Say
                    </h1>
                </div>
            </div>
            <div class="text-inner">
                <div class="text">
                    GoodFill is trusted by homes, offices, and industries
                    for delivering advanced water purification systems,
                    reliable service, and high-quality water solutions.
                </div>
            </div>
        </div>


        <div class="inner-content">
            <div class="client-testimonial-carousel owl-carousel owl-theme owl-dots-none">
                <!-- Testimonial -->
                <div class="testimonial-content">
                    <div class="inner-box">
                        <div class="text">
                            GoodFill provided us with an excellent RO water solution for
                            our office. The water quality has improved significantly and
                            their support team is always responsive and professional.
                        </div>
                        <div class="author-info">
                            <h5 class="name">
                                Navjot Kaur
                            </h5>
                            <span class="designation">
                                Office Manager
                            </span>
                        </div>
                    </div>
                </div>


                <!-- Testimonial -->
                <div class="testimonial-content">
                    <div class="inner-box">
                        <div class="text">
                            We installed a GoodFill water softener for our home and the
                            results are amazing. The water feels cleaner, appliances work
                            better, and installation was completed perfectly on time.
                        </div>
                        <div class="author-info">
                            <h5 class="name">
                                Virendra Kumar
                            </h5>
                            <span class="designation">
                                Home Owner
                            </span>
                        </div>
                    </div>
                </div>


                <!-- Testimonial -->
                <div class="testimonial-content">
                    <div class="inner-box">
                        <div class="text">
                            Their industrial filtration system helped improve water quality
                            in our factory operations. GoodFill delivered a reliable solution
                            with excellent maintenance support and professional guidance.
                        </div>
                        <div class="author-info">
                            <h5 class="name">
                                Santosh
                            </h5>
                            <span class="designation">
                                Factory Supervisor
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!--Client Thumbs Carousel-->
            <div class="client-thumb-outer">
                <div class="client-thumbs-carousel owl-carousel owl-theme owl-dots-none owl-nav-none">
                    <div class="thumb-item">
                        <figure class="thumb-box">
                            <img src="assets/images/resource/testimonial-1.png" alt="">
                        </figure>
                    </div>
                    <div class="thumb-item">
                        <figure class="thumb-box">
                            <img src="assets/images/resource/testimonial-2.png" alt="">
                        </figure>
                    </div>
                    <div class="thumb-item">
                        <figure class="thumb-box">
                            <img src="assets/images/resource/testimonial-3.png" alt="">
                        </figure>
                    </div>
                    <div class="thumb-item">
                        <figure class="thumb-box">
                            <img src="assets/images/resource/testimonial-1.png" alt="">
                        </figure>
                    </div>
                    <div class="thumb-item">
                        <figure class="thumb-box">
                            <img src="assets/images/resource/testimonial-2.png" alt="">
                        </figure>
                    </div>
                    <div class="thumb-item">
                        <figure class="thumb-box">
                            <img src="assets/images/resource/testimonial-3.png" alt="">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="video-style-two">
        <figure class="image-layer wow slideInRight animated" data-wow-delay="300ms" data-wow-duration="1500ms"
            style="visibility: visible; animation-duration: 1500ms; animation-delay: 300ms; animation-name: slideInRight;">
            <img src="assets/images/icons/bottle-4.png" alt="">
        </figure>
    </div>
</section>
<!-- testimonial-section end -->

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