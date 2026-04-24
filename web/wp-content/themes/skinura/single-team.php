<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-80">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> /
            <a href="<?php echo esc_url( home_url('/team') ); ?>"><?php esc_html_e('Team', 'skinura'); ?></a> /
            <span><?php the_title(); ?></span>
        </div>
    </div>
</section>

<?php while (have_posts()) : the_post();
    $role    = get_post_meta(get_the_ID(), '_team_role', true);
    $twitter = get_post_meta(get_the_ID(), '_team_twitter', true);
    $insta   = get_post_meta(get_the_ID(), '_team_instagram', true);
?>
<section class="pf-team-details pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <div class="row gap-y-50 align-items-center">
            <div class="col-xl-5">
                <?php if (has_post_thumbnail()) :
                    the_post_thumbnail('large', ['class' => 'br-10 w-100']);
                else : ?>
                <img class="br-10 w-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/team/team-01.png" alt="">
                <?php endif; ?>
            </div>
            <div class="col-xl-7">
                <?php if ($role) : ?>
                <span class="section-subtitle mb-20 color-2nd border-2nd-color d-block"><?php echo esc_html($role); ?></span>
                <?php endif; ?>
                <h2 class="mb-20 color-2nd"><?php the_title(); ?></h2>
                <?php the_content(); ?>
                <?php if ($twitter || $insta) : ?>
                <div class="pf-team-social mt-30">
                    <?php if ($twitter) : ?>
                    <a href="<?php echo esc_url($twitter); ?>" class="me-10"><i class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                    <?php if ($insta) : ?>
                    <a href="<?php echo esc_url($insta); ?>"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <a class="theme-btn style-one bg-2nd mt-30" href="<?php echo esc_url( home_url('/contact') ); ?>"><?php esc_html_e('Book Appointment', 'skinura'); ?></a>
            </div>
        </div>
    </div>
</section>
<?php endwhile; get_footer(); ?>
