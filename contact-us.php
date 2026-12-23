<?php
ob_start();
 require_once('php-mailer.php');
?>
<!--Page Title-->
<section class="page-title centred" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <h1>Contact Us</h1>
            <ul class="bread-crumb clearfix d-flex align-center justify-content-center">
                <li style="color:#fff">
                    <a href="index.php" style="color:#fff">
                        <i class="fas fa-home"></i> Home
                    </a>
                    &nbsp; / &nbsp;
                </li>
                <li style="color:#fff">Contact Us</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->

<!-- contact-section -->
<section class="contact-section sec-pad">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="col-lg-4 col-md-12 col-sm-12 info-column">
                <div class="info-box">
                    <h2 class="title-text">Contact Information</h2>
                    <ul class="info-list clearfix wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <li><i class="fas fa-phone"></i><strong>Call Us</strong> <a href="tel:+919971038271">+91 99710 38271</a></li>
                        <li><i class="fas fa-map-marker-alt"></i>24/4A, top floor, Mall Rd, Old Market, tilak nagar, Tilak Nagar, Delhi, India, 110018</li>
                        <li><i class="fas fa-envelope"></i><strong>E-mail</strong> <a
                                href="mailto:goodfillwatersoftener@gmail.com">goodfillwatersoftener@gmail.com</a></li>
                        <li><i class="fas fa-clock"></i>Sunday-Monday: 9:30 am–7:30 pm</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8 col-md-12 col-sm-12 inner-column">
                <div class="inner-box">
                    <h2 class="title-text">Send a Message</h2>
                    <div class="form-inner">
                        <form method="POST" action="">

                            <div class="row clearfix">

                                <div class="col-lg-6 form-group">
                                    <label>Your Name</label>

                                    <input type="text" name="name" value="<?php echo $name; ?>">

                                    <span class="text-danger">
                                        <?php echo $nameErr; ?>
                                    </span>

                                </div>


                                <div class="col-lg-6 form-group">

                                    <label>Email address</label>

                                    <input type="email" name="email" value="<?php echo $email; ?>">

                                    <span class="text-danger">
                                        <?php echo $emailErr; ?>
                                    </span>

                                </div>


                                <div class="col-lg-6 form-group">

                                    <label>Phone</label>

                                    <input type="text" name="phone" value="<?php echo $phone; ?>">

                                    <span class="text-danger">
                                        <?php echo $phoneErr; ?>
                                    </span>

                                </div>


                                <div class="col-lg-6 form-group">

                                    <label>Subject</label>

                                    <input type="text" name="subject" value="<?php echo $subject; ?>">

                                    <span class="text-danger">
                                        <?php echo $subjectErr; ?>
                                    </span>

                                </div>


                                <div class="col-lg-12 form-group">

                                    <label>Message</label>

                                    <textarea name="message"><?php echo $message; ?></textarea>

                                    <span class="text-danger">
                                        <?php echo $messageErr; ?>
                                    </span>

                                </div>

                                <div class="col-lg-6 form-group message-btn">
                                    <button type="submit">
                                        Submit Now
                                    </button>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- contact-section end -->

<!-- map-section -->
<section class="map-section">
    <div class="google-map-area">
        <iframe class="w-100"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224112.61618741127!2d76.78894042968749!3d28.63696544017949!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d052cb53fc97d%3A0x17b959a86e166946!2sGOODFILL%20WATER%20SOFTENER!5e0!3m2!1sen!2sin!4v1778652377002!5m2!1sen!2sin"
            height="450" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>
<!-- map-section end -->


<?php
$content = ob_get_clean();
require 'layout.php';
?>