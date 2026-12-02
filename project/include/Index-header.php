<?php 
// Include the database connection file
include 'config.php';
?>
    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="preloader">
        <div class="preloader__image" style="background-image: url(assets/images/loader.png);"></div>
    </div>
    <!-- /.preloader -->
    <div class="page-wrapper">
        <header class="main-header main-header--three sticky-header sticky-header--normal">
            <div class="container-fluid">
                <div class="main-header__inner">
                    <div class="main-header__logo">
                        <a href="index.php">
                            <img src="assets/images/logo-light.png" alt="Floens HTML" width="200"
                                class="main-header__logo__one">
                            <img src="assets/images/logo-dark.png" alt="Floens HTML" width="150"
                                class="main-header__logo__two">
                        </a>
                    </div><!-- /.main-header__logo -->
                    <div class="main-header__right">
                        <nav class="main-header__nav main-menu">
                            <ul class="main-menu__list">

                                <li>
                                    <a href="index.php">Home</a>

                                </li>

                                <li>
                                    <a href="About.php">About</a>
                                </li>

                                <li class="dropdown">
                                    <a href="Product.php">Products</a>
                                    <ul>
                                        <?php
                                            $sql =  "SELECT * FROM `products`";
                                            $result = $conn->query($sql);
                                            if($result->num_rows>0)
                                            while($row = $result->fetch_assoc()){
                                                $Products_Id = $row['Products_Id'];
                                                $Products_Name = $row['Products_Name'];

                                        ?>
                                        <li><a href="products_detail.php?uid=<?php echo $Products_Id ?>"><?php echo $Products_Name ?></a></li>
                                        <?php } ?>
                                        <!-- <li><a href="Rice.php">Rice</a></li>
                                        <li><a href="Groundnut.php">Groundnut</a></li>
                                        <li><a href="Millet.php">Millet</a></li>
                                        <li><a href="Onion.php">Onion</a></li>
                                        <li><a href="Cumin.php">Cumin</a></li> -->
                                    </ul>
                                </li>



                                <li>
                                    <a href="Export.php">Export</a>
                                </li>
                                <li>
                                    <a href="Catalog.php">Catalog</a>
                                </li>

                                <li>
                                    <a href="Contact.php">Contact</a>
                                </li>
                            </ul>
                        </nav><!-- /.main-header__nav -->
                        <div class="main-header__right">
                        <div class="mobile-nav__btn mobile-nav__toggler">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div><!-- /.mobile-nav__toggler -->
                        
                        </a><!-- /.search-toggler -->
                        
                        <a href="Contact.php" class="floens-btn main-header__btn">
                            <span>get a quote</span>
                            <i class="icon-right-arrow"></i>
                        </a><!-- /.thm-btn main-header__btn -->

                    </div><!-- /.main-header__right -->
                </div><!-- /.main-header__inner -->
            </div><!-- /.container-fluid -->
        </header><!-- /.main-header -->
