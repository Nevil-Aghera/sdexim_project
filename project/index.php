<?php 
// Prevent caching to guarantee dynamic product updates
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Include the database connection file
include ('include/config.php');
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

    <!-- title start  -->    
    <?php include ('include/Index-header.php'); ?>
    <!-- title end  -->

        <!-- main slider start -->
        <section class="main-slider-three hero-slider">
            <div class="hero-slider__social">
                <a href="https://www.facebook.com/profile.php?id=61559779731256&mibextid=ZbWKwL">
                    <i class="icon-facebook" aria-hidden="true"></i>
                    <span class="sr-only">Facebook</span>
                </a>
                <a href="https://twitter.com/">
                    <i class="icon-twitter" aria-hidden="true"></i>
                    <span class="sr-only">Twitter</span>
                </a>
                <a href="https://instagram.com/">
                    <i class="icon-instagram" aria-hidden="true"></i>
                    <span class="sr-only">Instagram</span>
                </a>
                <a href="https://youtube.com/">
                    <i class="icon-youtube" aria-hidden="true"></i>
                    <span class="sr-only">Youtube</span>
                </a>
            </div><!-- /.hero-slider__social -->
            <div class="main-slider-three__border-ain-slider-three__border-right"></div>
            <!-- /.main-slider-three__border-right -->
            <div class="main-slider-three__botop"></div><!-- /.main-slider-three__border-top -->
            <div class="mrder-left"></div><!-- /.main-slider-three__border-left -->
            <div class="main-slider-three__border-bottom">
                <div class="main-slider-three__border-bottom__inner"></div>
                <!-- /.main-slider-three__border-bottom__inner -->
            </div><!-- /.main-slider-three__border-bottom -->
            <div class="main-slider-three__carousel floens-slick__carousel--with-counter" data-slick-options='{
                "slidesToShow": 1,
                "slidesToScroll": 1,
                "autoplay": true,
                "autoplaySpeed": 3000,
                "speed": 2000,
                "infinite": true,
                "fade": true,
                "dots": false,
                "arrows": true,
                "prevArrow": "<button class=\"hero-slider__slick-button hero-slider__slick-button--prev\"><i class=\"icon-left-arrow\"></i></button>",
                "nextArrow": "<button class=\"hero-slider__slick-button hero-slider__slick-button--next\"><i class=\"icon-right-arrow\"></i></button>"

                }'>
                <?php
                    $sql =  "SELECT * FROM `slider` ORDER BY Slider_Id  DESC";
                    $result = $conn->query($sql);
                    if($result->num_rows>0)
                    while($row = $result->fetch_assoc()){
                ?>
                <div class="main-slider-three__item">
                    <div class="main-slider-three__bg"
                        style="background-image: url(sdeximadmin/image/slider/<?php echo $row['Slider_Imges']; ?>);"></div>
                    <!-- /.main-slider-three__bg -->
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12 col-lg-8 mx-auto">
                                <div class="main-slider-three__content">
                                    <div class="main-slider-three__circle-text">
                                        <img src="assets/images/resources/medal.png" alt="medal"
                                            class="main-slider-three__circle-text__image">
                                        <div class="main-slider-three__curved-circle curved-circle">
                                            <!-- curved-circle start-->
                                            <div class="main-slider-three__curved-circle__item curved-circle__item"
                                                data-circle-text-options='{
									"radius": 84,
									"forceWidth": true,
									"forceHeight": true}'>
                                                award winning sd import export
                                            </div>
                                        </div><!-- curved-circle end-->
                                    </div><!-- /.main-slider-three__circle-text -->
                                    <h2 class="main-slider-three__title"><?php echo $row['Slider_Tagline'] ?></h2>
                                    <!-- /.main-slider-three__title -->
                                    <a href="About.php" class="main-slider-three__btn floens-btn">
                                        <span>discover more</span>
                                        <i class="icon-right-arrow"></i>
                                    </a><!-- /.main-slider-three__btn floens-btn -->
                                </div><!-- /.main-slider-three__content -->
                            </div><!-- /.col-md-10 -->
                        </div><!-- /.row -->
                    </div><!-- /..container -->
                </div><!-- /.main-slider-three__item -->
                <?php } ?>
                
                
            </div><!-- /.main-slider-three__carousel -->
        </section><!-- /.main-slider-three -->
        <!-- main slider end -->

        <!-- about start -->
        <section class="about-three section-space" id="about">
            <div class="container">
                <div class="row gutter-y-60">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms"> 
                        <img src="assets/images/about/about-1.jpg" alt="about" class="about-three__image__one">
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="about-three__content">
                            <div class="sec-title @@extraClassName">

                                <h6 class="sec-title__tagline">about us</h6><!-- /.sec-title__tagline -->

                                <h3 class="sec-title__title">Explore Our Best Quality Products</h3>
                                <!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->
                            <p class="about-three__text wow fadeInUp" data-wow-duration="1500ms">
                                <li>Welcome to SD Import Export where we specialize in exporting premium agricultural products including garlic, rice, groundnut, millet, onion, and cumin, sourced from trusted growers globally.</li>
                            </p><!-- /.about-three__text -->                           
                            <p class="about-three__text wow fadeInUp" data-wow-duration="1500ms">
                                <li>Our commitment to quality ensures that each product, from our aromatic Basmati rice to our protein-rich groundnuts, meets the highest standards of freshness and taste, satisfying the needs of our discerning customers.</li>
                            </p><!-- /.about-three__text -->                            
                            <p class="about-three__text wow fadeInUp" data-wow-duration="1500ms">
                                <li>With a focus on customer satisfaction and reliability, we strive to provide exceptional service, catering to distributors, retailers, and food manufacturers seeking top-grade agricultural commodities for their businesses.</li>
                            </p><!-- /.about-three__text -->
                            
                            <div class="about-three__button wow fadeInUp" data-wow-duration="1500ms">
                                <a href="About.php" class="floens-btn about-three__btn">
                                    <span>more about us</span>
                                    <i class="icon-right-arrow"></i>
                                </a><!-- /.floens-btn about-three__btn -->
                            </div><!-- /.about-three__button -->
                        </div><!-- /.about-three__content -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
            
        </section><!-- /.about-three section-space -->
        <!-- about end -->


        <!-- products start -->

        <section class="projects-three" id="projects">
            <div class="projects-three__bg floens-jarallax" data-jarallax data-speed="0.3"
                style="background-image: url(assets/images/backgrounds/projects-bg-3.jpg);"></div>
            <!-- /.projects-three__bg -->
            <div class="container">
                <div class="projects-three__top">
                    <div class="row gutter-y-50 align-items-center">
                        <div class="col-lg-8 col-md-10">
                            <div class="sec-title @@extraClassName">

                                <h6 class="sec-title__tagline">Products</h6><!-- /.sec-title__tagline -->

                                <h3 class="sec-title__title">Our Products</h3>
                                <!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->


                        </div><!-- /.col-lg-8 -->

                    </div><!-- /.row -->
                </div><!-- /.projects-three__top -->
                <div class="projects-three__grid">
                    <?php
                        $sql =  "SELECT * FROM `products` ORDER BY Products_Id  DESC";
                        $result = $conn->query($sql);
                        if($result->num_rows>0)
                        while($row = $result->fetch_assoc()){
                            $Products_Id = $row['Products_Id'];
                            $Products_Name = $row['Products_Name'];
                            $raw_img1 = !empty($row['Products_Image1']) ? $row['Products_Image1'] : '';
                            $Products_Image1 = (!empty($raw_img1) && file_exists('sdeximadmin/image/products/153X470/'.$raw_img1))
                                ? 'sdeximadmin/image/products/153X470/'.$raw_img1
                                : 'assets/images/backgrounds/projects-bg-3.jpg';

                    ?>
                    <div class="projects-three__card projects-three__card--one">
                        <div class="projects-three__card__bg"
                            style="background-image: url('<?php echo htmlspecialchars($Products_Image1, ENT_QUOTES, 'UTF-8'); ?>');"></div>
                        <!-- /.projects-three__card__bg -->
                        <div class="projects-three__card__content">
                            <div class="projects-three__card__top">
                            <h4 class="projects-three__card__title"><a href="products_detail.php?uid=<?php echo $Products_Id ?>"><?php echo htmlspecialchars($Products_Name, ENT_QUOTES, 'UTF-8'); ?></a></h4>
                                <!-- /.projects-three__card__tagline -->
                            </div><!-- /.projects-three__card__top -->
                            <!-- /.projects-three__card__title -->
                        </div><!-- /.projects-three__card__content -->
                    </div><!-- /.projects-three__card -->
                    <?php } ?>
                    


                </div><!-- /.projects-three__grid -->
            </div><!-- /.container -->
        </section><!-- /.projects-three -->
        <!-- product end -->

        <!-- gallery slider start -->
        <section class="gallery-slide">
            <div class="container">
                <div class="gallery-slide__inner">
                    <div class="gallery-slide__carousel floens-owl__carousel owl-theme owl-carousel" data-owl-options='{
                "items": 1,
                "margin": 30,
                "smartSpeed": 700,
                "loop":true,
                "autoplay": true,
                "autoplayTimeout": 4000,
                "autoplayHoverPause": true,
                "stagePadding": 186,
                "nav":false,
                "dots":false,
                "navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow-right\"></span>"],
                "responsive":{
                    "0":{
                        "items": 1,
                        "margin": 15,
                        "stagePadding": 210
                    },
                    "500":{
                        "items": 1,
                        "stagePadding": 240
                    },
                    "768":{
                        "items": 1,
                        "stagePadding": 280
                    },
                    "992":{
                        "items": 1,
                        "stagePadding": 370
                    },
                    "1200":{
                        "items": 2,
                        "stagePadding": 280
                    },
                    "1400":{
                        "items": 2,
                        "stagePadding": 270
                    },
                    "1600":{
                        "items": 2,
                        "stagePadding": 250
                    },
                    "1800":{
                        "items": 2,
                        "stagePadding": 192.5
                    }
                }
                }'>


                    <?php
                        $sql =  "SELECT * FROM `products` ORDER BY Products_Id  DESC";
                        $result = $conn->query($sql);
                        if($result->num_rows>0)
                        while($row = $result->fetch_assoc()){
                            $Products_Id = $row['Products_Id'];
                            $Products_Name = $row['Products_Name'];
                            $raw_img2 = !empty($row['Products_Image2']) ? $row['Products_Image2'] : '';
                            $Products_Image2 = (!empty($raw_img2) && file_exists('sdeximadmin/image/products/262X305/'.$raw_img2))
                                ? 'sdeximadmin/image/products/262X305/'.$raw_img2
                                : 'assets/images/resources/gallery-1-1.jpg';

                    ?>
                    <div class="item">
                        <div class="gallery-one__card">
                            <img src="<?php echo htmlspecialchars($Products_Image2, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($Products_Name, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="gallery-one__card__hover">
                                <a href="<?php echo htmlspecialchars($Products_Image2, ENT_QUOTES, 'UTF-8'); ?>" class="img-popup">
                                    <span class="gallery-one__card__icon"></span>
                                </a>
                            </div><!-- /.gallery-one__card__hover -->
                        </div><!-- /.gallery-one__card -->
                    </div><!-- /.item -->
                    <?php } ?>                        
                    </div><!-- /.gallery-slide__carousel -->
                </div><!-- /.gallery-slide__inner -->
            </div><!-- /.container -->
        </section><!-- /.gallery-slide -->
        <!-- gallery slider end -->

        <!-- reliable start -->
        <section class="reliable-one reliable-one--home-three section-space-bottom">
            <div class="container">
                <div class="row gutter-y-60">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="reliable-one__images">
                            <div class="reliable-one__image">
                                <img src="assets/images/reliable/reliable-2-1.jpg" alt="reliable"
                                    class="reliable-one__image__one">
                                <div class="reliable-one__image__inner">
                                    <img src="assets/images/reliable/reliable-2-2.jpg" alt="reliable"
                                        class="reliable-one__image__two">
                                   
                                </div><!-- /.reliable-one__image__inner -->
                                <div class="experience reliable-one__experience">
                                    <div class="experience__inner">
                                        <h3 class="experience__year"
                                            style="background-image: url('assets/images/shapes/reliable-shape-1-1.png');">
                                            25
                                        </h3>
                                        <!-- /.experience__year -->
                                        <p class="experience__text">years of <br> experience</p>
                                        <!-- /.experience__text -->
                                    </div><!-- /.experience__inner -->
                                </div><!-- /.experience -->
                            </div><!-- /.reliable-one__image -->
                        </div><!-- /.reliable-one__images -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="reliable-one__content">
                            <div class="sec-title sec-title--border">

                                <h6 class="sec-title__tagline">reliable</h6><!-- /.sec-title__tagline -->

                                <h3 class="sec-title__title">We Provide Reliable Items </h3>
                                <!-- /.sec-title__title -->
                            </div><!-- /.sec-title -->


                            <p class="reliable-one__text">SD Exim Export provides reliable agricultural products including garlic, rice, groundnut, millet, onion, and cumin. Our commitment to excellence ensures high-quality standards, making us a trusted partner worldwide.</p><!-- /.reliable-one__text -->
                            <div class="row align-items-center gutter-y-30">
                                <div class="col-lg-6 col-md-4 col-sm-6">
                                    <div class="reliable-one__info">
                                        <div class="reliable-one__info__icon">
                                            <span class="icon-smiley"></span>
                                        </div><!-- /.reliable-one__info__icon -->
                                        <div class="reliable-one__info__text">
                                            <h4 class="reliable-one__info__title">Happy clients</h4>
                                            <!-- /.reliable-one__info__title -->
                                            <h5 class="reliable-one__info__total">2.5M+</h5>
                                            <!-- /.reliable-one__info__total -->
                                        </div><!-- /.reliable-one__info__text -->
                                    </div><!-- /.reliable-one__info -->
                                </div><!-- /.col-lg-6 col-md-4 col-sm-6 -->
                                <div class="col-lg-6 col-md-4 col-sm-6">
                                    <div class="reliable-one__ratings">
                                        <h4 class="reliable-one__ratings__title">clients rating:</h4>
                                        <!-- /.reliable-one__ratings__title -->
                                        <div class="floens-ratings @@extraClassName">
                                            <span class="icon-star"></span>
                                            <span class="icon-star"></span>
                                            <span class="icon-star"></span>
                                            <span class="icon-star"></span>
                                            <span class="icon-star"></span>
                                        </div><!-- /.product-ratings -->
                                    </div><!-- /.eliable-one__ratings -->
                                </div><!-- /.col-lg-6 col-md-4 col-sm-6 -->
                            </div><!-- /.row -->
                        </div><!-- /.reliable-one__content -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.reliable-one section-space-bottom -->
        <!-- reliable end -->

        <!-- contact start -->
        <section class="contact-one section-space">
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
                                                    href="https://www.google.com/maps/@21.2212665,72.7753017,17z/data=!3m1!4b1!4m6!3m5!1s0x3be04c6ba85f44a5:0x4b475f8787fdaef8!8m2!3d21.2212615!4d72.7778766!16s%2Fg%2F11c5bjpf4h?entry=ttu">12, Export House, Gondal Road,Rajkot. Gujarat, India.</a></address>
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
                            data-wow-duration="1500ms" data-wow-delay="200ms"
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
                                    <select class="selectpicker" name="product" id="product_select" required data-size="5" title="Select Product" aria-label="Select Product">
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