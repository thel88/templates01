<?php get_header(); ?>
<section class="pf-error-area pt-160 pb-130 bg-2nd-color">
    <div class="container text-center">
        <div class="pf-error-thumb mb-40">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/404/404.png" alt="404">
        </div>
        <h2 class="mb-20 color-2nd"><?php esc_html_e('Page Not Found', 'skinura'); ?></h2>
        <p class="mb-40"><?php esc_html_e("The page you are looking for doesn't exist or has been moved.", 'skinura'); ?></p>
        <a class="theme-btn style-one bg-2nd" href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Back to Home', 'skinura'); ?></a>
    </div>
</section>
<?php get_footer(); ?>
