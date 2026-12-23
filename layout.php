<?php
include('seo.php');
require_once('php-mailer.php');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

    <title><?php echo $pageMeta['title']; ?></title>

    <meta name="description" content="<?php echo $pageMeta['description']; ?>">

    <meta name="keywords" content="<?php echo $pageMeta['keywords']; ?>">

    <meta name="robots" content="<?php echo $pageMeta['robots']; ?>">

    <?php if (!empty($pageMeta['canonical'])) { ?>
        <link rel="canonical" href="<?php echo $pageMeta['canonical']; ?>">
    <?php } ?>


    <!-- Fav Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon/favicon-16x16.png">
    <link rel="manifest" href="assets/images/favicon/site.webmanifest">

    <!-- Google Fonts -->
    <!-- <link href="assets/css?family=PT+Sans:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="assets/css-1?family=Playfair+Display:400,400i,700,700i,900,900i&display=swap" rel="stylesheet"> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Outfit:wght@100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">

    <!-- Stylesheets -->
    <link href="assets/css/font-awesome-all.css" rel="stylesheet">
    <link href="assets/css/flaticon.css" rel="stylesheet">
    <link href="assets/css/owl.css" rel="stylesheet">
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="assets/css/animate.css" rel="stylesheet">
    <link href="assets/css/imagebg.css" rel="stylesheet">
    <link href="assets/css/color.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">

</head>


<!-- page wrapper -->

<body class="boxed_wrapper">

    <!-- preloader -->
    <div class="preloader"></div>
    <!-- preloader -->

    <?php require_once("include/header.php"); ?>
    <?= $content ?? ''; ?>
    <?php require_once("include/footer.php"); ?>


    <!--Scroll to top-->
    <button class="scroll-top scroll-to-target" data-target="html">
        <span class="fas fa-angle-up"></span>
    </button>

    <!-- Floating Water Drop Buttons -->

    <div class="gf-floating-buttons">
        <!-- Call -->
        <a href="tel:+919971038271" class="gf-float-btn call-btn">
            <i class="fa fa-phone" style="font-size: 18px;"></i>
            <span class="ripple"></span>
        </a>


        <!-- WhatsApp -->
        <a href="https://wa.me/919971038271" target="_blank" class="gf-float-btn whatsapp-btn">
            <i class="fab fa-whatsapp"></i>
            <span class="ripple"></span>
        </a>
    </div>


    <!-- jequery plugins -->
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/validation.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/scrollbar.js"></script>

    <!-- main-js -->
    <script src="assets/js/script.js"></script>

    <!-- =========================
    PRODUCT ENQUIRY MODAL
========================= -->

    <div id="productEnquiryModal">
        <div class="gf-modal-box">
            <span class="gf-close-modal">&times;</span>
            <div class="row">
                <!-- Left -->
                <div class="col-lg-5">
                    <div class="gf-product-image">
                        <img id="modalProductImage" src="" alt="">
                    </div>
                </div>

                <!-- Right -->
                <div class="col-lg-7">
                    <div class="gf-form-box">
                        <h3>Product Enquiry</h3>
                        <form method="POST" action="">

                            <div class="row">

                                <div class="col-md-6 px-2">

                                    <div class="form-group">

                                        <input type="text" name="name" placeholder="Your Name"
                                            value="<?php echo $name; ?>">

                                        <span class="text-danger">
                                            <?php echo $nameErr; ?>
                                        </span>

                                    </div>

                                </div>


                                <div class="col-md-6 px-2">

                                    <div class="form-group">

                                        <input type="email" name="email" placeholder="Email Address"
                                            value="<?php echo $email; ?>">

                                        <span class="text-danger">
                                            <?php echo $emailErr; ?>
                                        </span>

                                    </div>

                                </div>


                                <div class="col-md-6 px-2">

                                    <div class="form-group">

                                        <input type="text" name="phone" placeholder="Phone Number"
                                            value="<?php echo $phone; ?>">

                                        <span class="text-danger">
                                            <?php echo $phoneErr; ?>
                                        </span>

                                    </div>

                                </div>


                                <div class="col-md-6 px-2">

                                    <div class="form-group">

                                        <input type="text" id="modalProductName" name="subject" readonly
                                            value="<?php echo $subject; ?>">

                                        <span class="text-danger">
                                            <?php echo $subjectErr; ?>
                                        </span>

                                    </div>

                                </div>


                                <div class="col-md-12 px-2">

                                    <div class="form-group">

                                        <textarea name="message"
                                            placeholder="Your Message"><?php echo $message; ?></textarea>

                                        <span class="text-danger">
                                            <?php echo $messageErr; ?>
                                        </span>

                                    </div>

                                </div>

                            </div>

                            <button type="submit" class="theme-btn style-one">

                                Send Enquiry

                            </button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        const enquiryBtns = document.querySelectorAll('.open-enquiry-modal');
        const modal = document.getElementById('productEnquiryModal');
        const modalImage = document.getElementById('modalProductImage');
        const modalProductName = document.getElementById('modalProductName');
        const closeModal = document.querySelector('.gf-close-modal');
        enquiryBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                const productName = this.getAttribute('data-product');
                const productImage = this.getAttribute('data-image');
                modal.style.display = 'flex';
                modalProductName.value = productName;
                modalImage.src = productImage;
            });
        });

        closeModal.addEventListener('click', function () {
            modal.style.display = 'none';
        });

        window.addEventListener('click', function (e) {
            if (e.target == modal) {
                modal.style.display = 'none';
            }
        });
    </script>

</body>

</html>