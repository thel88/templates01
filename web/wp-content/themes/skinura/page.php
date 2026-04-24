<?php get_header(); ?>
<section class="pf-page-header pt-160 pb-80">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php the_title(); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> / <span><?php the_title(); ?></span>
        </div>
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
