<footer class="main-footer">
            <div class="main-footer__bg" style="background-image: url(assets/images/shapes/footer-bg-1-1.png);"></div>
            <!-- /.main-footer__bg -->
            <div class="main-footer__top">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4 col-lg-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                        <div class="footer-widget footer-widget--about">
                                <a href="index.php" class="footer-widget__logo">
                                    <img src="assets/images/logo-light.png" width="150" alt="Floens HTML Template">
                                </a>
                                <p class="footer-widget__about-text">Our products include garlic, rice, groundnut, millet, onion, and cumin. We are committed to delivering reliable and high-quality agricultural products worldwide. </p>                               
                                <div class="mc-form__response"></div><!-- /.mc-form__response -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-4 col-lg-6 -->
                        <div class="col-xl-2 col-lg-3 col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="footer-widget footer-widget--links footer-widget--links-one">
                                <div class="footer-widget__top">
                                    <div class="footer-widget__title-box"></div><!-- /.footer-widget__title-box -->
                                    <h2 class="footer-widget__title">Explore</h2><!-- /.footer-widget__title -->
                                </div><!-- /.footer-widget__top -->
                                <ul class="list-unstyled footer-widget__links">
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="About.php">About</a></li>
                                    <li><a href="Product.php">Products</a></li>
                                    <li><a href="Export.php">Export</a></li>
                                    <li><a href="Catalog.php">Catalog</a></li>
                                    <li><a href="Contact.php">Contact</a></li>
                                </ul><!-- /.list-unstyled footer-widget__links -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-2 col-lg-3 col-md-3 col-sm-6 -->
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="400ms">
                            <div class="footer-widget footer-widget--links footer-widget--links-two">
                                <div class="footer-widget__top">
                                    <div class="footer-widget__title-box"></div><!-- /.footer-widget__title-box -->
                                    <h2 class="footer-widget__title">Products</h2><!-- /.footer-widget__title -->
                                </div><!-- /.footer-widget__top -->
                                <ul class="list-unstyled footer-widget__links">
                                    <?php
                                        $sql =  "SELECT * FROM `products` ORDER BY Products_Id  DESC LIMIT 6";
                                        $result = $conn->query($sql);
                                        if($result->num_rows>0)
                                        while($row = $result->fetch_assoc()){
                                            $Products_Id = $row['Products_Id'];
                                    ?>
                                        <li><a href="products_detail.php?uid=<?php echo $Products_Id ?>"><?php echo $row['Products_Name'] ?></a></li>
                                    <?php } ?>
                                </ul><!-- /.list-unstyled footer-widget__links -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-3 col-lg-3 col-md-4 col-sm-6 -->
                        <div class="col-xl-3 col-lg-6 col-md-5 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                            <div class="footer-widget footer-widget--contact">
                                <div class="footer-widget__top">
                                    <div class="footer-widget__title-box"></div><!-- /.footer-widget__title-box -->
                                    <h2 class="footer-widget__title">Get inTouch</h2><!-- /.footer-widget__title -->
                                </div><!-- /.footer-widget__top -->
                                <ul class="list-unstyled footer-widget__info">
                                    <li><a><span>ADDRESS :</span>12, Export House, Gondal Road, Rajkot, Gujarat, India.</a></li>
                                    <li><span class="icon-paper-plane"></span> <a href="mailto:Sdimportexport111@gmail.com">Sdimportexport111@gmail.com</a></li>
                                    <li><span class="icon-phone-call"></span> <a href="tel:+918140030021">+91 97265 79997</a></li>
                                </ul><!-- /.list-unstyled -->
                            </div><!-- /.footer-widget -->
                        </div><!-- /.col-xl-3 col-lg-6 col-md-5 -->
                    </div><!-- /.row -->
                </div><!-- /.container -->
            </div><!-- /.main-footer__top -->
            <div class="main-footer__bottom">
                <div class="container">
                    <div class="main-footer__bottom__inner">
                        <div class="row gutter-y-30 align-items-center">
                            <div class="col-md-5 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                                <div class="main-footer__social floens-social">
                                    <a href="https://api.whatsapp.com/send/?phone=918140030021&amp;text&amp;type=phone_number&amp;app_absent=0" target="_blank">
                                         <img src="assets/images/favicons/whatsapp.png" alt="">
                                        <span class="sr-only">whatsapp</span>
                                    </a>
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
                                    
                                </div><!-- /.main-footer__social -->
                            </div><!-- /.col-md-5 -->
                            <div class="col-md-7 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="main-footer__bottom__copyright">
                                    <p class="main-footer__copyright">
                                        &copy; Copyright <span class="dynamic-year"></span> by SD Import Export.
                                    </p>
                                </div><!-- /.main-footer__bottom__copyright -->
                            </div><!-- /.col-md-7 -->
                        </div><!-- /.row -->
                    </div><!-- /.main-footer__inner -->
                </div><!-- /.container -->
            </div><!-- /.main-footer__bottom -->
        </footer><!-- /.main-footer -->

    </div><!-- /.page-wrapper -->

    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="index.html" aria-label="logo image"><img src="assets/images/logo-light.png" width="155" alt="logo-light" /></a>
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <!-- /.mobile-nav__container -->

            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:Sdimportexport111@gmail.com">Sdimportexport111@gmail.com</a>
                </li>
                <li>
                    <i class="fa fa-phone-alt"></i>
                    <a href="tel:+918140030021">+91 97265 79997</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__social">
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
            </div><!-- /.mobile-nav__social -->
        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->
    <div class="search-popup">
        <div class="search-popup__overlay search-toggler"></div>
        <!-- /.search-popup__overlay -->
        <div class="search-popup__content">
            <form role="search" method="get" class="search-popup__form" action="#">
                <input type="text" id="search" placeholder="Search Here..." />
                <button type="submit" aria-label="search submit" class="floens-btn">
                    <span class="icon-search"></span>
                </button>
            </form>
        </div>
        <!-- /.search-popup__content -->
    </div>
    <!-- /.search-popup -->
    <aside class="sidebar-one">
        <div class="sidebar-one__overlay sidebar-btn__toggler"></div><!-- /.siderbar-ovarlay -->
        <div class="sidebar-one__content">
            <span class="sidebar-one__close sidebar-btn__toggler"><i class="fa fa-times"></i></span>
            <div class="sidebar-one__logo sidebar-one__item">
            <a href="index.php" class="footer-widget__logo">
                <img src="assets/images/logo-light.png"  width="150" alt="Floens HTML Template">
            </a>
            </div><!-- /.sidebar-one__logo -->
            <div class="sidebar-one__about sidebar-one__item">
                <p class="sidebar-one__about__text">Global leader in garlic exports, ensuring top quality worldwide. and Exquisite comfort and style embodied in every chair and sofa.</p>
            </div><!-- /.sidebar-one__about -->
            <div class="sidebar-one__info sidebar-one__item">
                <h4 class="sidebar-one__title">Information</h4>
                <ul class="sidebar-one__info__list">
                    <li><span class="icon-location-2"></span>
                        <address>12, Export House, Gondal Road, Rajkot, Gujarat, India.</address>
                    </li>
                    <li><span class="icon-paper-plane"></span> <a href="mailto:Sdimportexport111@gmail.com">Sdimportexport111@gmail.com</a></li>
                    <li><span class="icon-phone-call"></span> <a href="tel:+918140030021">+91 97265 79997</a></li>
                </ul><!-- /.sidebar-one__info__list -->
            </div><!-- /.sidebar-one__info -->
            <div class="sidebar-one__social floens-social sidebar-one__item">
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
            </div><!-- /sidebar-one__social -->
            <div class="sidebar-one__newsletter sidebar-one__item">
                <label class="sidebar-one__title" for="sidebar-email">Newsletter Subscribe</label>
                <form action="#" class="sidebar-one__newsletter__inner mc-form" data-url="MAILCHIMP_FORM_URL">
                    <input type="email" name="sidebar-email" id="sidebar-email" class="sidebar-one__newsletter__input" placeholder="Email Address">
                    <button type="submit" class="sidebar-one__newsletter__btn"><span class="icon-email" aria-hidden="true"></span></button>
                </form>
                <div class="mc-form__response"></div><!-- /.mc-form__response -->
            </div><!-- /.sidebar-one__form -->
        </div><!-- /.sidebar__content -->
    </aside><!-- /.sidebar-one -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__text">back top</span>
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    </a>

    <!-- Floating WhatsApp Button -->
    <a href="https://api.whatsapp.com/send?phone=919726579997&forceIntent=true&load=loadInIOSExternalSafari" class="floating-whatsapp-btn" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
        <img src="assets/images/whatsapp.png" width="60" height="60" alt="WhatsApp">
    </a>