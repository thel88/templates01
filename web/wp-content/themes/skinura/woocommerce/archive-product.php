<?php get_header(); ?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php esc_html_e('Shop', 'skinura'); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php esc_html_e('Shop', 'skinura'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pf-products-area pt-130 pb-130">
    <div class="container">
        <div class="row justify-content-center mb-20">
            <div class="col-xl-7">
                <div class="section-title-area text-center wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <span class="section-subtitle mb-20"><?php esc_html_e('Our Product', 'skinura'); ?></span>
                    <h2 class="section-title mb-40"><span><?php esc_html_e('Glow', 'skinura'); ?></span> <?php esc_html_e('Starts with the Right', 'skinura'); ?> <span><?php esc_html_e('Products', 'skinura'); ?></span></h2>
                </div>
            </div>
        </div>
        <div class="row mb-20 align-items-center">
            <div class="col-xl-6"><?php woocommerce_result_count(); ?></div>
            <div class="col-xl-6 text-xl-end"><?php woocommerce_catalog_ordering(); ?></div>
        </div>
        <div class="row row-x-10 gap-y-30 justify-content-center">
            <?php if (woocommerce_product_loop()) :
                while (have_posts()) : the_post();
                    global $product; ?>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="pf-product wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                        <div class="pf-product__img">
                            <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('woocommerce_thumbnail'); ?></a>
                            <?php woocommerce_show_product_sale_flash(); ?>
                        </div>
                        <div class="pf-product__box">
                            <div class="pf-product-content">
                                <div class="pf-product__title"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3></div>
                                <div class="pf-product__rating"><?php woocommerce_template_loop_rating(); ?></div>
                            </div>
                            <div class="pf-product__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
                            <div class="pf-product__attributes">
                                <a href="#">100ml</a>
                                <a href="#">200ml</a>
                                <a href="#">300ml</a>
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
