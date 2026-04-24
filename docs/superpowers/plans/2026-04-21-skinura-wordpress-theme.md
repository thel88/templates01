# Skinura WordPress Theme Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convert the Skinura HTML template into a fully functional WordPress theme with WooCommerce shop, custom post types for Services and Team, and imported content.

**Architecture:** Custom WordPress theme (no page builder) directly converting the HTML template's structure into PHP templates. WooCommerce handles shop/cart/checkout. Services and Team use Custom Post Types managed via WP-CLI.

**Tech Stack:** WordPress 6.x, PHP 8.4, WooCommerce, ddev (https://skinura.ddev.site), MariaDB 11.8, Bootstrap 5, GSAP, Swiper, jQuery

---

## File Map

**Theme root:** `web/wp-content/themes/skinura/`

| File | Purpose |
|------|---------|
| `style.css` | Theme declaration header |
| `functions.php` | Enqueue assets, register menus/sidebars, CPTs, theme support |
| `header.php` | Global header: offcanvas, nav, cart icon |
| `footer.php` | Global footer: widgets, copyright, all JS |
| `index.php` | Fallback template |
| `front-page.php` | Homepage (banner, about, services, products, team, blog sections) |
| `page.php` | Generic page fallback |
| `404.php` | 404 error page |
| `page-about.php` | About Us page template |
| `page-contact.php` | Contact page with booking form |
| `page-services.php` | Services archive listing |
| `single-service.php` | Service detail page |
| `page-team.php` | Team listing page |
| `single-team.php` | Team member detail |
| `archive.php` | Blog archive (grid layout) |
| `single.php` | Blog post detail |
| `woocommerce/archive-product.php` | Shop listing |
| `woocommerce/single-product.php` | Product detail |
| `woocommerce/cart/cart.php` | Cart page |
| `woocommerce/checkout/form-checkout.php` | Checkout page |
| `template-parts/header-nav.php` | Navigation markup |
| `template-parts/footer-widgets.php` | Footer columns |
| `template-parts/content-service.php` | Service card partial |
| `template-parts/content-team.php` | Team member card partial |
| `template-parts/content-post.php` | Blog post card partial |
| `assets/` | Copied from FE: css/, js/, img/, fonts/ |

---

## Task 1: Create Theme Directory & Copy Assets

**Files:**
- Create: `web/wp-content/themes/skinura/` (directory)
- Create: `web/wp-content/themes/skinura/assets/` (all subdirs)

- [ ] **Step 1: Create theme directory and copy assets**

```bash
mkdir -p /home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura
cp -r /home/theluu/Desktop/Projects/skinura/skinura/assets \
      /home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura/
```

- [ ] **Step 2: Verify assets copied**

```bash
ls /home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura/assets/
```
Expected: `css  fonts  img  js`

- [ ] **Step 3: Commit**

```bash
cd /home/theluu/Desktop/Projects/skinura
git init
git add web/wp-content/themes/skinura/assets/
git commit -m "feat: add skinura theme assets"
```

---

## Task 2: style.css and functions.php

**Files:**
- Create: `web/wp-content/themes/skinura/style.css`
- Create: `web/wp-content/themes/skinura/functions.php`

- [ ] **Step 1: Create style.css (theme declaration)**

```css
/*
Theme Name: Skinura
Theme URI: https://skinura.ddev.site
Description: Skinura Skin Care WordPress Theme
Version: 1.0.0
Author: Skinura
Text Domain: skinura
*/
```

- [ ] **Step 2: Create functions.php**

```php
<?php
defined('ABSPATH') || exit;

function skinura_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'skinura'),
        'footer'  => __('Footer Menu', 'skinura'),
    ]);
}
add_action('after_setup_theme', 'skinura_setup');

function skinura_enqueue() {
    $v = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri() . '/assets';

    wp_enqueue_style('magnific',     $uri . '/css/magnific-popup.css', [], $v);
    wp_enqueue_style('fontawesome',  $uri . '/css/fontawesome-pro.css', [], $v);
    wp_enqueue_style('bootstrap',    $uri . '/css/bootstrap.min.css', [], $v);
    wp_enqueue_style('swiper',       $uri . '/css/swiper-bundle.min.css', [], $v);
    wp_enqueue_style('slick',        $uri . '/css/slick.css', [], $v);
    wp_enqueue_style('nice-select',  $uri . '/css/nice-select.css', [], $v);
    wp_enqueue_style('skinura-main', $uri . '/css/style.css', [], $v);

    wp_enqueue_script('jquery');
    wp_enqueue_script('bootstrap',      $uri . '/js/bootstrap.bundle.js', ['jquery'], $v, true);
    wp_enqueue_script('ajax-form',      $uri . '/js/ajax-form.js', ['jquery'], $v, true);
    wp_enqueue_script('gsap',           $uri . '/js/gsap.min.js', [], $v, true);
    wp_enqueue_script('scroll-trigger', $uri . '/js/ScrollTrigger.min.js', ['gsap'], $v, true);
    wp_enqueue_script('scroll-smoother',$uri . '/js/ScrollSmoother.min.js', ['gsap'], $v, true);
    wp_enqueue_script('magnific-js',    $uri . '/js/jquery.magnific-popup.min.js', ['jquery'], $v, true);
    wp_enqueue_script('swiper-js',      $uri . '/js/swiper-bundle.min.js', [], $v, true);
    wp_enqueue_script('slick-js',       $uri . '/js/slick.min.js', ['jquery'], $v, true);
    wp_enqueue_script('nice-select-js', $uri . '/js/jquery.nice-select.min.js', ['jquery'], $v, true);
    wp_enqueue_script('purecounter',    $uri . '/js/purecounter.js', [], $v, true);
    wp_enqueue_script('wow',            $uri . '/js/wow.min.js', [], $v, true);
    wp_enqueue_script('skinura-main',   $uri . '/js/main.js', ['jquery'], $v, true);
}
add_action('wp_enqueue_scripts', 'skinura_enqueue');

/* ── Custom Post Types ── */
function skinura_register_cpts() {
    // Services
    register_post_type('service', [
        'labels'      => ['name' => 'Services', 'singular_name' => 'Service'],
        'public'      => true,
        'has_archive' => false,
        'supports'    => ['title','editor','thumbnail','excerpt'],
        'menu_icon'   => 'dashicons-heart',
        'rewrite'     => ['slug' => 'services'],
    ]);

    // Team
    register_post_type('team_member', [
        'labels'      => ['name' => 'Team', 'singular_name' => 'Team Member'],
        'public'      => true,
        'has_archive' => false,
        'supports'    => ['title','editor','thumbnail','excerpt'],
        'menu_icon'   => 'dashicons-groups',
        'rewrite'     => ['slug' => 'team'],
    ]);
}
add_action('init', 'skinura_register_cpts');

/* ── Custom Meta Boxes ── */
function skinura_add_meta_boxes() {
    add_meta_box('service_meta', 'Service Details', 'skinura_service_meta_cb', 'service', 'normal');
    add_meta_box('team_meta',    'Team Member Details', 'skinura_team_meta_cb', 'team_member', 'normal');
}
add_action('add_meta_boxes', 'skinura_add_meta_boxes');

function skinura_service_meta_cb($post) {
    $price    = get_post_meta($post->ID, '_service_price', true);
    $duration = get_post_meta($post->ID, '_service_duration', true);
    $category = get_post_meta($post->ID, '_service_category', true);
    wp_nonce_field('skinura_service_meta', 'skinura_service_nonce');
    echo '<p><label>Price: <input name="_service_price" value="' . esc_attr($price) . '" /></label></p>';
    echo '<p><label>Duration: <input name="_service_duration" value="' . esc_attr($duration) . '" /></label></p>';
    echo '<p><label>Category: <input name="_service_category" value="' . esc_attr($category) . '" /></label></p>';
}

function skinura_team_meta_cb($post) {
    $role    = get_post_meta($post->ID, '_team_role', true);
    $twitter = get_post_meta($post->ID, '_team_twitter', true);
    $insta   = get_post_meta($post->ID, '_team_instagram', true);
    wp_nonce_field('skinura_team_meta', 'skinura_team_nonce');
    echo '<p><label>Role/Position: <input name="_team_role" value="' . esc_attr($role) . '" /></label></p>';
    echo '<p><label>Twitter URL: <input name="_team_twitter" value="' . esc_attr($twitter) . '" /></label></p>';
    echo '<p><label>Instagram URL: <input name="_team_instagram" value="' . esc_attr($insta) . '" /></label></p>';
}

function skinura_save_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['skinura_service_nonce']) && wp_verify_nonce($_POST['skinura_service_nonce'], 'skinura_service_meta')) {
        foreach (['_service_price','_service_duration','_service_category'] as $key) {
            if (isset($_POST[$key])) update_post_meta($post_id, $key, sanitize_text_field($_POST[$key]));
        }
    }

    if (isset($_POST['skinura_team_nonce']) && wp_verify_nonce($_POST['skinura_team_nonce'], 'skinura_team_meta')) {
        foreach (['_team_role','_team_twitter','_team_instagram'] as $key) {
            if (isset($_POST[$key])) update_post_meta($post_id, $key, sanitize_text_field($_POST[$key]));
        }
    }
}
add_action('save_post', 'skinura_save_meta');

/* ── WooCommerce: remove default wrappers ── */
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10);
```

- [ ] **Step 3: Verify theme is recognised by WordPress**

```bash
cd /home/theluu/Desktop/Projects/skinura
ddev wp theme list
```
Expected: `skinura` appears in the list with status `inactive`.

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/style.css web/wp-content/themes/skinura/functions.php
git commit -m "feat: theme declaration and functions (CPTs, enqueue)"
```

---

## Task 3: header.php and footer.php

**Files:**
- Create: `web/wp-content/themes/skinura/header.php`
- Create: `web/wp-content/themes/skinura/footer.php`

- [ ] **Step 1: Create header.php**

```php
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/img/favicon.png" type="image/png">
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
            <a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/Logo-02.png" alt="<?php bloginfo('name'); ?>"></a>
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
                    <a href="<?php echo home_url('/'); ?>">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/Logo-02.png" alt="<?php bloginfo('name'); ?>">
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
                        <a href="<?php echo wc_get_cart_url(); ?>">
                            <svg width="19" height="17" viewBox="0 0 19 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M8.8503 13.6903C9.52303 13.6903 10.0691 14.2364 10.0691 14.9091C10.0691 15.5818 9.52303 16.1279 8.8503 16.1279C8.17758 16.1279 7.63152 15.5818 7.63152 14.9091C7.63152 14.2364 8.17758 13.6903 8.8503 13.6903ZM14.1515 13.6903C14.8242 13.6903 15.3703 14.2364 15.3703 14.9091C15.3703 15.5818 14.8242 16.1279 14.1515 16.1279C13.4788 16.1279 12.9327 15.5818 12.9327 14.9091C12.9327 14.2364 13.4788 13.6903 14.1515 13.6903ZM0.757576 1.51515H2.47939C2.81455 1.51515 3.10909 1.73879 3.19879 2.06242C3.77939 4.15091 5.03273 8.66242 5.61515 10.7582C5.88849 11.743 6.78546 12.4242 7.80667 12.4242H15.1655C16.2097 12.4242 17.12 11.7133 17.3727 10.7C17.8855 8.65091 18.9036 4.57758 18.9036 4.57758C18.96 4.35151 18.9091 4.11152 18.7655 3.92788C18.6218 3.74364 18.4018 3.63636 18.1685 3.63636H7.63152C7.21333 3.63636 6.87394 3.97576 6.87394 4.39394C6.87394 4.81212 7.21333 5.15152 7.63152 5.15152H17.1982L15.9024 10.3339C15.8182 10.6721 15.5139 10.9091 15.1655 10.9091H7.80667C7.46546 10.9091 7.16606 10.6812 7.07455 10.3527C6.49212 8.25697 5.23879 3.74485 4.65879 1.65697C4.38788 0.678182 3.49576 0 2.47939 0H0.757576C0.339394 0 0 0.339394 0 0.757576C0 1.17576 0.339394 1.51515 0.757576 1.51515Z" fill="currentColor"/></svg>
                            <span class="text">Cart</span>
                            <span class="header-quantity"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        </a>
                    </div>
                    <?php endif; ?>
                    <div class="pf-header-button d-md-block d-none">
                        <a href="<?php echo home_url('/contact'); ?>">Book a Consultation</a>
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
```

- [ ] **Step 2: Create footer.php**

```php
</main>
<footer class="pf-footer-area pf-footer-two">
    <div class="pf-footer-top-area" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/img/Footer/footer-bg.png');">
        <div class="container">
            <div class="pf-footer-cta-two pt-50 pb-50">
                <div class="row align-items-center">
                    <div class="col-xl-8">
                        <h2 class="pf-footer-cta-title color-2nd">Ready to Transform Your Skin?</h2>
                    </div>
                    <div class="col-xl-4 text-xl-end">
                        <a class="theme-btn style-one bg-2nd" href="<?php echo home_url('/contact'); ?>">Book a Consultation</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pf-footer-widget-area pt-80 pb-50">
        <div class="container">
            <div class="row gap-y-30">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-1">
                        <div class="pf-footer-logo mb-30">
                            <a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo/Logo-02.png" alt="<?php bloginfo('name'); ?>"></a>
                        </div>
                        <p class="mb-30"><?php bloginfo('description'); ?></p>
                        <div class="pf-footer-phone">
                            <strong>Phone: </strong><a href="tel:1234567890">(123) 456-7890</a>
                        </div>
                        <div class="pf-footer-email">
                            <strong>Email: </strong><a href="mailto:contact@skinura.com">contact@skinura.com</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-2">
                        <h3 class="pf-footer-title">Menu</h3>
                        <ul>
                            <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
                            <li><a href="<?php echo home_url('/about'); ?>">About Us</a></li>
                            <li><a href="<?php echo home_url('/services'); ?>">Services</a></li>
                            <li><a href="<?php echo wc_get_page_permalink('shop'); ?>">Shop</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-3">
                        <h3 class="pf-footer-title">Explore</h3>
                        <ul>
                            <li><a href="<?php echo home_url('/blog'); ?>">Blog</a></li>
                            <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms &amp; Conditions</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                    <div class="pf-footer-widget pf-footer-col-4">
                        <h3 class="pf-footer-title">Follow Us</h3>
                        <a href="#">Facebook<i class="fal fa-arrow-right"></i></a>
                        <a href="#">Instagram<i class="fal fa-arrow-right"></i></a>
                        <a href="#">LinkedIn<i class="fal fa-arrow-right"></i></a>
                        <a href="#">TikTok<i class="fal fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="pf-footer-copyright pf-footer-copyright-two text-center pt-35 pb-35">
        <p class="pf-footer-text">© <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
    </div>
</footer>

<div class="back-to-top"><i class="far fa-angle-up"></i></div>
</div><!-- #smooth-content -->
</div><!-- #smooth-wrapper -->
<?php wp_footer(); ?>
</body>
</html>
```

- [ ] **Step 3: Create index.php (fallback)**

```php
<?php get_header(); ?>
<div class="container pt-130 pb-130">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
    <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
```

- [ ] **Step 4: Activate theme**

```bash
cd /home/theluu/Desktop/Projects/skinura
ddev wp theme activate skinura
```
Expected: `Success: Switched to 'Skinura' theme.`

- [ ] **Step 5: Verify site loads**

```bash
curl -s -o /dev/null -w "%{http_code}" https://skinura.ddev.site/
```
Expected: `200`

- [ ] **Step 6: Commit**

```bash
git add web/wp-content/themes/skinura/header.php web/wp-content/themes/skinura/footer.php web/wp-content/themes/skinura/index.php
git commit -m "feat: header, footer, index templates — theme activates"
```

---

## Task 4: front-page.php (Homepage)

**Files:**
- Create: `web/wp-content/themes/skinura/front-page.php`

- [ ] **Step 1: Create front-page.php**

```php
<?php get_header(); ?>

<!-- Hero -->
<section class="pf-banner-area pt-160">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="pf-banner-heading btn-style-two">
                    <div class="pf-banner-heading-area p-relative">
                        <h2 class="pf-banner-title mb-20 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">Let Your Skin Breathe</h2>
                        <img class="wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s" src="<?php echo get_template_directory_uri(); ?>/assets/img/banner/text-style-img.png" alt="">
                    </div>
                    <p class="wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">Let your skin breathe naturally with our gentle, nourishing formulas designed to cleanse, hydrate, and restore</p>
                    <a class="theme-btn style-one bg-2nd wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".6s" href="<?php echo home_url('/contact'); ?>">Book a Consultation</a>
                </div>
            </div>
        </div>
        <div class="row align-items-end justify-content-center mt--100">
            <div class="col-xl-4 col-lg-4 col-md-8">
                <div class="pf-banner-product wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".7s">
                    <div class="pf-banner-product-thumb text-center mb-40">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/banner/banner-product-img.png" alt="">
                    </div>
                    <div class="pf-banner-product-info">
                        <h3><a href="<?php echo class_exists('WooCommerce') ? wc_get_page_permalink('shop') : '#'; ?>">Skin care Product Collection</a></h3>
                        <a class="icon" href="<?php echo class_exists('WooCommerce') ? wc_get_page_permalink('shop') : '#'; ?>"><i class="far fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-md-8 d-lg-block d-none">
                <div class="pf-banner-thumb wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".8s">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/banner/thumb.png" alt="">
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-8 offset-xl-1 offset-lg-0">
                <div class="pf-banner-info mb-70 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".9s">
                    <div class="pf-banner-video p-relative mb-50">
                        <img class="w-100" src="<?php echo get_template_directory_uri(); ?>/assets/img/banner/video-bg-img.png" alt="">
                        <div class="video-icon">
                            <a class="popup-video" href="https://www.youtube.com/watch?v=Fjf20HmHRd8"><i class="fas fa-play"></i></a>
                        </div>
                    </div>
                    <div class="pf-banner-client">
                        <img class="mb-30" src="<?php echo get_template_directory_uri(); ?>/assets/img/banner/banner-client-img.png" alt="">
                        <div class="pf-banner-counter">
                            <div class="counter mr-10">
                                <span class="purecounter" data-purecounter-start="0" data-purecounter-end="67">67</span><span>k+</span>
                            </div>
                            <p>Satisfied Clients</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Logo Slider -->
<div class="pf-logo-slider-area home-two p-relative pb-30 pt-30 bg-2nd-color">
    <div class="pf-logo-slider">
        <div class="swiper pf-logo-slider-active">
            <div class="swiper-wrapper pf-logo-slider-transtion align-items-center">
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                <div class="swiper-slide">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-slider/logo-0<?php echo $i; ?>.png" alt="">
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>

<!-- About -->
<section class="pf-about-us-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row mb-30">
            <div class="col-xl-8">
                <div class="section-title-area text-xl-start text-center">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">About</span>
                    <h2 class="section-title mb-30 color-2nd wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">Dedicated to delivering exceptional skincare experiences that inspire</h2>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="pf-about-us-thumb wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".5s">
                    <img class="br-10" src="<?php echo get_template_directory_uri(); ?>/assets/img/About/about-home-two.png" alt="">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3">
                <div class="pf-about-rotated-circle">
                    <svg viewBox="0 0 200 200" class="rotating">
                        <path id="circlePath" d="M 100,100 m -75,0 a 75,75 0 1,1 150,0 a 75,75 0 1,1 -150,0"/>
                        <text><textPath href="#circlePath">GET IN TOUCH • GET IN TOUCH • GET IN TOUCH</textPath></text>
                    </svg>
                    <div class="arrow"><a href="<?php echo home_url('/contact'); ?>"><i class="fal fa-long-arrow-right"></i></a></div>
                </div>
            </div>
            <div class="col-xl-6">
                <p class="mb-20 wow pfFadeInUp">Glow naturally every single day with carefully crafted skincare products. Infused with gentle, nourishing ingredients, each formula supports healthy, radiant skin.</p>
                <a class="theme-btn style-one bg-2nd wow pfFadeInUp" href="<?php echo home_url('/about'); ?>">More About Us</a>
            </div>
        </div>
        <div class="pf-about-us-count wow pfFadeInUp pt-130">
            <div class="pf-about-us-count-box"><h3 class="counter"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="200">200</span><span>K</span></h3><p>Total Clients</p></div>
            <div class="pf-about-us-count-box"><h3 class="counter"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="51">51</span><span>K</span></h3><p>Completed Projects</p></div>
            <div class="pf-about-us-count-box"><h3 class="counter"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="12">12</span><span>+</span></h3><p>National Awards</p></div>
            <div class="pf-about-us-count-box"><h3 class="counter"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="50">50</span><span>M</span></h3><p>Happy Customers</p></div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="pf-services-area pt-130">
    <div class="container">
        <div class="row align-items-center mb-70">
            <div class="col-xl-6">
                <div class="section-title-area wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">Our Services</span>
                    <h2 class="section-title color-2nd">Tailored Treatments for Radiant Skin</h2>
                </div>
            </div>
            <div class="col-xl-6">
                <p class="wow pfFadeInUp">Discover personalized skincare treatments designed to meet your unique needs.</p>
            </div>
        </div>
        <div class="row gap-x-140 pb-130 services-pin">
            <div class="col-xl-5 col-lg-5">
                <div class="services-pin-space">
                    <div class="pf-services-pin">
                        <div class="pf-services-box mb-50">
                            <h3 class="pf-services-title home-one mb-15">All Services</h3>
                            <p class="mb-60">Replenishes deep hydration, soothes irritation, and helps restore the skin's natural glow.</p>
                            <div class="pf-services-btn">
                                <a class="theme-btn style-two color-2nd" href="<?php echo home_url('/services'); ?>">View All</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7 col-lg-7">
                <div class="pf-services-right">
                    <?php
                    $services = new WP_Query(['post_type' => 'service', 'posts_per_page' => 4, 'post_status' => 'publish']);
                    $imgs = ['services-thumb-01.png','services-thumb-02.png','services-thumb-03.png','services-thumb-04.png'];
                    $i = 0;
                    while ($services->have_posts()) : $services->the_post(); ?>
                    <div class="pf-services-item">
                        <div class="pf-services-img">
                            <?php if (has_post_thumbnail()) : the_post_thumbnail('medium');
                            else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/services/<?php echo $imgs[$i % 4]; ?>" alt=""><?php endif; ?>
                        </div>
                        <div class="pf-services-right-content">
                            <h3 class="pf-services-right-title mb-15"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p class="mb-40"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            <div class="pf-services-btn">
                                <a class="theme-btn style-two color-2nd" href="<?php the_permalink(); ?>">Read More</a>
                            </div>
                        </div>
                    </div>
                    <?php $i++; endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Products -->
<section class="pf-products-area bg-2nd-color pt-130 pb-130">
    <div class="container">
        <div class="row align-items-center mb-60">
            <div class="col-xl-5 col-lg-7">
                <div class="section-title-area wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">Our Products</span>
                    <h2 class="section-title color-2nd">Skincare Essentials for Every Skin Type</h2>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5">
                <p class="wow pfFadeInUp">Discover our range of skincare products crafted to nourish, protect, and illuminate your skin.</p>
            </div>
            <div class="col-xl-3 text-xl-end">
                <a class="theme-btn style-two color-2nd" href="<?php echo class_exists('WooCommerce') ? wc_get_page_permalink('shop') : '#'; ?>">View All Products</a>
            </div>
        </div>
        <div class="row gap-x-30 gap-y-30">
            <?php if (class_exists('WooCommerce')) :
                $products = new WP_Query(['post_type' => 'product', 'posts_per_page' => 4, 'post_status' => 'publish']);
                while ($products->have_posts()) : $products->the_post();
                    global $product; ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="pf-product wow pfFadeInUp">
                        <div class="pf-product__img">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('woocommerce_thumbnail'); ?></a>
                        </div>
                        <div class="pf-product__box">
                            <div class="pf-product-content">
                                <div class="pf-product__title"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
                                <div class="pf-product__price"><?php echo $product->get_price_html(); ?></div>
                            </div>
                            <div class="pf-product__btn text-center">
                                <a class="theme-btn style-two" href="<?php the_permalink(); ?>">View Product</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; wp_reset_postdata();
            endif; ?>
        </div>
    </div>
</section>

<!-- Team -->
<section class="pf-team-area bg-2nd-color pb-130">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5">
                <div class="section-title-area text-center mb-70 wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">Our Team</span>
                    <h2 class="section-title color-2nd">Meet Our Expert Skin Specialists</h2>
                </div>
            </div>
        </div>
        <div class="row gap-x-30 gap-y-30">
            <?php
            $team = new WP_Query(['post_type' => 'team_member', 'posts_per_page' => 4, 'post_status' => 'publish']);
            $tdefaults = ['team-01.png','team-02.png','team-03.png','team-04.png'];
            $ti = 0;
            while ($team->have_posts()) : $team->the_post(); ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="pf-team-member wow pfFadeInUp">
                    <div class="pf-team-thumb">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('medium');
                        else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/team/<?php echo $tdefaults[$ti % 4]; ?>" alt=""><?php endif; ?>
                    </div>
                    <div class="pf-team-content">
                        <h3 class="pf-team-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(get_post_meta(get_the_ID(), '_team_role', true)); ?></p>
                    </div>
                </div>
            </div>
            <?php $ti++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<!-- Blog -->
<section class="pf-news-area bg-2nd-color pb-130">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5">
                <div class="section-title-area text-center mb-70 wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">Our Blog</span>
                    <h2 class="section-title">Glow Smarter Beauty &amp; Wellness Blog</h2>
                </div>
            </div>
        </div>
        <div class="row gap-x-30 gap-y-30">
            <?php $posts = new WP_Query(['post_type' => 'post', 'posts_per_page' => 2, 'post_status' => 'publish']);
            while ($posts->have_posts()) : $posts->the_post(); ?>
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="pf-news wow pfFadeInUp">
                    <div class="pf-news-thumb">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('large');
                        else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/news-thumb-01.png" alt=""><?php endif; ?>
                    </div>
                    <div class="pf-news-content">
                        <div class="pf-news-meta mb-15">
                            <div class="pf-news-cat"><span>[ <?php the_category(', '); ?> ]</span></div>
                            <div class="pf-news-date"><span>[ <?php echo get_the_date('F d, Y'); ?> ]</span></div>
                        </div>
                        <h3 class="pf-news-title mb-30"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="pf-news-footer pt-30 align-items-center">
                            <div class="pf-news-btn"><a class="theme-btn style-two" href="<?php the_permalink(); ?>">Read More</a></div>
                            <div class="pf-news-author">
                                <img src="<?php echo get_avatar_url(get_the_author_meta('ID'), ['size' => 40]); ?>" alt="">
                                <a href="#">By <?php the_author(); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 2: Set homepage in WordPress**

```bash
ddev wp post create --post_type=page --post_title="Home" --post_status=publish --porcelain
# Note the ID returned, then:
ddev wp option update show_on_front page
ddev wp option update page_on_front <ID_FROM_ABOVE>
```

- [ ] **Step 3: Verify homepage loads with 200**

```bash
curl -s -o /dev/null -w "%{http_code}" https://skinura.ddev.site/
```
Expected: `200`

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/front-page.php
git commit -m "feat: homepage template with all sections"
```

---

## Task 5: page-about.php, page-contact.php, 404.php

**Files:**
- Create: `web/wp-content/themes/skinura/page-about.php`
- Create: `web/wp-content/themes/skinura/page-contact.php`
- Create: `web/wp-content/themes/skinura/404.php`
- Create: `web/wp-content/themes/skinura/page.php`

- [ ] **Step 1: Create page-about.php**

Read the about.html file for structure:
```bash
sed -n '180,500p' /home/theluu/Desktop/Projects/skinura/skinura/about.html
```

```php
<?php /* Template Name: About */ get_header(); ?>

<section class="pf-page-header pt-160 pb-130" style="background-image:url('<?php echo get_template_directory_uri(); ?>/assets/img/About/about-bg.png');">
    <div class="container">
        <h2 class="page-title text-center color-2nd">About Us</h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> / <span>About Us</span>
        </div>
    </div>
</section>

<section class="pf-about-us-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row align-items-center gap-y-50">
            <div class="col-xl-6">
                <div class="pf-about-thumb wow pfFadeInUp">
                    <?php if (has_post_thumbnail()) : the_post_thumbnail('large', ['class' => 'br-10 w-100']);
                    else : ?><img class="br-10 w-100" src="<?php echo get_template_directory_uri(); ?>/assets/img/About/about-01.png" alt=""><?php endif; ?>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="section-title-area wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">About Us</span>
                    <h2 class="section-title mb-30 color-2nd"><?php the_title(); ?></h2>
                    <div class="pf-about-content"><?php the_content(); ?></div>
                    <a class="theme-btn style-one bg-2nd mt-40" href="<?php echo home_url('/contact'); ?>">Book a Consultation</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team preview -->
<section class="pf-team-area bg-2nd-color pt-130 pb-130">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5">
                <div class="section-title-area text-center mb-70 wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">Our Team</span>
                    <h2 class="section-title color-2nd">Meet Our Specialists</h2>
                </div>
            </div>
        </div>
        <div class="row gap-x-30 gap-y-30">
            <?php $team = new WP_Query(['post_type' => 'team_member', 'posts_per_page' => 4]);
            $timg = ['team-01.png','team-02.png','team-03.png','team-04.png']; $ti = 0;
            while ($team->have_posts()) : $team->the_post(); ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="pf-team-member wow pfFadeInUp">
                    <div class="pf-team-thumb">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('medium');
                        else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/team/<?php echo $timg[$ti%4]; ?>" alt=""><?php endif; ?>
                    </div>
                    <div class="pf-team-content">
                        <h3 class="pf-team-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html(get_post_meta(get_the_ID(),'_team_role',true)); ?></p>
                    </div>
                </div>
            </div>
            <?php $ti++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 2: Create page-contact.php**

```php
<?php /* Template Name: Contact */ get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd">Contact Us</h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> / <span>Contact</span>
        </div>
    </div>
</section>

<section class="pf-contact-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-y-50">
            <div class="col-xl-5">
                <div class="pf-contact-info wow pfFadeInUp">
                    <span class="section-subtitle mb-20 color-2nd border-2nd-color">Contact Us</span>
                    <h2 class="section-title mb-30 color-2nd">Get In Touch With Us</h2>
                    <div class="pf-contact-item mb-20">
                        <i class="fal fa-map-marker-alt"></i>
                        <span>Avenue de Roma 158b, Lisboa</span>
                    </div>
                    <div class="pf-contact-item mb-20">
                        <i class="fal fa-phone"></i>
                        <a href="tel:1234567890">(123) 456-7890</a>
                    </div>
                    <div class="pf-contact-item mb-20">
                        <i class="fal fa-envelope"></i>
                        <a href="mailto:contact@skinura.com">contact@skinura.com</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="pf-booking-form wow pfFadeInUp">
                    <form class="skinura-contact-form" method="post">
                        <?php wp_nonce_field('skinura_contact', 'skinura_nonce'); ?>
                        <div class="row gap-y-20">
                            <div class="col-xl-6"><div class="form-group"><label>Name</label><input type="text" class="form_control" name="name" placeholder="Enter your name*" required></div></div>
                            <div class="col-xl-6"><div class="form-group"><label>Email</label><input type="email" class="form_control" name="email" placeholder="Enter your email*" required></div></div>
                            <div class="col-xl-6"><div class="form-group"><label>Phone</label><input type="text" class="form_control" name="phone" placeholder="Enter your phone*"></div></div>
                            <div class="col-xl-6"><div class="form-group"><label>Service</label>
                                <select class="wide" name="services">
                                    <option value="" disabled selected>Select Service</option>
                                    <?php $svcs = new WP_Query(['post_type'=>'service','posts_per_page'=>-1]);
                                    while($svcs->have_posts()):$svcs->the_post(); ?>
                                    <option value="<?php the_ID(); ?>"><?php the_title(); ?></option>
                                    <?php endwhile; wp_reset_postdata(); ?>
                                </select>
                            </div></div>
                            <div class="col-xl-6"><div class="form-group"><label>Date</label><input type="date" class="form_control" name="schedule" required></div></div>
                            <div class="col-xl-12"><div class="form-group"><label>Message</label><textarea class="form_control" name="message" rows="5" placeholder="Write your message..."></textarea></div></div>
                            <div class="col-xl-12">
                                <button type="submit" class="theme-btn style-one bg-2nd w-100">Send Message</button>
                                <p class="ajax-response mt-20"></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 3: Create 404.php**

```php
<?php get_header(); ?>
<section class="pf-error-area pt-160 pb-130 bg-2nd-color">
    <div class="container text-center">
        <div class="pf-error-thumb mb-40">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/404/404.png" alt="404">
        </div>
        <h2 class="mb-20 color-2nd">Page Not Found</h2>
        <p class="mb-40">The page you are looking for doesn't exist or has been moved.</p>
        <a class="theme-btn style-one bg-2nd" href="<?php echo home_url('/'); ?>">Back to Home</a>
    </div>
</section>
<?php get_footer(); ?>
```

- [ ] **Step 4: Create page.php (generic page)**

```php
<?php get_header(); ?>
<section class="pf-page-header pt-160 pb-80">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
    </div>
</section>
<section class="pf-page-content pt-80 pb-130 bg-2nd-color">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
        <div class="pf-page-entry"><?php the_content(); ?></div>
        <?php endwhile; ?>
    </div>
</section>
<?php get_footer(); ?>
```

- [ ] **Step 5: Create About and Contact pages in WordPress**

```bash
# About page
ABOUT_ID=$(ddev wp post create --post_type=page --post_title="About Us" --post_status=publish --post_content="Skinura is a premier skin care studio dedicated to healthy, glowing skin. Our expert team of licensed estheticians provides personalized treatments for every skin type." --porcelain)
ddev wp post meta add $ABOUT_ID _wp_page_template page-about.php

# Contact page
CONTACT_ID=$(ddev wp post create --post_type=page --post_title="Contact" --post_status=publish --post_content="" --porcelain)
ddev wp post meta add $CONTACT_ID _wp_page_template page-contact.php
```

- [ ] **Step 6: Set permalink to page slug**

```bash
ddev wp rewrite flush
```

- [ ] **Step 7: Verify pages load**

```bash
curl -s -o /dev/null -w "%{http_code}" https://skinura.ddev.site/about-us/
curl -s -o /dev/null -w "%{http_code}" https://skinura.ddev.site/contact/
```
Expected: both `200`

- [ ] **Step 8: Commit**

```bash
git add web/wp-content/themes/skinura/page-about.php web/wp-content/themes/skinura/page-contact.php web/wp-content/themes/skinura/404.php web/wp-content/themes/skinura/page.php
git commit -m "feat: about, contact, 404, and generic page templates"
```

---

## Task 6: Services Templates

**Files:**
- Create: `web/wp-content/themes/skinura/page-services.php`
- Create: `web/wp-content/themes/skinura/single-service.php`

- [ ] **Step 1: Create page-services.php**

```php
<?php /* Template Name: Services */ get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd">Our Services</h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> / <span>Services</span>
        </div>
    </div>
</section>

<section class="pf-service-section pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-y-30 pf-services-list-wrapper">
            <?php $services = new WP_Query(['post_type'=>'service','posts_per_page'=>-1,'post_status'=>'publish']);
            $imgs = ['services-bg-01.png','services-bg-02.png','services-bg-03.png','services-bg-04.png','services-bg-05.png','services-bg-06.png'];
            $si = 0;
            while ($services->have_posts()) : $services->the_post(); ?>
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="pf-services-tab-box d-flex wow pfFadeInUp">
                    <div class="pf-services-tab-content">
                        <div class="pf-services-tab-heading">
                            <div class="pf-services-tab-cat mb-20">
                                <span><?php echo esc_html(get_post_meta(get_the_ID(),'_service_category',true) ?: 'Facial Treatment'); ?></span>
                            </div>
                            <h3 class="pf-services-tab-title mb-10"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo wp_trim_words(get_the_excerpt(),15); ?></p>
                        </div>
                        <div class="pf-services-tab-btn">
                            <a class="theme-btn style-two" href="<?php the_permalink(); ?>">Read More</a>
                        </div>
                    </div>
                    <div class="pf-services-tab-thumb">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('medium');
                        else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/services/<?php echo $imgs[$si%6]; ?>" alt=""><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php $si++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 2: Create single-service.php**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> /
            <a href="<?php echo home_url('/services'); ?>">Services</a> /
            <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<?php while (have_posts()) : the_post();
    $price    = get_post_meta(get_the_ID(),'_service_price',true);
    $duration = get_post_meta(get_the_ID(),'_service_duration',true);
    $category = get_post_meta(get_the_ID(),'_service_category',true);
?>
<section class="pf-services-details pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-y-50">
            <div class="col-xl-8">
                <div class="pf-services-details-content">
                    <?php if (has_post_thumbnail()) : the_post_thumbnail('large', ['class' => 'br-10 w-100 mb-40']); endif; ?>
                    <h2 class="mb-20 color-2nd"><?php the_title(); ?></h2>
                    <div class="pf-services-content"><?php the_content(); ?></div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="pf-services-sidebar">
                    <div class="pf-service-meta-box bg-2nd p-40 br-10 mb-30">
                        <h4 class="mb-20 color-2nd">Service Details</h4>
                        <?php if ($price) : ?><p><strong>Price:</strong> <?php echo esc_html($price); ?></p><?php endif; ?>
                        <?php if ($duration) : ?><p><strong>Duration:</strong> <?php echo esc_html($duration); ?></p><?php endif; ?>
                        <?php if ($category) : ?><p><strong>Category:</strong> <?php echo esc_html($category); ?></p><?php endif; ?>
                        <a class="theme-btn style-one bg-2nd mt-20 w-100" href="<?php echo home_url('/contact'); ?>">Book Now</a>
                    </div>
                    <div class="pf-services-list-box bg-2nd p-40 br-10">
                        <h4 class="mb-20 color-2nd">All Services</h4>
                        <ul>
                        <?php $all = new WP_Query(['post_type'=>'service','posts_per_page'=>-1]);
                        while ($all->have_posts()) : $all->the_post(); ?>
                            <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                        <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endwhile; get_footer(); ?>
```

- [ ] **Step 3: Create Services page in WordPress**

```bash
SVC_PAGE_ID=$(ddev wp post create --post_type=page --post_title="Services" --post_status=publish --post_content="" --porcelain)
ddev wp post meta add $SVC_PAGE_ID _wp_page_template page-services.php
```

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/page-services.php web/wp-content/themes/skinura/single-service.php
git commit -m "feat: services archive and detail templates"
```

---

## Task 7: Team Templates

**Files:**
- Create: `web/wp-content/themes/skinura/page-team.php`
- Create: `web/wp-content/themes/skinura/single-team.php`

- [ ] **Step 1: Create page-team.php**

```php
<?php /* Template Name: Team */ get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd">Our Team</h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> / <span>Team</span>
        </div>
    </div>
</section>

<section class="pf-team-page-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-x-30 gap-y-30">
            <?php $team = new WP_Query(['post_type'=>'team_member','posts_per_page'=>-1,'post_status'=>'publish']);
            $timg = ['team-01.png','team-02.png','team-03.png','team-04.png','team-05.png','team-06.png'];
            $ti = 0;
            while ($team->have_posts()) : $team->the_post();
                $role    = get_post_meta(get_the_ID(),'_team_role',true);
                $twitter = get_post_meta(get_the_ID(),'_team_twitter',true);
                $insta   = get_post_meta(get_the_ID(),'_team_instagram',true);
            ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="pf-team-member wow pfFadeInUp">
                    <div class="pf-team-thumb p-relative">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('medium','["class"=>"w-100"]');
                        else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/team/<?php echo $timg[$ti%6]; ?>" alt=""><?php endif; ?>
                        <div class="pf-team-social">
                            <?php if ($twitter) : ?><a href="<?php echo esc_url($twitter); ?>"><i class="fab fa-twitter"></i></a><?php endif; ?>
                            <?php if ($insta) : ?><a href="<?php echo esc_url($insta); ?>"><i class="fab fa-instagram"></i></a><?php endif; ?>
                        </div>
                    </div>
                    <div class="pf-team-content text-center pt-20">
                        <h3 class="pf-team-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <?php if ($role) : ?><p><?php echo esc_html($role); ?></p><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php $ti++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 2: Create single-team.php**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
    </div>
</section>

<?php while (have_posts()) : the_post();
    $role    = get_post_meta(get_the_ID(),'_team_role',true);
    $twitter = get_post_meta(get_the_ID(),'_team_twitter',true);
    $insta   = get_post_meta(get_the_ID(),'_team_instagram',true);
?>
<section class="pf-team-details pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-y-50 align-items-center">
            <div class="col-xl-5">
                <?php if (has_post_thumbnail()) : the_post_thumbnail('large',['class'=>'br-10 w-100']);
                else : ?><img class="br-10 w-100" src="<?php echo get_template_directory_uri(); ?>/assets/img/team/team-01.png" alt=""><?php endif; ?>
            </div>
            <div class="col-xl-7">
                <span class="section-subtitle mb-20 color-2nd border-2nd-color d-block"><?php echo esc_html($role); ?></span>
                <h2 class="mb-20 color-2nd"><?php the_title(); ?></h2>
                <?php the_content(); ?>
                <div class="pf-team-social mt-30">
                    <?php if ($twitter) : ?><a href="<?php echo esc_url($twitter); ?>" class="me-10"><i class="fab fa-twitter"></i></a><?php endif; ?>
                    <?php if ($insta) : ?><a href="<?php echo esc_url($insta); ?>"><i class="fab fa-instagram"></i></a><?php endif; ?>
                </div>
                <a class="theme-btn style-one bg-2nd mt-30" href="<?php echo home_url('/contact'); ?>">Book Appointment</a>
            </div>
        </div>
    </div>
</section>
<?php endwhile; get_footer(); ?>
```

- [ ] **Step 3: Create Team page**

```bash
TEAM_ID=$(ddev wp post create --post_type=page --post_title="Team" --post_status=publish --post_content="" --porcelain)
ddev wp post meta add $TEAM_ID _wp_page_template page-team.php
```

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/page-team.php web/wp-content/themes/skinura/single-team.php
git commit -m "feat: team archive and member detail templates"
```

---

## Task 8: Blog Templates

**Files:**
- Create: `web/wp-content/themes/skinura/archive.php`
- Create: `web/wp-content/themes/skinura/single.php`

- [ ] **Step 1: Create archive.php (blog grid)**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd">Blog</h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> / <span>Blog</span>
        </div>
    </div>
</section>

<section class="pf-blog-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-x-30 gap-y-30">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="pf-news wow pfFadeInUp">
                    <div class="pf-news-thumb">
                        <?php if (has_post_thumbnail()) : the_post_thumbnail('large');
                        else : ?><img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/news-thumb-01.png" alt=""><?php endif; ?>
                    </div>
                    <div class="pf-news-content">
                        <div class="pf-news-meta mb-15">
                            <div class="pf-news-cat"><span>[ <?php the_category(', '); ?> ]</span></div>
                            <div class="pf-news-date"><span>[ <?php echo get_the_date('F d, Y'); ?> ]</span></div>
                        </div>
                        <h3 class="pf-news-title mb-20"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="pf-news-footer pt-20 align-items-center">
                            <div class="pf-news-btn"><a class="theme-btn style-two" href="<?php the_permalink(); ?>">Read More</a></div>
                            <div class="pf-news-author">
                                <img src="<?php echo get_avatar_url(get_the_author_meta('ID'),['size'=>40]); ?>" alt="">
                                <a href="#">By <?php the_author(); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>

        <div class="pf-pagination mt-60 text-center">
            <?php echo paginate_links(['prev_text'=>'&laquo;','next_text'=>'&raquo;']); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 2: Create single.php (blog post)**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> /
            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>">Blog</a> /
            <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<section class="pf-blog-details pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-8">
                <?php while (have_posts()) : the_post(); ?>
                <div class="postbox-wrapper">
                    <div class="postbox-details-content">
                        <div class="postbox-thumb mb-40">
                            <?php if (has_post_thumbnail()) : the_post_thumbnail('large',['class'=>'br-10 w-100']); endif; ?>
                        </div>
                        <div class="postbox-content">
                            <div class="postbox-meta mb-20">
                                <span><img src="<?php echo get_avatar_url(get_the_author_meta('ID'),['size'=>30]); ?>" alt=""> <a href="#"><?php the_author(); ?></a></span>
                                <span><i class="far fa-calendar"></i> <?php echo get_the_date('F d, Y'); ?></span>
                                <span><i class="far fa-comment"></i> <?php comments_number('0 Comments','1 Comment','% Comments'); ?></span>
                            </div>
                            <h2 class="postbox-title mb-30 color-2nd"><?php the_title(); ?></h2>
                            <div class="postbox-entry"><?php the_content(); ?></div>
                            <?php
                            $tags = get_the_tags();
                            if ($tags) : ?>
                            <div class="postbox-tags mt-30">
                                <strong>Tags: </strong>
                                <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo get_tag_link($tag->term_id); ?>"><?php echo esc_html($tag->name); ?></a>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php comments_template(); ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="col-xl-4">
                <div class="pf-blog-sidebar">
                    <div class="pf-sidebar-widget mb-40">
                        <h3 class="pf-sidebar-title mb-20">Recent Posts</h3>
                        <ul>
                        <?php $recent = new WP_Query(['posts_per_page'=>5,'post_status'=>'publish']);
                        while ($recent->have_posts()) : $recent->the_post(); ?>
                            <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                        <?php endwhile; wp_reset_postdata(); ?>
                        </ul>
                    </div>
                    <div class="pf-sidebar-widget mb-40">
                        <h3 class="pf-sidebar-title mb-20">Categories</h3>
                        <ul><?php wp_list_categories(['show_count'=>true,'title_li'=>'']); ?></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 3: Create Blog page in WordPress**

```bash
BLOG_ID=$(ddev wp post create --post_type=page --post_title="Blog" --post_status=publish --post_content="" --porcelain)
ddev wp option update page_for_posts $BLOG_ID
ddev wp rewrite flush
```

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/archive.php web/wp-content/themes/skinura/single.php
git commit -m "feat: blog archive and single post templates"
```

---

## Task 9: Install WooCommerce & Shop Templates

**Files:**
- Create: `web/wp-content/themes/skinura/woocommerce/archive-product.php`
- Create: `web/wp-content/themes/skinura/woocommerce/single-product.php`
- Create: `web/wp-content/themes/skinura/woocommerce/cart/cart.php`
- Create: `web/wp-content/themes/skinura/woocommerce/checkout/form-checkout.php`

- [ ] **Step 1: Install WooCommerce**

```bash
ddev wp plugin install woocommerce --activate
```
Expected: `Plugin installed successfully. Activated plugin 'WooCommerce'.`

- [ ] **Step 2: Run WooCommerce setup**

```bash
ddev wp wc tool run install_pages --user=admin
ddev wp rewrite flush
```

- [ ] **Step 3: Create WooCommerce template directory**

```bash
mkdir -p /home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura/woocommerce/cart
mkdir -p /home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura/woocommerce/checkout
```

- [ ] **Step 4: Create woocommerce/archive-product.php (shop)**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php woocommerce_page_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> / <span>Shop</span>
        </div>
    </div>
</section>

<section class="pf-products-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row mb-30 align-items-center">
            <div class="col-xl-6"><?php woocommerce_result_count(); ?></div>
            <div class="col-xl-6 text-xl-end"><?php woocommerce_catalog_ordering(); ?></div>
        </div>
        <div class="row gap-x-30 gap-y-30">
            <?php if (woocommerce_product_loop()) :
                while (have_posts()) : the_post(); global $product; ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="pf-product wow pfFadeInUp">
                        <div class="pf-product__img">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('woocommerce_thumbnail'); ?></a>
                            <?php woocommerce_show_product_sale_flash(); ?>
                        </div>
                        <div class="pf-product__box">
                            <div class="pf-product-content">
                                <div class="pf-product__title"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
                                <div class="pf-product__rating"><?php woocommerce_template_loop_rating(); ?></div>
                                <div class="pf-product__price"><?php echo $product->get_price_html(); ?></div>
                            </div>
                            <div class="pf-product__btn text-center">
                                <?php woocommerce_template_loop_add_to_cart(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile;
            else : wc_get_template('loop/no-products-found.php'); endif; ?>
        </div>
        <div class="mt-60"><?php woocommerce_pagination(); ?></div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 5: Create woocommerce/single-product.php**

```php
<?php get_header(); the_post(); global $product; ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo home_url('/'); ?>">Home</a> /
            <a href="<?php echo wc_get_page_permalink('shop'); ?>">Shop</a> /
            <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<section class="pf-shop-details pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-y-50">
            <div class="col-xl-5">
                <?php woocommerce_show_product_images(); ?>
            </div>
            <div class="col-xl-7">
                <div class="pf-shop-details-content">
                    <h2 class="product-title mb-20 color-2nd"><?php the_title(); ?></h2>
                    <div class="product-rating mb-20"><?php woocommerce_template_single_rating(); ?></div>
                    <div class="product-price mb-20"><?php woocommerce_template_single_price(); ?></div>
                    <div class="product-description mb-30"><?php woocommerce_template_single_excerpt(); ?></div>
                    <div class="pf-shop-details-cart-variation">
                        <?php woocommerce_template_single_add_to_cart(); ?>
                    </div>
                    <div class="product-meta mt-30">
                        <?php woocommerce_template_single_meta(); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-80">
            <div class="col-xl-12">
                <?php woocommerce_output_product_data_tabs(); ?>
            </div>
        </div>
        <div class="row mt-80">
            <div class="col-xl-12">
                <?php woocommerce_upsell_display(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 6: Create woocommerce/cart/cart.php**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd">Cart</h2>
    </div>
</section>

<section class="pf-cart-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <?php woocommerce_output_all_notices(); ?>
        <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
            <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents">
                <thead>
                    <tr>
                        <th class="product-remove"></th>
                        <th class="product-thumbnail"></th>
                        <th class="product-name">Product</th>
                        <th class="product-price">Price</th>
                        <th class="product-quantity">Quantity</th>
                        <th class="product-subtotal">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                        $_product = $cart_item['data'];
                        $product_permalink = $_product->is_visible() ? $_product->get_permalink($cart_item) : ''; ?>
                    <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
                        <td class="product-remove">
                            <?php echo apply_filters('woocommerce_cart_item_remove_link', sprintf('<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>', esc_url(wc_get_cart_remove_url($cart_item_key)), esc_html__('Remove this item', 'woocommerce'), esc_attr($_product->get_id()), esc_attr($_product->get_sku())), $cart_item_key); ?>
                        </td>
                        <td class="product-thumbnail">
                            <?php $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                            if ($product_permalink) echo '<a href="' . esc_url($product_permalink) . '">' . $thumbnail . '</a>';
                            else echo $thumbnail; ?>
                        </td>
                        <td class="product-name">
                            <?php if ($product_permalink) echo '<a href="' . esc_url($product_permalink) . '">' . apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key) . '</a>';
                            else echo apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key); ?>
                        </td>
                        <td class="product-price"><?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?></td>
                        <td class="product-quantity">
                            <div class="quantity">
                                <input type="number" class="input-text qty text" name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]" value="<?php echo esc_attr($cart_item['quantity']); ?>" min="0" step="1">
                            </div>
                        </td>
                        <td class="product-subtotal"><?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="6" class="actions">
                            <button type="submit" class="theme-btn style-two" name="update_cart" value="Update cart">Update Cart</button>
                            <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
        <div class="row mt-60 justify-content-end">
            <div class="col-xl-4">
                <div class="cart_totals">
                    <h3 class="mb-20 color-2nd">Cart Totals</h3>
                    <table class="shop_table">
                        <tr><th>Subtotal</th><td><?php wc_cart_totals_subtotal_html(); ?></td></tr>
                        <?php foreach (WC()->cart->get_fees() as $fee) : ?>
                        <tr><th><?php echo esc_html($fee->name); ?></th><td><?php wc_cart_totals_fee_html($fee); ?></td></tr>
                        <?php endforeach; ?>
                        <tr class="order-total"><th>Total</th><td><?php wc_cart_totals_order_total_html(); ?></td></tr>
                    </table>
                    <a href="<?php echo wc_get_checkout_url(); ?>" class="theme-btn style-one bg-2nd w-100 mt-20">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 7: Create woocommerce/checkout/form-checkout.php**

```php
<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-130">
    <div class="container">
        <h2 class="page-title text-center color-2nd">Checkout</h2>
    </div>
</section>

<section class="pf-checkout-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <?php woocommerce_output_all_notices(); ?>
        <?php do_action('woocommerce_before_checkout_form', WC()->checkout()); ?>
        <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">
            <div class="row gap-y-50">
                <div class="col-xl-7">
                    <?php do_action('woocommerce_checkout_billing'); ?>
                    <?php do_action('woocommerce_checkout_shipping'); ?>
                    <?php do_action('woocommerce_checkout_order_review'); ?>
                </div>
                <div class="col-xl-5">
                    <div class="pf-checkout-order-summary bg-2nd p-40 br-10">
                        <h3 class="mb-30 color-2nd">Order Summary</h3>
                        <?php do_action('woocommerce_checkout_order_review'); ?>
                    </div>
                </div>
            </div>
        </form>
        <?php do_action('woocommerce_after_checkout_form', WC()->checkout()); ?>
    </div>
</section>

<?php get_footer(); ?>
```

- [ ] **Step 8: Verify shop page loads**

```bash
curl -s -o /dev/null -w "%{http_code}" https://skinura.ddev.site/shop/
```
Expected: `200`

- [ ] **Step 9: Commit**

```bash
git add web/wp-content/themes/skinura/woocommerce/
git commit -m "feat: WooCommerce shop, product, cart, checkout templates"
```

---

## Task 10: Import Content via WP-CLI

- [ ] **Step 1: Import Services**

```bash
ddev wp post create --post_type=service --post_status=publish \
  --post_title="Hydrating Facial Treatment" \
  --post_content="Replenishes deep hydration, soothes irritation, relieves dryness, and helps restore the skin's natural glow. This treatment deeply cleanses pores, removes dead cells, and revitalizes tired skin." \
  --post_excerpt="Replenishes deep hydration and restores the skin's natural glow."

ddev wp post meta add $(ddev wp post list --post_type=service --fields=ID --format=ids | head -1) _service_price "$85"
ddev wp post meta add $(ddev wp post list --post_type=service --fields=ID --format=ids | head -1) _service_duration "60 min"
ddev wp post meta add $(ddev wp post list --post_type=service --fields=ID --format=ids | head -1) _service_category "Facial Treatment"

ddev wp post create --post_type=service --post_status=publish \
  --post_title="Brightening Enzyme Facial" \
  --post_content="A powerful exfoliating treatment using natural fruit enzymes to brighten dull, uneven skin. Reduces hyperpigmentation and leaves skin luminous and refreshed." \
  --post_excerpt="Brightens dull skin with natural fruit enzymes."

ddev wp post create --post_type=service --post_status=publish \
  --post_title="Acne Treatment Facial" \
  --post_content="Targeted deep-pore cleansing treatment designed to combat active breakouts and prevent future blemishes. Suitable for oily and combination skin types." \
  --post_excerpt="Deep-pore cleansing to combat breakouts."

ddev wp post create --post_type=service --post_status=publish \
  --post_title="Anti-Aging Collagen Boost" \
  --post_content="Stimulates collagen production with advanced peptide technology. Visibly reduces fine lines, firms skin, and restores youthful elasticity." \
  --post_excerpt="Firms and restores youthful elasticity with collagen-boosting technology."
```

- [ ] **Step 2: Import Team Members**

```bash
ddev wp post create --post_type=team_member --post_status=publish \
  --post_title="Charlotte Harris" \
  --post_content="Charlotte is a certified esthetician with over 8 years of experience specializing in anti-aging treatments and sensitive skin care."

CHAR_ID=$(ddev wp post list --post_type=team_member --posts_per_page=1 --fields=ID --format=ids)
ddev wp post meta add $CHAR_ID _team_role "Senior Esthetician"
ddev wp post meta add $CHAR_ID _team_instagram "https://instagram.com"

ddev wp post create --post_type=team_member --post_status=publish \
  --post_title="James Walker" \
  --post_content="James is our lead dermal therapist, specializing in acne treatments and skin rejuvenation techniques."

JAM_ID=$(ddev wp post list --post_type=team_member --posts_per_page=1 --fields=ID --format=ids)
ddev wp post meta add $JAM_ID _team_role "Dermal Therapist"

ddev wp post create --post_type=team_member --post_status=publish \
  --post_title="Sofia Martinez" \
  --post_content="Sofia brings 6 years of expertise in brightening treatments and holistic skincare approaches."

SOF_ID=$(ddev wp post list --post_type=team_member --posts_per_page=1 --fields=ID --format=ids)
ddev wp post meta add $SOF_ID _team_role "Skin Specialist"

ddev wp post create --post_type=team_member --post_status=publish \
  --post_title="Emily Chen" \
  --post_content="Emily is our hydration expert, focusing on moisture repair and barrier restoration treatments."

EM_ID=$(ddev wp post list --post_type=team_member --posts_per_page=1 --fields=ID --format=ids)
ddev wp post meta add $EM_ID _team_role "Hydration Specialist"
```

- [ ] **Step 3: Import Blog Posts**

```bash
ddev wp post create --post_type=post --post_status=publish \
  --post_title="Everything You Should Know About Choosing the Right Moisturizer for Skin" \
  --post_content="Choosing the right moisturizer can feel overwhelming given the sheer number of products available. However, understanding your skin type is the first and most important step. Dry skin benefits from rich, cream-based moisturizers containing hyaluronic acid and ceramides. Oily skin does best with lightweight, oil-free gel formulas. Combination skin requires balancing products that hydrate dry areas without clogging pores." \
  --post_excerpt="A complete guide to finding the perfect moisturizer for your specific skin type and concerns." \
  --post_category="Skin Renewal"

ddev wp post create --post_type=post --post_status=publish \
  --post_title="Skincare Mistakes That Damage Your Skin Over Time" \
  --post_content="Many common skincare habits that seem harmless can actually be causing long-term damage to your skin. Over-exfoliating strips the skin's natural barrier, leaving it vulnerable to irritation and infection. Skipping sunscreen, even on cloudy days, accelerates premature aging. Using products with harsh fragrances can trigger inflammation in sensitive skin types." \
  --post_excerpt="Discover the most common skincare mistakes and how to avoid them for healthier skin." \
  --post_category="Skin Care Tips"

ddev wp post create --post_type=post --post_status=publish \
  --post_title="The Benefits of a Professional Facial vs. At-Home Skincare Routine" \
  --post_content="While a consistent at-home routine forms the foundation of healthy skin, professional facials offer targeted treatments that go deeper than daily products can achieve. A professional esthetician can analyze your skin, extract clogged pores safely, and apply medical-grade serums tailored to your specific concerns." \
  --post_excerpt="Explore the key differences and benefits of professional treatments versus at-home routines."
```

- [ ] **Step 4: Import WooCommerce Products**

```bash
ddev wp wc product create \
  --name="Fresh Fuse Eye Cream" \
  --regular_price="78.00" \
  --sale_price="65.00" \
  --description="A revitalizing eye cream that reduces dark circles, puffiness, and fine lines. Formulated with peptides and caffeine for visible results in 2 weeks." \
  --short_description="Reduces dark circles and fine lines around the eyes." \
  --status=publish \
  --user=admin

ddev wp wc product create \
  --name="Glow Serum Vitamin C" \
  --regular_price="95.00" \
  --description="Brightening serum with 20% stabilized Vitamin C, niacinamide, and ferulic acid. Visibly fades dark spots and evens skin tone." \
  --short_description="Brightening Vitamin C serum for even, radiant skin." \
  --status=publish \
  --user=admin

ddev wp wc product create \
  --name="Deep Hydration Moisturizer" \
  --regular_price="65.00" \
  --description="24-hour hydration moisturizer with hyaluronic acid, ceramides, and aloe vera. Suitable for all skin types including sensitive." \
  --short_description="All-day hydration for all skin types." \
  --status=publish \
  --user=admin

ddev wp wc product create \
  --name="Purifying Clay Mask" \
  --regular_price="45.00" \
  --description="Weekly detox mask with kaolin clay, activated charcoal, and tea tree oil. Deep cleanses pores and controls excess oil production." \
  --short_description="Deep-cleansing mask for congested and oily skin." \
  --status=publish \
  --user=admin
```

- [ ] **Step 5: Verify all content exists**

```bash
echo "Services:"; ddev wp post list --post_type=service --fields=ID,post_title
echo "Team:";     ddev wp post list --post_type=team_member --fields=ID,post_title
echo "Posts:";    ddev wp post list --post_type=post --fields=ID,post_title
echo "Products:"; ddev wp post list --post_type=product --fields=ID,post_title
```

- [ ] **Step 6: Commit**

```bash
git add -A
git commit -m "feat: full content import — services, team, blog, products"
```

---

## Task 11: Navigation Menu Setup

- [ ] **Step 1: Create primary nav menu**

```bash
MENU_ID=$(ddev wp menu create "Primary Menu" --porcelain)
ddev wp menu location assign $MENU_ID primary

HOME_ID=$(ddev wp post list --post_type=page --post_status=publish --name=home --fields=ID --format=ids)
ABOUT_ID=$(ddev wp post list --post_type=page --post_status=publish --name=about-us --fields=ID --format=ids)
SVC_ID=$(ddev wp post list --post_type=page --post_status=publish --name=services --fields=ID --format=ids)
SHOP_ID=$(ddev wp option get woocommerce_shop_page_id)
BLOG_ID=$(ddev wp option get page_for_posts)
TEAM_ID=$(ddev wp post list --post_type=page --post_status=publish --name=team --fields=ID --format=ids)
CONTACT_ID=$(ddev wp post list --post_type=page --post_status=publish --name=contact --fields=ID --format=ids)

ddev wp menu item add-post $MENU_ID $HOME_ID
ddev wp menu item add-post $MENU_ID $ABOUT_ID
ddev wp menu item add-post $MENU_ID $SVC_ID
ddev wp menu item add-post $MENU_ID $SHOP_ID
ddev wp menu item add-post $MENU_ID $BLOG_ID
ddev wp menu item add-post $MENU_ID $TEAM_ID
ddev wp menu item add-post $MENU_ID $CONTACT_ID
```

- [ ] **Step 2: Flush permalinks**

```bash
ddev wp rewrite flush --hard
```

- [ ] **Step 3: Final verification — check all key URLs return 200**

```bash
for url in "/" "/about-us/" "/services/" "/shop/" "/blog/" "/team/" "/contact/"; do
  code=$(curl -sk -o /dev/null -w "%{http_code}" "https://skinura.ddev.site${url}")
  echo "$url → $code"
done
```
Expected: all `200`

- [ ] **Step 4: Final commit**

```bash
git add -A
git commit -m "feat: nav menu setup — skinura theme complete"
```

---

## Summary

After all tasks complete, the site at **https://skinura.ddev.site** will have:

| URL | Template | Content |
|-----|----------|---------|
| `/` | front-page.php | All homepage sections |
| `/about-us/` | page-about.php | About content + team preview |
| `/services/` | page-services.php | 4 services |
| `/services/<slug>/` | single-service.php | Service detail + sidebar |
| `/shop/` | woocommerce/archive-product.php | 4 products |
| `/shop/<slug>/` | woocommerce/single-product.php | Product detail |
| `/cart/` | woocommerce/cart/cart.php | Cart |
| `/checkout/` | woocommerce/checkout/form-checkout.php | Checkout |
| `/blog/` | archive.php | 3 blog posts (grid) |
| `/<post-slug>/` | single.php | Blog detail + sidebar |
| `/team/` | page-team.php | 4 team members |
| `/team/<slug>/` | single-team.php | Member detail |
| `/contact/` | page-contact.php | Contact + booking form |
