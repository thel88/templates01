<?php get_header(); ?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php esc_html_e('Blog', 'skinura'); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php esc_html_e('Blog', 'skinura'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pf-blog-standard pt-130 pb-130">
    <div class="container">
        <div class="row">
            <!-- Main posts -->
            <div class="col-xl-8 col-lg-8">
                <div class="postbox-wrapper mb-50">
                    <?php
                    $delays   = ['.2s', '.4s', '.2s', '.4s'];
                    $fallback = ['blog-standart-01.png','blog-standart-02.png','blog-standart-03.png','blog-standart-04.png'];
                    $bi = 0;
                    if ( have_posts() ) :
                        while ( have_posts() ) : the_post();
                            $delay = $delays[$bi % count($delays)];
                    ?>
                    <div class="postbox-item wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay="<?php echo esc_attr($delay); ?>">
                        <div class="postbox-thumb">
                            <?php if ( has_post_thumbnail() ) :
                                the_post_thumbnail('large', ['class' => 'w-100']);
                            else : ?>
                            <img class="w-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/blog/<?php echo esc_attr($fallback[$bi % 4]); ?>" alt="<?php the_title_attribute(); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="postbox-content">
                            <div class="postbox-meta">
                                <span>[ <?php the_category(', '); ?> ]</span>
                                <span>[ <?php echo esc_html( get_the_date('F d, Y') ); ?> ]</span>
                            </div>
                            <h2 class="postbox-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
                            <div class="postbox-footer">
                                <div class="postbox-btn">
                                    <a class="theme-btn" href="<?php the_permalink(); ?>"><?php esc_html_e('Read More', 'skinura'); ?></a>
                                </div>
                                <div class="postbox-author">
                                    <img src="<?php echo esc_url( get_avatar_url(get_the_author_meta('ID'), ['size' => 40]) ); ?>" alt="">
                                    <span><?php echo esc_html( 'By ' . get_the_author() ); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                            $bi++;
                        endwhile;
                    else : ?>
                    <p><?php esc_html_e('No posts found.', 'skinura'); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php
                $prev_link = get_previous_posts_link();
                $next_link = get_next_posts_link();
                if ( $prev_link || $next_link ) : ?>
                <div class="pf-pagination mb-50 mb-lg-0 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                    <ul>
                        <?php if ( $prev_link ) : ?>
                        <li><a href="<?php echo esc_url( get_pagenum_link( max(1, get_query_var('paged') - 1) ) ); ?>"><i class="fal fa-angle-left"></i></a></li>
                        <?php endif; ?>
                        <?php
                        $paged     = max(1, get_query_var('paged'));
                        $max_pages = $GLOBALS['wp_query']->max_num_pages;
                        for ($p = 1; $p <= $max_pages; $p++) : ?>
                        <li><?php if ($p === $paged) : ?><span class="active"><?php echo esc_html($p); ?></span><?php else : ?><a href="<?php echo esc_url( get_pagenum_link($p) ); ?>"><?php echo esc_html($p); ?></a><?php endif; ?></li>
                        <?php endfor; ?>
                        <?php if ( $next_link ) : ?>
                        <li><a href="<?php echo esc_url( get_pagenum_link( get_query_var('paged') + 1 ) ); ?>"><i class="fal fa-angle-right"></i></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-xl-4 col-lg-4">
                <div class="blog-sidebar-wrapper">
                    <!-- Search -->
                    <div class="sidebar-widget p-0 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <div class="widget-content">
                            <div class="sidebar-search">
                                <form action="<?php echo esc_url( home_url('/') ); ?>" method="get">
                                    <div class="sidebar-search-input">
                                        <input type="search" class="form_control" placeholder="Keywords" name="s" required>
                                        <button class="search-btn" type="submit"><i class="far fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-widget wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".5s">
                        <div class="widget-content">
                            <h3 class="sidebar-widget-title"><?php esc_html_e('Categories', 'skinura'); ?></h3>
                            <div class="sidebar-widget-category">
                                <ul>
                                    <?php
                                    $categories = get_categories(['orderby' => 'count', 'order' => 'DESC', 'number' => 6]);
                                    foreach ($categories as $cat) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( get_category_link($cat->term_id) ); ?>">
                                            <?php echo esc_html($cat->name); ?>
                                            <span><?php echo absint($cat->count); ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Posts -->
                    <div class="sidebar-widget wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <div class="widget-content">
                            <h3 class="sidebar-widget-title"><?php esc_html_e('Latest Posts', 'skinura'); ?></h3>
                            <div class="recent-post-wrap">
                                <?php
                                $recent = new WP_Query(['post_type' => 'post', 'posts_per_page' => 4, 'post_status' => 'publish']);
                                $ri = 0;
                                while ($recent->have_posts()) : $recent->the_post(); ?>
                                <div class="recent-post">
                                    <?php if (has_post_thumbnail()) :
                                        the_post_thumbnail('thumbnail');
                                    else : ?>
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/blog/<?php echo esc_attr($fallback[$ri % 4]); ?>" alt="">
                                    <?php endif; ?>
                                    <div class="recent-post-content">
                                        <span class="posted-on"><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_date('F d, Y') ); ?></a></span>
                                        <h4 class="recent-post-title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_trim_words(get_the_title(), 8) ); ?></a></h4>
                                    </div>
                                </div>
                                <?php $ri++; endwhile; wp_reset_postdata(); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="sidebar-widget wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <div class="widget-content">
                            <h3 class="sidebar-widget-title"><?php esc_html_e('Tags', 'skinura'); ?></h3>
                            <div class="tagcloud">
                                <?php
                                $tags = get_tags(['number' => 8, 'orderby' => 'count', 'order' => 'DESC']);
                                if ($tags) :
                                    foreach ($tags as $tag) : ?>
                                    <a href="<?php echo esc_url( get_tag_link($tag->term_id) ); ?>"><?php echo esc_html($tag->name); ?></a>
                                    <?php endforeach;
                                else :
                                    $default_tags = ['Skincare', 'Health', 'Glowing', 'Hydration', 'Natural', 'Organic', 'Dry', 'Herbal'];
                                    foreach ($default_tags as $tag) : ?>
                                    <a href="<?php echo esc_url( home_url('/?s=' . urlencode($tag)) ); ?>"><?php echo esc_html($tag); ?></a>
                                    <?php endforeach;
                                endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
