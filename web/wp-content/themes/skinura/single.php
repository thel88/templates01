<?php get_header(); ?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php the_title(); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li><a href="<?php echo esc_url( get_permalink( get_option('page_for_posts') ) ?: home_url('/blog') ); ?>"><?php esc_html_e('Blog', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php the_title(); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pf-blog-details pt-130 pb-130">
    <div class="container">
        <div class="row">

            <!-- Main Content -->
            <div class="col-xl-8 col-lg-8">
                <?php while ( have_posts() ) : the_post(); ?>
                <div class="postbox-wrapper">
                    <div class="postbox-details-content">

                        <!-- Thumbnail -->
                        <?php if ( has_post_thumbnail() ) : ?>
                        <div class="postbox-thumb wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                            <?php the_post_thumbnail('large', ['class' => 'w-100']); ?>
                        </div>
                        <?php endif; ?>

                        <!-- Post Content -->
                        <div class="postbox-content p-0 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                            <div class="postbox-meta">
                                <span>
                                    <img src="<?php echo esc_url( get_avatar_url( get_the_author_meta('ID'), ['size' => 30] ) ); ?>" alt="">
                                    <a href="#"><?php echo esc_html( get_the_author() ); ?></a>
                                </span>
                                <span>
                                    <i class="far fa-tags"></i>
                                    <?php
                                    $cats = get_the_category();
                                    if ( $cats ) {
                                        $links = array_map(fn($c) => '<a href="' . esc_url(get_category_link($c->term_id)) . '">' . esc_html($c->name) . '</a>', $cats);
                                        echo implode(', ', $links);
                                    }
                                    ?>
                                </span>
                                <span>
                                    <i class="far fa-comment"></i>
                                    <a href="#comments"><?php comments_number( esc_html__('0 Comments', 'skinura'), esc_html__('1 Comment', 'skinura'), esc_html__('% Comments', 'skinura') ); ?></a>
                                </span>
                            </div>
                            <h2 class="postbox-title"><?php the_title(); ?></h2>
                            <div class="postbox-entry"><?php the_content(); ?></div>
                        </div>

                        <!-- Entry Footer: tags + social share -->
                        <div class="entry-footer">
                            <div class="tagcloud">
                                <span><?php esc_html_e('Tags:', 'skinura'); ?></span>
                                <?php
                                $tags = get_the_tags();
                                if ( $tags ) {
                                    foreach ( $tags as $tag ) {
                                        echo '<a href="' . esc_url( get_tag_link($tag->term_id) ) . '">' . esc_html($tag->name) . '</a>';
                                    }
                                } else {
                                    echo '<a href="#">Skincare</a>';
                                }
                                ?>
                            </div>
                            <div class="social-share">
                                <span><?php esc_html_e('Share:', 'skinura'); ?></span>
                                <?php
                                $share_url = urlencode( get_permalink() );
                                $share_title = urlencode( get_the_title() );
                                ?>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $share_url; ?>" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                                <a href="https://www.instagram.com/" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $share_url; ?>&title=<?php echo $share_title; ?>" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo $share_url; ?>&text=<?php echo $share_title; ?>" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>

                        <!-- Comments -->
                        <?php comments_template(); ?>

                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-xl-4 col-lg-4">
                <div class="blog-sidebar-wrapper">

                    <!-- Search -->
                    <div class="sidebar-widget p-0 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                        <div class="widget-content">
                            <div class="sidebar-search">
                                <form action="<?php echo esc_url( home_url('/') ); ?>" method="get">
                                    <div class="sidebar-search-input">
                                        <input type="search" class="form_control" placeholder="<?php esc_attr_e('Keywords', 'skinura'); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" required>
                                        <button type="submit" class="search-btn"><i class="far fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-widget wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <div class="widget-content">
                            <h3 class="sidebar-widget-title"><?php esc_html_e('Categories', 'skinura'); ?></h3>
                            <div class="sidebar-widget-category">
                                <ul>
                                    <?php
                                    $cats = get_categories(['hide_empty' => false]);
                                    foreach ( $cats as $cat ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( get_category_link($cat->term_id) ); ?>">
                                            <?php echo esc_html($cat->name); ?>
                                            <span><?php echo esc_html( str_pad($cat->count, 2, '0', STR_PAD_LEFT) ); ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Latest Posts -->
                    <div class="sidebar-widget wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <div class="widget-content">
                            <h3 class="sidebar-widget-title"><?php esc_html_e('Latest Posts', 'skinura'); ?></h3>
                            <div class="recent-post-wrap">
                                <?php
                                $fallback = ['blog-standart-01.png','blog-standart-02.png','blog-standart-03.png','blog-standart-04.png'];
                                $recent   = new WP_Query(['posts_per_page' => 4, 'post_status' => 'publish', 'post__not_in' => [get_the_ID()]]);
                                $ri = 0;
                                while ( $recent->have_posts() ) : $recent->the_post(); ?>
                                <div class="recent-post">
                                    <?php if ( has_post_thumbnail() ) :
                                        the_post_thumbnail('thumbnail');
                                    else : ?>
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/blog/<?php echo esc_attr( $fallback[$ri % 4] ); ?>" alt="<?php the_title_attribute(); ?>">
                                    <?php endif; ?>
                                    <div class="recent-post-content">
                                        <span class="posted-on"><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_date('F d, Y') ); ?></a></span>
                                        <h4 class="recent-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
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
                                $all_tags = get_tags(['hide_empty' => false, 'number' => 10]);
                                if ( $all_tags ) {
                                    foreach ( $all_tags as $tag ) {
                                        echo '<a href="' . esc_url( get_tag_link($tag->term_id) ) . '">' . esc_html($tag->name) . '</a>';
                                    }
                                } else {
                                    $default_tags = ['Skincare','Health','Glowing','Hydration','Natural','Organic'];
                                    foreach ( $default_tags as $t ) {
                                        echo '<a href="#">' . esc_html($t) . '</a>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
