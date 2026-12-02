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
    <link rel="stylesheet" href="assets/css/custom.css" />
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
                                <h3 class="page-header__title">Catalog</h3>
                                    <ul class="floens-breadcrumb list-unstyled">
                                        <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
                                        <li><span>Catalog</span></li>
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


        <section class="product-page section-space-bottom page-top-space">
            <div class="container">
           
                <div class="row justify-content-center">
                    <div class="col-lg-12">                       
                        <!-- singal menu start  -->
                        <div class="row gutter-y-30 product-card-grid">
                            <?php
                                $sql =  "SELECT * FROM `catalog` ORDER BY Catalog_Id  DESC";
                                $result = $conn->query($sql);
                                if($result->num_rows>0)
                                while($row = $result->fetch_assoc()){
                            ?>
                            <div class="col-xl-4 col-lg-4 col-md-6">
                                <div class="product__item wow fadeInUp" data-wow-duration='1500ms'
                                    data-wow-delay='000ms'>
                                    <div class="product__item__image">
                                        <img src="sdeximadmin/image/catalog/<?php echo $row['Catalog_Imges']; ?>" alt="<?php echo htmlspecialchars($row['Catalog_Name'], ENT_QUOTES, 'UTF-8'); ?>">
                                    </div><!-- /.product-image -->
                                    <div class="product__item__content">                                        
                                        <h4 class="product__item__title"><?php echo $row['Catalog_Name'] ?></h4><!-- /.product-title -->  
                                        <h4 class="product__item__title">Code : <?php echo $row['Catalog_Code'] ?></h4><!-- /.product-code -->                                      
                                        <a href="download_catalog.php?uid=<?php echo (int) $row['Catalog_Id']; ?>" target="_blank" rel="noopener" class="floens-btn product__item__link">
                                            <span>Download</span>
                                            <i class="icon-download"></i>
                                        </a>
                                    </div><!-- /.product-content -->
                                </div><!-- /.product-item -->
                            </div><!-- /.col-md-6 col-lg-4 -->
                            <!-- singal menu end  -->
                            <?php } ?>
                           
                        </div><!-- /.row -->
                    </div><!-- /.col-lg-9 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.product-page section-space-bottom -->


    <!-- title start  -->
    <?php include ('include/footer.php'); ?>
    <!-- title end  -->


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