<?php
ob_start();
?>


<!-- thankyou-section -->
<section class="error-section centred">

    <figure class="image-layer wow slideInRight animated"
        data-wow-delay="300ms"
        data-wow-duration="1500ms">

        <img src="assets/images/icons/bottle-4.png" alt="">

    </figure>

    <div class="auto-container">

        <div class="content-box">

            <h1>
                <i class="fas fa-check-circle"></i>
            </h1>

            <h2>
                Thank You For Your Enquiry!
            </h2>

            <div class="text">
                Your enquiry has been submitted successfully.
                Our team will contact you shortly with the best
                water purification solution for your needs.
            </div>

            <div class="btn-box mt-4">

                <a href="index.php" class="theme-btn style-one">
                    Back To Home
                </a>

            </div>

        </div>

    </div>

</section>
<!-- thankyou-section end -->


<?php
$content = ob_get_clean();
require 'layout.php';
?>

