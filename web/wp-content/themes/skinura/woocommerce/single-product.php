<?php get_header(); the_post(); global $product; ?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php the_title(); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li><a href="<?php echo esc_url( wc_get_page_permalink('shop') ); ?>"><?php esc_html_e('Shop', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php the_title(); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pf-shop-details-area">
    <div class="container">
        <div class="pf-shop-details-wrapper pt-130 pb-130 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
            <div class="row gap-x-110 align-items-center">
                <div class="col-xl-6">
                    <?php
                    $main_image_id  = $product->get_image_id();
                    $gallery_ids    = $product->get_gallery_image_ids();
                    $all_image_ids  = array_filter( array_merge( [$main_image_id], $gallery_ids ) );
                    if ( empty($all_image_ids) ) $all_image_ids = [$main_image_id];
                    ?>
                    <div class="pf-shop-details-gallery">
                        <div class="pf-shop-details-gallery-thumb">
                            <div class="product-big-slider">
                                <?php foreach ( $all_image_ids as $img_id ) :
                                    $full_url  = wp_get_attachment_url( $img_id );
                                    $large_src = wp_get_attachment_image_src( $img_id, 'woocommerce_single' );
                                    $src       = $large_src ? $large_src[0] : $full_url;
                                ?>
                                <a href="<?php echo esc_url( $full_url ); ?>" class="popup-img">
                                    <img src="<?php echo esc_url( $src ); ?>" alt="<?php the_title_attribute(); ?>">
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="pf-shop-details-gallery-img">
                            <div class="product-thumb-slider">
                                <?php foreach ( $all_image_ids as $img_id ) :
                                    $thumb_src = wp_get_attachment_image_src( $img_id, 'thumbnail' );
                                    $src       = $thumb_src ? $thumb_src[0] : '';
                                ?>
                                <div class="product-img">
                                    <img src="<?php echo esc_url( $src ); ?>" alt="<?php the_title_attribute(); ?>">
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="pf-shop-details-info">
                        <h2 class="product-title"><?php the_title(); ?></h2>
                        <div class="product-rating">
                            <?php
                            $rating = (float) $product->get_average_rating();
                            $count  = $product->get_review_count();
                            for ( $i = 1; $i <= 5; $i++ ) :
                            ?>
                            <i class="fas fa-star<?php echo $i <= $rating ? '' : '-o'; ?>"></i>
                            <?php endfor; ?>
                            <span>(<?php echo esc_html( $rating ?: '4.9' ); ?> <?php esc_html_e('from Reviews', 'skinura'); ?>)</span>
                        </div>
                        <p class="product-description"><?php echo wp_kses_post( $product->get_short_description() ); ?></p>
                        <div class="product-price">
                            <?php echo wp_kses_post( $product->get_price_html() ); ?>
                        </div>

                        <form class="cart" action="<?php echo esc_url( apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink()) ); ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>">
                            <div class="pf-shop-details-cart-variation">
                                <div class="quantity-input">
                                    <span class="quantity-title"><?php esc_html_e('Quantity', 'skinura'); ?></span>
                                    <div class="input-quantity">
                                        <button type="button" class="quantity-down"><i class="fal fa-plus"></i></button>
                                        <input class="quantity" type="number" value="1" name="quantity" min="1" step="1">
                                        <button type="button" class="quantity-up"><i class="fal fa-minus"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="product-add-to-cart">
                                <a class="theme-btn style-one" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e('Buy Now', 'skinura'); ?></a>
                                <button type="submit" class="theme-btn style-two"><?php esc_html_e('Add To Cart', 'skinura'); ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="pf-shop-additional-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="pf-shop-additional wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <div class="pf-shop-additional-tab-head">
                        <div class="nav justify-content-center gap-2 gap-md-0" id="nav-tab" role="tablist">
                            <button class="tab-btn active" id="nav-desc-tab" data-bs-toggle="tab" data-bs-target="#tab-desc" type="button" role="tab" aria-selected="true"><?php esc_html_e('Description', 'skinura'); ?></button>
                            <button class="tab-btn" id="nav-info-tab" data-bs-toggle="tab" data-bs-target="#tab-info" type="button" role="tab" aria-selected="false"><?php esc_html_e('Additional Information', 'skinura'); ?></button>
                            <button class="tab-btn" id="nav-review-tab" data-bs-toggle="tab" data-bs-target="#tab-review" type="button" role="tab" aria-selected="false"><?php esc_html_e('Product Review', 'skinura'); ?></button>
                        </div>
                    </div>
                    <div class="pf-shop-additional-tab-body">
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="tab-desc" role="tabpanel" tabindex="0">
                                <?php the_content(); ?>
                            </div>
                            <div class="tab-pane fade" id="tab-info" role="tabpanel" tabindex="0">
                                <?php wc_display_product_attributes( $product ); ?>
                            </div>
                            <div class="tab-pane fade" id="tab-review" role="tabpanel" tabindex="0">
                                <?php comments_template(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="pf-product-area pt-130 pb-130">
    <div class="container">
        <div class="pf-product-related mb-30 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
            <h2><?php esc_html_e('Related Product', 'skinura'); ?></h2>
        </div>
        <div class="row row-x-10 gap-y-30 mb-60">
            <?php
            $related = wc_get_related_products( get_the_ID(), 3 );
            foreach ( $related as $related_id ) :
                $related_product = wc_get_product( $related_id );
                if ( ! $related_product ) continue;
            ?>
            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="pf-product wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <div class="pf-product__img">
                        <a href="<?php echo esc_url( get_permalink($related_id) ); ?>">
                            <?php echo wp_kses_post( $related_product->get_image('woocommerce_thumbnail') ); ?>
                        </a>
                    </div>
                    <div class="pf-product__box">
                        <div class="pf-product-content">
                            <div class="pf-product__title">
                                <h3><a href="<?php echo esc_url( get_permalink($related_id) ); ?>"><?php echo esc_html( $related_product->get_name() ); ?></a></h3>
                            </div>
                            <div class="pf-product__rating">
                                <i class="fas fa-star"></i>
                                <span><?php echo esc_html( $related_product->get_average_rating() ?: '4.9' ); ?></span>
                            </div>
                        </div>
                        <div class="pf-product__price"><?php echo wp_kses_post( $related_product->get_price_html() ); ?></div>
                        <div class="pf-product__btn text-center">
                            <a href="<?php echo esc_url( get_permalink($related_id) ); ?>">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.16634 6.45703C4.05128 6.45703 3.95801 6.55031 3.95801 6.66536V17.4987C3.95801 17.6138 4.05128 17.707 4.16634 17.707H15.833C15.9481 17.707 16.0413 17.6138 16.0413 17.4987V6.66536C16.0413 6.55031 15.9481 6.45703 15.833 6.45703H4.16634ZM2.70801 6.66536C2.70801 5.85995 3.36092 5.20703 4.16634 5.20703H15.833C16.6384 5.20703 17.2913 5.85995 17.2913 6.66536V17.4987C17.2913 18.3041 16.6384 18.957 15.833 18.957H4.16634C3.36092 18.957 2.70801 18.3041 2.70801 17.4987V6.66536Z" fill="currentColor" />
                                <path d="M9.99967 2.29102C8.73401 2.29102 7.70801 3.31703 7.70801 4.58268V7.49935C7.70801 7.84452 7.42818 8.12435 7.08301 8.12435C6.73783 8.12435 6.45801 7.84452 6.45801 7.49935V4.58268C6.45801 2.62667 8.04367 1.04102 9.99967 1.04102C11.9557 1.04102 13.5413 2.62667 13.5413 4.58268V7.49935C13.5413 7.84452 13.2615 8.12435 12.9163 8.12435C12.5712 8.12435 12.2913 7.84452 12.2913 7.49935V4.58268C12.2913 3.31703 11.2653 2.29102 9.99967 2.29102Z" fill="currentColor" />
                                </svg><?php esc_html_e('Add to Cart', 'skinura'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
