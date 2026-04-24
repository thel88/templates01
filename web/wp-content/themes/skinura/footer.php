</main>

<?php if ( is_front_page() ) : ?>
<footer class="pf-footer-area pf-footer-two">
    <div class="pf-footer-top-area" style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/Footer/footer-bg.png');">
        <div class="container">
            <div class="pf-footer-cta-two pt-50 pb-50">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-6">
                        <h2 class="pf-footer-cta-title v1 text-lg-start text-center mb-lg-0 mb-4 wow pfFadeInLeft" data-wow-duration=".6s" data-wow-delay=".4s"><?php esc_html_e('Contact Us For More Get Information', 'skinura'); ?></h2>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="pf-footer-cta-btn text-lg-end text-center wow pfFadeInRight" data-wow-duration=".6s" data-wow-delay=".4s">
                            <a class="theme-btn" href="<?php echo esc_url( home_url('/contact') ); ?>"><?php esc_html_e('Contact Us', 'skinura'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pf-footer-main pf-footer-main-two pb-30 pt-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-1 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                        <div class="pf-footer-logo mb-20">
                            <a href="<?php echo esc_url( home_url('/') ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo/logo-white.png" alt="<?php bloginfo('name'); ?>"></a>
                        </div>
                        <div class="pf-foooter-description">
                            <p>123 Glow Street, Suite 456<br> Radiance City, CA 90210</p>
                        </div>
                        <div class="pf-footer-contact">
                            <div class="pf-footer-phone">
                                <strong>Phone: </strong><a href="tel:1234567890">(123) 456-7890</a>
                            </div>
                            <div class="pf-footer-email">
                                <strong>Email: </strong><a href="mailto:contact@skinura.com">contact@skinura.com</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-2 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                        <h3 class="pf-footer-title"><?php esc_html_e('Menu', 'skinura'); ?></h3>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url('/about-us') ); ?>"><?php esc_html_e('About Us', 'skinura'); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url('/services') ); ?>"><?php esc_html_e('Service', 'skinura'); ?></a></li>
                            <?php if ( class_exists('WooCommerce') ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>"><?php esc_html_e('Shop', 'skinura'); ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-3 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <h3 class="pf-footer-title"><?php esc_html_e('Explore', 'skinura'); ?></h3>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url('/blog') ); ?>"><?php esc_html_e('Blog', 'skinura'); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url('/contact') ); ?>"><?php esc_html_e('Contact Us', 'skinura'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Privacy Policy', 'skinura'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Terms &amp; Conditions', 'skinura'); ?></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-4 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".5s">
                        <h3 class="pf-footer-title"><?php esc_html_e('Follow Us', 'skinura'); ?></h3>
                        <a href="#"><?php esc_html_e('Facebook', 'skinura'); ?><i class="fal fa-arrow-right"></i></a>
                        <a href="#"><?php esc_html_e('Instagram', 'skinura'); ?><i class="fal fa-arrow-right"></i></a>
                        <a href="#"><?php esc_html_e('LinkedIn', 'skinura'); ?><i class="fal fa-arrow-right"></i></a>
                        <a href="#"><?php esc_html_e('Tik Tok', 'skinura'); ?><i class="fal fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pf-footer-copyright pf-footer-copyright-two text-center pt-35 pb-35">
        <p class="pf-footer-text">© <?php echo esc_html( date('Y') ); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'skinura'); ?></p>
    </div>
</footer>

<?php else : ?>

<footer class="pf-footer-area v1 p-relative">
    <div class="pf-footer-shadow-text d-none d-lg-block">
        <span><?php bloginfo('name'); ?></span>
    </div>
    <div class="pf-footer-main pb-80 pt-80">
        <div class="container z-3 p-relative">
            <div class="row align-items-center wow pfFadeInUp" data-wow-duration=".3s" data-wow-delay=".3s">
                <div class="col-xxl-6 col-xl-8">
                    <h2 class="pf-footer-cta-title text-center text-xl-start"><?php esc_html_e('LET\'S CONTACT US', 'skinura'); ?></h2>
                </div>
                <div class="col-xxl-6 col-xl-4">
                    <div class="pf-footer-cta-btn text-xl-end text-center">
                        <a class="theme-btn style-one" href="<?php echo esc_url( home_url('/contact') ); ?>"><?php esc_html_e('Book a Consultation', 'skinura'); ?></a>
                    </div>
                </div>
            </div>
            <div class="pf-footer-top-logo d-flex justify-content-center align-items-center pt-60 pb-60 wow pfFadeInUp" data-wow-duration=".4s" data-wow-delay=".5s">
                <div class="line"></div>
                <div class="logo"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo/logo-white.png" alt="<?php bloginfo('name'); ?>"></div>
                <div class="line"></div>
            </div>
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="pf-footer-widget pf-footer-col-1 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                        <div class="pf-foooter-description">
                            <p>123 Glow Street, Suite 456<br> Radiance City, CA 90210</p>
                        </div>
                        <div class="pf-footer-contact mb-10">
                            <div class="pf-footer-phone">
                                <strong>Phone: </strong><a href="tel:1234567890">(123) 456-7890</a>
                            </div>
                            <div class="pf-footer-email">
                                <strong>Email: </strong><a href="mailto:contact@skinura.com">contact@skinura.com</a>
                            </div>
                        </div>
                        <div class="pf-footer-social v1">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-6 col-md-6">
                    <div class="pf-footer-widget pf-footer-col-2 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <h3 class="pf-footer-title"><?php esc_html_e('Menu', 'skinura'); ?></h3>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url('/about-us') ); ?>"><?php esc_html_e('About Us', 'skinura'); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url('/services') ); ?>"><?php esc_html_e('Service', 'skinura'); ?></a></li>
                            <?php if ( class_exists('WooCommerce') ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>"><?php esc_html_e('Shop', 'skinura'); ?></a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6">
                    <div class="pf-footer-widget pf-footer-col-3 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".5s">
                        <h3 class="pf-footer-title"><?php esc_html_e('Explore', 'skinura'); ?></h3>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url('/blog') ); ?>"><?php esc_html_e('Blog', 'skinura'); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url('/contact') ); ?>"><?php esc_html_e('Contact Us', 'skinura'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Privacy Policy', 'skinura'); ?></a></li>
                            <li><a href="#"><?php esc_html_e('Terms &amp; Conditions', 'skinura'); ?></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="pf-footer-widget pf-footer-col-4 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".6s">
                        <h3 class="pf-footer-title"><?php esc_html_e('Join our newsletter', 'skinura'); ?></h3>
                        <form class="pf-footer-form" id="newsletter-form">
                            <?php wp_nonce_field('skinura_newsletter', 'newsletter_nonce'); ?>
                            <div class="pf-footer-form-wrappe gap-2 d-flex">
                                <input type="email" class="form_control" placeholder="<?php esc_attr_e('Enter your Email', 'skinura'); ?>" name="email" required>
                                <button class="theme-btn" type="submit"><?php esc_html_e('Subscribe', 'skinura'); ?></button>
                            </div>
                        </form>
                        <p class="newsletter-response mt-10" style="display:none;"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pf-footer-copyright v1 text-center pt-35 pb-60">
        <div class="container d-flex justify-content-md-between justify-content-center flex-wrap z-3 p-relative wow pfFadeInUp" data-wow-duration=".4s" data-wow-delay=".5s">
            <p class="pf-footer-text">© <?php echo esc_html( date('Y') ); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'skinura'); ?></p>
            <p class="pf-footer-text"><a href="#"><?php esc_html_e('Terms &amp; Conditions', 'skinura'); ?></a><a href="#"><?php esc_html_e('Privacy Policy', 'skinura'); ?></a></p>
        </div>
    </div>
</footer>

<?php endif; ?>

<div class="back-to-top"><i class="far fa-angle-up"></i></div>
</div><!-- #smooth-content -->
</div><!-- #smooth-wrapper -->
<?php wp_footer(); ?>
</body>
</html>
