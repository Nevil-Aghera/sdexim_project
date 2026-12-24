<!DOCTYPE html>
<html lang="en">

<head>
    <!-- title start  -->    
    <?php include ('include/title.php'); ?>
    <!-- title end  -->

    <!-- fonts --> 
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,900;9..40,1000&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500&amp;display=swap" rel="stylesheet">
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
    <link rel="stylesheet" href="assets/css/custom.css" />
</head>

<body class="custom-cursor">

         <!-- header part start  -->
         <?php include ('include/Index-header.php'); ?>
        <!-- header part end  -->

        <?php
            $Products_Id = $_GET['uid'];
    
            $sql_products = "SELECT * FROM `products` WHERE `Products_Id` = $Products_Id";
            $result_products = $conn->query($sql_products);
            if($result_products->num_rows>0)
            while($row_products = $result_products->fetch_assoc()){ 
                $Products_Name = $row_products['Products_Name'];
                $Products_Code = $row_products['Products_Code'];
                $Products_Detail = $row_products['Products_Detail'];
                $Products_Image4 = 'sdeximadmin/image/products/1170X607/'.$row_products['Products_Image4'];
            }
        ?>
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
                                <h3 class="page-header__title"><?php echo $Products_Name ?></h3>
                                    <ul class="floens-breadcrumb list-unstyled">
                                        <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
                                        <li><span><a href="Product.php">Products</a></span></li>
                                        <li><span><?php echo $Products_Name ?></span></li>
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
         

   

        <!-- body part start  -->

        <section class="work-details section-space-bottom page-top-space">
            <div class="container">
                <div class="row gutter-y-60">
                    <div class="col-lg-12">
                        <div class="work-details__content">
                            <div class="work-details__image work-details__image--product wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <img src="<?php echo $Products_Image4 ?>" alt="<?php echo htmlspecialchars($Products_Name, ENT_QUOTES, 'UTF-8'); ?>">
                            </div><!-- /.work-details__image --> <br>
                            <h4><?php echo $Products_Name ?> (Code : <?php echo $Products_Code ?>)</h4>
                            <p  class="work-details__text work-details__text--one wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms"><?php echo $Products_Detail ?></p><!-- /.work-details__text --> 
                            </div><!-- /.work-details__content -->
                    </div><!-- /.col-lg-8 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.work-details section-space -->

        <!-- body part end  -->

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