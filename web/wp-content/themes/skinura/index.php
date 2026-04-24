<?php get_header(); ?>
<div class="container pt-130 pb-130">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
    <?php endwhile;
    the_posts_pagination();
    else : ?>
        <p><?php esc_html_e('No content found.', 'skinura'); ?></p>
    <?php endif; ?>
</div>
<?php get_footer(); ?>
