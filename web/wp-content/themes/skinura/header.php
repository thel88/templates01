<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ( ! has_site_icon() ) : ?>
    <link rel="shortcut icon" href="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/favicon.png" type="image/png">
    <?php endif; ?>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Loader -->
<div class="preloader"><div class="loader"></div></div>

<!-- OffCanvas Overlay -->
<div class="pf-offcanvas-overlay"></div>
<div class="pf-offcanvas">
    <div class="pf-offcanvas-header mb-30">
        <div class="pf-offcanvas-logo">
            <a href="<?php echo esc_url( home_url('/') ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo/Logo-02.png" alt="<?php bloginfo('name'); ?>"></a>
        </div>
        <div class="pf-offcanvas-close">
            <button class="pf-offcanvas-close-button"><i class="fal fa-times"></i></button>
        </div>
    </div>
    <div class="pf-offcanvas-menu mb-30">
        <nav><?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>']); ?></nav>
    </div>
    <div class="pf-offcanvas-info mb-40">
        <h3 class="pf-offcanvas-title">Information</h3>
        <span><a href="tel:1234567890">(123) 456-7890</a></span>
        <span><a href="mailto:contact@skinura.com">contact@skinura.com</a></span>
    </div>
    <div class="pf-offcanvas-social">
        <h3 class="pf-offcanvas-title mb-20">Follow Us</h3>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
    </div>
</div>

<header id="pf-header-sticky" class="pf-header-area">
    <div class="container">
        <div class="pf-header-row v1 d-flex justify-content-between align-items-center">
            <div class="pf-header-col">
                <div class="pf-header-logo">
                    <a href="<?php echo esc_url( home_url('/') ); ?>">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo/Logo-02.png" alt="<?php bloginfo('name'); ?>">
                    </a>
                </div>
            </div>
            <div class="pf-header-col d-flex align-items-center">
                <div class="pf-main-menu d-none d-xl-block">
                    <nav class="pf-mobile-menu-active">
                        <?php wp_nav_menu([
                            'theme_location' => 'primary',
                            'container'      => false,
                            'items_wrap'     => '<ul>%3$s</ul>',
                        ]); ?>
                    </nav>
                </div>
                <div class="pf-header-right d-flex align-items-center">
                    <?php if (class_exists('WooCommerce')) : ?>
                    <div class="pf-header-cart">
                        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>">
                            <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.8503 13.6903C9.52303 13.6903 10.0691 14.2364 10.0691 14.9091C10.0691 15.5818 9.52303 16.1279 8.8503 16.1279C8.17758 16.1279 7.63152 15.5818 7.63152 14.9091C7.63152 14.2364 8.17758 13.6903 8.8503 13.6903ZM14.1515 13.6903C14.8242 13.6903 15.3703 14.2364 15.3703 14.9091C15.3703 15.5818 14.8242 16.1279 14.1515 16.1279C13.4788 16.1279 12.9327 15.5818 12.9327 14.9091C12.9327 14.2364 13.4788 13.6903 14.1515 13.6903ZM0.757576 1.51515H2.47939C2.81455 1.51515 3.10909 1.73879 3.19879 2.06242C3.77939 4.15091 5.03273 8.66242 5.61515 10.7582C5.88849 11.743 6.78546 12.4242 7.80667 12.4242H15.1655C16.2097 12.4242 17.12 11.7133 17.3727 10.7C17.8855 8.65091 18.9036 4.57758 18.9036 4.57758C18.96 4.35151 18.9091 4.11152 18.7655 3.92788C18.6218 3.74364 18.4018 3.63636 18.1685 3.63636H7.63152C7.21333 3.63636 6.87394 3.97576 6.87394 4.39394C6.87394 4.81212 7.21333 5.15152 7.63152 5.15152H17.1982L15.9024 10.3339C15.8182 10.6721 15.5139 10.9091 15.1655 10.9091H7.80667C7.46546 10.9091 7.16606 10.6812 7.07455 10.3527C6.49212 8.25697 5.23879 3.74485 4.65879 1.65697C4.38788 0.678182 3.49576 0 2.47939 0H0.757576C0.339394 0 0 0.339394 0 0.757576C0 1.17576 0.339394 1.51515 0.757576 1.51515Z" fill="currentColor"/></svg>
                            <span class="text">Cart</span>
                            <span class="header-quantity"><?php echo absint( WC()->cart->get_cart_contents_count() ); ?></span>
                        </a>
                    </div>
                    <?php endif; ?>
                    <div class="pf-header-button d-md-block d-none">
                        <a href="<?php echo esc_url( home_url('/contact') ); ?>">Book a Consultation</a>
                    </div>
                </div>
                <div class="pf-header-toggle-wrapper d-xl-none">
                    <button class="pf-header-toggle"><i class="fal fa-bars"></i></button>
                </div>
            </div>
        </div>
    </div>
</header>

<div id="smooth-wrapper">
<div id="smooth-content">
<main>
