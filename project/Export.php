<?php 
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
                                <h3 class="page-header__title">Export</h3>
                                    <ul class="floens-breadcrumb list-unstyled">
                                        <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
                                        <li><span>Export</span></li>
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

        <!-- body part start -->

        <section class="work-page work-page--grid section-space-bottom page-top-space">
            <div class="container">
                <div class="row gutter-y-30">

                            <!-- contain start -->
                            <div>                                
                                <h4>Who We Are?</h4>
                                <ul>
                                    <li>
                                    SD Exim is a leading import and export company specializing in high-quality agricultural products. With years of experience in the industry, we pride ourselves on delivering exceptional products such as Garlic, Rice, Groundnut, Millet, Onion, and Cumin to markets around the globe. Our commitment to quality, reliability, and customer satisfaction has established us as a trusted name in the agricultural export sector.
                                    </li>
                                </ul>

                                <h4>We Are Exports</h4>
                                <ul>
                                    <!-- singal menu left start  -->

                                    <?php 
                                        // Example: Fetching products from database
                                        $sql_products = "SELECT * FROM `products` ORDER BY Products_Id  DESC";
                                        $result_products = $conn->query($sql_products);
                                        if ($result_products->num_rows > 0) {
                                            $count = 0; // Counter to alternate between zigzag

                                            // Loop through the products
                                            while ($row_products = $result_products->fetch_assoc()) { 
                                                $Products_Name = $row_products['Products_Name'];
                                                $Products_Code = $row_products['Products_Code'];
                                                $Products_Detail = $row_products['Products_Short_Detail'];
                                                $Products_Image3 = 'sdeximadmin/image/products/570X570/'.$row_products['Products_Image3'];

                                                // Check if the current count is even or odd to determine zigzag order
                                                if ($count % 2 == 0) {
                                                    // Even: Image on the left, text on the right
                                        ?>
                                                    <div class="row">
                                                        <div class="col-xl-3 col-lg-4 col-md-6">
                                                            <div class="product__item">
                                                                <div class="product__item__image">
                                                                    <img src="<?php echo $Products_Image3; ?>" alt="<?php echo $Products_Name; ?>" style="border-radius: 10px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-9 col-lg-8 col-md-6 mt-4">
                                                            <h6><?php echo $Products_Name; ?> (Code: <?php echo $Products_Code; ?>)</h6>
                                                            <p><?php echo $row_products['Products_Short_Detail']; ?></p>
                                                        </div>
                                                    </div>
                                        <?php 
                                                } else {
                                                    // Odd: Text on the left, image on the right
                                        ?>
                                                    <div class="row">
                                                        <div class="col-xl-9 col-lg-8 col-md-6 mt-4">
                                                            <h6><?php echo $Products_Name; ?> (Code: <?php echo $Products_Code; ?>)</h6>
                                                            <p><?php echo $row_products['Products_Short_Detail']; ?></p>
                                                        </div>
                                                        <div class="col-xl-3 col-lg-4 col-md-6">
                                                            <div class="product__item">
                                                                <div class="product__item__image">
                                                                    <img src="<?php echo $Products_Image3; ?>" alt="<?php echo $Products_Name; ?>" style="border-radius: 10px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                        <?php
                                                }
                                                $count++; // Increment the counter
                                            }
                                        }
                                        ?>

                                    <!-- singal menu left end  -->

                                    
      
                                    </div>
                                 <!-- singal menu end  -->
                                </ul>
                                <h4>Why Choose SD-EXIM?</h4>
                                <ul>
                                    <li>Quality Assurance: We ensure the highest quality standards for all our products. From sourcing to packaging, every step is meticulously monitored to maintain premium quality.</li>
                                    <li>Extensive Product Range: Our diverse product portfolio includes Garlic, Rice, Groundnut, Millet, Onion, and Cumin, catering to a variety of culinary and nutritional needs.</li>
                                    <li>Sustainable Practices: We are committed to sustainable farming and sourcing practices that protect the environment and promote fair trade.</li>
                                    <li>Global Network: With a robust logistics and distribution network, we can efficiently export our products to various international markets, ensuring timely delivery and customer satisfaction.</li>
                                    <li>Competitive Pricing: Our competitive pricing strategy ensures that our customers receive the best value without compromising on quality.</li>
                                    <li>Customer-Centric Approach: At SD Exim, we prioritize our customers’ needs and strive to provide exceptional service. Our dedicated support team is always ready to assist with any inquiries or requirements.</li>
                                    <li>Reliability and Trust: Building long-term relationships based on reliability and trust is at the core of our business. Our consistent performance and adherence to commitments have earned us a loyal customer base.</li>
                                </ul>
                            </div>                           
                            <!-- contain end  -->

                            <!-- image start  -->
                            <div class="col-xl-12 col-lg-4 col-md-6 ">
                                <div class="product__item wow fadeInUp" data-wow-duration='1500ms'
                                    data-wow-delay='100ms'>
                                    <div class="product__item__image">
                                        <img src="assets/images/backgrounds/Export.jpg" alt="Mosaic Tiles">
                                    </div><!-- /.product-image -->                                
                                </div><!-- /.product-item -->
                            </div><!-- /.col-md-6 col-lg-4 -->
                            <!-- image end  -->                            
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.work-page section-space-bottom -->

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