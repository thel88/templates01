<?php get_header(); ?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php echo esc_html( get_the_archive_title() ); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php echo esc_html( get_the_archive_title() ); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pf-blog-grid-area pt-130 pb-130">
    <div class="container">
        <div class="row gap-x-110 gap-y-60">
            <?php
            $delays   = ['.2s', '.4s', '.2s', '.4s', '.2s', '.4s'];
            $fallback = ['blog-standart-01.png','blog-standart-02.png','blog-standart-03.png','blog-standart-04.png'];
            $bi = 0;
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
                    $delay = $delays[ $bi % count($delays) ];
            ?>
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="pf-blog-grid-wrapper wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay="<?php echo esc_attr($delay); ?>">
                    <div class="pf-blog-grid-thumb mb-30">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) :
                                the_post_thumbnail('large', ['class' => 'w-100']);
                            else : ?>
                            <img class="w-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/blog/<?php echo esc_attr( $fallback[$bi % 4] ); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </a>
                    </div>
                    <div class="pf-blog-grid-content">
                        <div class="pf-blog-grid-meta">
                            <span>[ <?php the_category(', '); ?> ]</span>
                            <span>[ <?php echo esc_html( get_the_date('F d, Y') ); ?> ]</span>
                        </div>
                        <h3 class="pf-blog-grid-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                    </div>
                </div>
            </div>
            <?php
                    $bi++;
                endwhile;
            else : ?>
            <div class="col-xl-12">
                <p><?php esc_html_e('No posts found.', 'skinura'); ?></p>
            </div>
            <?php endif; ?>

            <?php
            $prev_link = get_previous_posts_link();
            $next_link = get_next_posts_link();
            if ( $prev_link || $next_link ) : ?>
            <div class="pagination-area wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                <div class="pagination-area-left">
                    <?php if ( $prev_link ) : ?>
                    <a class="theme-btn style-two" href="<?php echo esc_url( get_pagenum_link( max(1, get_query_var('paged') - 1) ) ); ?>">
                        <i class="fal fa-arrow-left"></i><?php esc_html_e('Previous', 'skinura'); ?>
                    </a>
                    <?php endif; ?>
                </div>
                <div class="pagination-area-right">
                    <?php if ( $next_link ) : ?>
                    <a class="theme-btn style-two" href="<?php echo esc_url( get_pagenum_link( get_query_var('paged') + 1 ) ); ?>">
                        <?php esc_html_e('Next', 'skinura'); ?><i class="fal fa-arrow-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
