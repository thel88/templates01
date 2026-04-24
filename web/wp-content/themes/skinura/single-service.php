<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-80">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> /
            <a href="<?php echo esc_url( home_url('/services') ); ?>"><?php esc_html_e('Services', 'skinura'); ?></a> /
            <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<?php while (have_posts()) : the_post();
    $price    = get_post_meta(get_the_ID(), '_service_price', true);
    $duration = get_post_meta(get_the_ID(), '_service_duration', true);
    $category = get_post_meta(get_the_ID(), '_service_category', true);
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
                        <h4 class="mb-20 color-2nd"><?php esc_html_e('Service Details', 'skinura'); ?></h4>
                        <?php if ($price) : ?>
                        <p><strong><?php esc_html_e('Price:', 'skinura'); ?></strong> <?php echo esc_html($price); ?></p>
                        <?php endif; ?>
                        <?php if ($duration) : ?>
                        <p><strong><?php esc_html_e('Duration:', 'skinura'); ?></strong> <?php echo esc_html($duration); ?></p>
                        <?php endif; ?>
                        <?php if ($category) : ?>
                        <p><strong><?php esc_html_e('Category:', 'skinura'); ?></strong> <?php echo esc_html($category); ?></p>
                        <?php endif; ?>
                        <a class="theme-btn style-one bg-2nd mt-20 w-100" href="<?php echo esc_url( home_url('/contact') ); ?>"><?php esc_html_e('Book Now', 'skinura'); ?></a>
                    </div>
                    <div class="pf-services-list-box bg-2nd p-40 br-10">
                        <h4 class="mb-20 color-2nd"><?php esc_html_e('All Services', 'skinura'); ?></h4>
                        <ul>
                        <?php
                        $all_services = new WP_Query(['post_type' => 'service', 'posts_per_page' => -1, 'post_status' => 'publish']);
                        while ($all_services->have_posts()) : $all_services->the_post(); ?>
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
