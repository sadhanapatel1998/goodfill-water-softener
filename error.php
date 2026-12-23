<?php
ob_start();
?>


<!-- error-section -->
<!-- error-section -->
<section class="error-section centred">

    <figure class="image-layer wow slideInRight animated" data-wow-delay="300ms" data-wow-duration="1500ms">

        <img src="assets/images/icons/bottle-4.png" alt="">

    </figure>

    <div class="auto-container">

        <div class="content-box">

            <h1>404</h1>

            <h2>
                Oops! Page Not Found
            </h2>

            <div class="text">
                The page you are looking for might have been removed,
                renamed, or is temporarily unavailable.
                <br>
                Explore our water purification solutions or return to the homepage.
            </div>

            <div class="btn-box mt-4">

                <a href="/" class="theme-btn style-one">
                    Back To Home
                </a>

            </div>

        </div>

    </div>

</section>
<!-- error-section end -->
<!-- error-section end -->


<?php
$content = ob_get_clean();
require 'layout.php';
?>