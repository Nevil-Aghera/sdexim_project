<?php 
// Prevent caching to guarantee dynamic product updates
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Include the database connection file
include 'include/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- title start  -->    
    <?php include ('include/title.php'); ?>
    <!-- title end  -->

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,900;9..40,1000&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500&amp;display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/vendors/bootstrap-select/bootstrap-select.min.css" />
    <link rel="stylesheet" href="assets/vendors/animate/animate.min.css" />
    <link rel="stylesheet" href="assets/vendors/fontawesome/css/all.min.css" />
    <link rel="stylesheet" href="assets/vendors/jquery-ui/jquery-ui.css" />
    <link rel="stylesheet" href="assets/vendors/jarallax/jarallax.css" />
    <link rel="stylesheet" href="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.min.css" />
    <link rel="stylesheet" href="assets/vendors/nouislider/nouislider.pips.css" />
    <link rel="stylesheet" href="assets/vendors/tiny-slider/tiny-slider.css" />
    <link rel="stylesheet" href="assets/vendors/floens-icons/style.css" />
    <link rel="stylesheet" href="assets/vendors/swiper/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="assets/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/vendors/owl-carousel/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/vendors/slick/slick.css" />

    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/floens.css" />
    <link rel="stylesheet" href="assets/css/custom.css?v=<?php echo time(); ?>" />
</head>

<body class="custom-cursor">

         <!-- header part start  -->
         <?php include ('include/Index-header.php'); ?>
        <!-- header part end  -->

        <!-- main slider start -->
        <section class="main-slider-three hero-slider">
          
            <div class="main-slider-three__border-ain-slider-three__border-right"></div>
            <!-- /.main-slider-three__border-right -->
            <div class="main-slider-three__botop"></div><!-- /.main-slider-three__border-top -->
            <div class="mrder-left"></div><!-- /.main-slider-three__border-left -->
                    <div class=" page-header">
                    <div class="page-header__bg "
                        style="background-image: url(assets/images/backgrounds/page-header-bg-1-1.png);"></div>
                    <!-- /.main-slider-three__bg -->
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12 col-lg-8 mx-auto">
                                <div class="main-slider-three__content">                           
                                <h3 class="page-header__title">Contact</h3>
                                    <ul class="floens-breadcrumb list-unstyled">
                                        <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
                                        <li><span>Contact</span></li>
                                    </ul><!-- /.thm-breadcrumb list-unstyled -->
                                    <!-- /.main-slider-three__title -->
                                </div><!-- /.main-slider-three__content -->
                            </div><!-- /.col-md-10 -->
                        </div><!-- /.row -->
                    </div><!-- /..container -->
                </div><!-- /.main-slider-three__item -->
            </div><!-- /.main-slider-three__carousel -->
        </section><!-- /.main-slider-three -->
        <!-- main slider end -->


        <!-- contact start -->
        <section class="contact-one section-space-bottom page-top-space">
            <div class="contact-one__bg" style="background-image: url('assets/images/backgrounds/contact-bg-1.png');">
            </div><!-- /.contact-one__bg -->
            <div class="container">
                <div class="row gutter-y-40">
                    <div class="col-lg-6">
                        <div class="contact-one__content">
                            <div class="sec-title sec-title--border">

                                <h6 class="sec-title__tagline">contact</h6><!-- /.sec-title__tagline -->

                                <h3 class="sec-title__title">Reach out & <br> Connect with Us</h3>
                                <!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->


                            <p class="contact-one__text">At SD Exim Export, our vision is to provide reliable agricultural products such as garlic, rice, groundnut, millet, onion, and cumin. We are committed to maintaining the highest quality standards to become a trusted partner globally.</p><!-- /.contact-one__text -->
                            <div class="contact-one__info wow fadeInUp" data-wow-duration="1500ms"
                                data-wow-delay="00ms">
                                <div class="contact-one__info__bg"
                                    style="background-image: url('assets/images/shapes/contact-info-bg.png');"></div>
                                <!-- /.contact-one__info__bg -->
                                <div class="contact-one__info__content">
                                <div class="contact-one__info__item">
                                        <div class="contact-one__info__item__inner">
                                            <div class="contact-one__info__icon">
                                                <span class="icon-location"></span>
                                            </div><!-- /.contact-one__info__icon -->
                                            <address class="contact-one__info__text"><a
                                                    href="https://www.google.com/maps?q=Gondal+Road,+Rajkot,+Gujarat" target="_blank" rel="noopener noreferrer">12, Export House, Gondal Road, Rajkot. Gujarat, India</a></address>
                                            <!-- /.contact-one__info__text -->
                                        </div><!-- /.contact-one__info__item__inner -->
                                    </div><!-- /.contact-one__info__item -->
                                    <div class="contact-one__info__item">
                                        <div class="contact-one__info__item__inner">
                                            <div class="contact-one__info__icon">
                                                <span class="icon-paper-plane"></span>
                                            </div><!-- /.contact-one__info__icon -->
                                            <p class="contact-one__info__text"><a
                                                    href="mailto:Sdimportexport111@gmail.com">Sdimportexport111@gmail.com</a></p>
                                            <!-- /.contact-one__info__text -->
                                        </div><!-- /.contact-one__info__item__inner -->
                                    </div><!-- /.contact-one__info__item -->
                                    <div class="contact-one__info__item">
                                        <div class="contact-one__info__item__inner">
                                            <div class="contact-one__info__icon">
                                                <span class="icon-phone-call"></span>
                                            </div><!-- /.contact-one__info__icon -->
                                            <p class="contact-one__info__text"><a href="tel:+9100305640669">+91 97265 79997</a></p><!-- /.contact-one__info__text -->
                                        </div><!-- /.contact-one__info__item__inner -->
                                    </div><!-- /.contact-one__info__item -->                                                                    
                                </div><!-- /.contact-one__info__content -->
                                <img src="assets/images/shapes/contact-shape-1-1.png" alt="contact image"
                                    class="contact-one__info__image">
                            </div><!-- /.contact-one__info -->
                        </div><!-- /.contact-one__content -->
                    </div><!-- /.col-xl-6 -->
                    <div class="col-lg-6">
                        <form class="contact-one__form contact-form-validated form-one wow fadeInUp"
                            action="send_contact.php" method="post">
                            <div class="contact-one__form__bg"
                                style="background-image: url('assets/images/shapes/contact-info-form-bg.png');"></div>
                            <!-- /.contact-one__form__bg -->
                            <div class="contact-one__form__top">
                                <h2 class="contact-one__form__title">Get In Touch With Us And Enjoy <br>
                                    Top-Notch Support</h2><!-- /.contact-one__form__title -->
                            </div><!-- /.contact-one__form__top -->
                            <div class="form-one__group form-one__group--grid">
                                <div class="form-one__control form-one__control--input form-one__control--full">
                                    <input type="text" name="name" placeholder="Your name" required>
                                </div><!-- /.form-one__control form-one__control--full -->
                                <div class="form-one__control form-one__control--full">
                                    <input type="email" name="email" placeholder="your email" required>
                                </div><!-- /.form-one__control form-one__control--full -->
                                <div class="form-one__control form-one__control--full">
                                    <select class="selectpicker" name="product" id="contact_product_select" required data-size="5" title="Select Product" aria-label="Select Product">
                                        <option value="" disabled selected>Select Product</option>
                                        <?php
                                            $sql = "SELECT SQL_NO_CACHE `Products_Id`, `Products_Name` FROM `products` ORDER BY `Products_Id` DESC";
                                            $result = $conn->query($sql);
                                            if ($result && $result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                                    echo '<option value="' . htmlspecialchars($row['Products_Id'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['Products_Name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                                }
                                            }
                                        ?>
                                    </select>
                                </div><!-- /.form-one__control form-one__control--full -->
                                <div class="form-one__control form-one__control--mesgae form-one__control--full">
                                    <textarea name="message" placeholder="Write message" required></textarea><!-- /# -->
                                </div><!-- /.form-one__control -->
                                <div class="form-one__control form-one__control--full">
                                    <button type="submit" class="floens-btn">
                                        <span>send message</span>
                                        <i class="icon-right-arrow"></i>
                                    </button>
                                </div><!-- /.form-one__control -->
                            </div><!-- /.form-one__group -->
                            <div class="result mt-3"></div>
                        </form>
                    </div><!-- /.col-xl-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->           
        </section><!-- /.contact-one section-space -->
        <!-- contact end -->


         <!-- map satrt  -->

         <section class="contact-map">
            <div class="container-fluid">
                <div class="google-map google-map__contact">
                <iframe src="https://maps.google.com/maps?q=Gondal+Road,+Rajkot,+Gujarat&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=&amp;output=embed" width="100%" height="450" style="border:0; width:100%; height:450px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div><!-- /.google-map -->
            </div><!-- /.container-fluid -->
        </section><!-- /.contact-map -->

        <!-- map end  -->

        <!-- footer start  -->
        <?php include ('include/footer.php'); ?>
        <!-- footer end  -->

    <script src="assets/vendors/jquery/jquery-3.7.0.min.js"></script>
    <script src="assets/vendors/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="assets/vendors/jarallax/jarallax.min.js"></script>
    <script src="assets/vendors/jquery-ui/jquery-ui.js"></script>
    <script src="assets/vendors/jquery-ajaxchimp/jquery.ajaxchimp.min.js"></script>
    <script src="assets/vendors/jquery-appear/jquery.appear.min.js"></script>
    <script src="assets/vendors/jquery-circle-progress/jquery.circle-progress.min.js"></script>
    <script src="assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js"></script>
    <script src="assets/vendors/jquery-validate/jquery.validate.min.js"></script>
    <script src="assets/vendors/nouislider/nouislider.min.js"></script>
    <script src="assets/vendors/tiny-slider/tiny-slider.js"></script>
    <script src="assets/vendors/swiper/js/swiper-bundle.min.js"></script>
    <script src="assets/vendors/wnumb/wNumb.min.js"></script>
    <script src="assets/vendors/owl-carousel/js/owl.carousel.min.js"></script>
    <script src="assets/vendors/wow/wow.js"></script>
    <script src="assets/vendors/imagesloaded/imagesloaded.min.js"></script>
    <script src="assets/vendors/isotope/isotope.js"></script>
    <script src="assets/vendors/countdown/countdown.min.js"></script>
    <script src="assets/vendors/jquery-circleType/jquery.circleType.js"></script>
    <script src="assets/vendors/jquery-lettering/jquery.lettering.min.js"></script>
    <script src="assets/vendors/slick/slick.min.js"></script>
    <!-- template js -->
    <script src="assets/js/floens.js"></script>
</body>



</html>