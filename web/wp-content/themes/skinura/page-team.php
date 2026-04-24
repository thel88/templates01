<?php
/* Template Name: Team */
get_header();
?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php esc_html_e('Team', 'skinura'); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php esc_html_e('Team', 'skinura'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pf-our-team-area pt-130 pb-130">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="section-title-area text-center mb-70 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <span class="section-subtitle mb-20"><?php esc_html_e('Our Team', 'skinura'); ?></span>
                    <h2 class="section-title"><span><?php esc_html_e('Meet', 'skinura'); ?></span> <?php esc_html_e('the Specialists Behind Every', 'skinura'); ?> <span><?php esc_html_e('Formula', 'skinura'); ?></span></h2>
                </div>
            </div>
        </div>
        <div class="row row-gap-10">
            <?php
            $delays = ['.3s', '.5s', '.7s', '.8s', '1s', '1.1s'];
            $timg   = ['team-member-01.png','team-member-02.png','team-member-03.png','team-member-04.png','team-member-05.png','team-member-06.png'];
            $team   = new WP_Query(['post_type' => 'team_member', 'posts_per_page' => -1, 'post_status' => 'publish']);
            $ti = 0;
            while ( $team->have_posts() ) : $team->the_post();
                $role  = get_post_meta( get_the_ID(), '_team_role', true ) ?: 'Skin Glow Artist';
                $delay = $delays[ $ti % count($delays) ];
            ?>
            <div class="col-xl-4">
                <div class="pf-our-team-item wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay="<?php echo esc_attr($delay); ?>">
                    <?php if ( has_post_thumbnail() ) :
                        the_post_thumbnail('medium_large', ['class' => 'w-100']);
                    else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/team/<?php echo esc_attr( $timg[$ti % 6] ); ?>" alt="<?php the_title_attribute(); ?>">
                    <?php endif; ?>
                    <div class="pf-our-team-content">
                        <div class="pf-our-team-author">
                            <h3 class="pf-our-team-name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <span><?php echo esc_html($role); ?></span>
                        </div>
                        <div class="pf-our-team-icon">
                            <a href="<?php the_permalink(); ?>"><i class="fal fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php $ti++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
