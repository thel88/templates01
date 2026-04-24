<?php
defined('ABSPATH') || exit;

if ( ! function_exists('skinura_comment_template') ) :
function skinura_comment_template( $comment, $args, $depth ) {
    $reply_svg = '<svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9L9 1M9 1V9M9 1L1 1" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    ?>
    <li <?php comment_class(''); ?> id="comment-<?php comment_ID(); ?>">
        <div class="postbox__comment-box d-flex">
            <div class="postbox__comment-info">
                <div class="postbox__comment-avater mr-30">
                    <?php echo get_avatar( $comment, 60 ); ?>
                </div>
            </div>
            <div class="postbox__comment-text">
                <div class="postbox__comment-name d-flex justify-content-between align-items-center">
                    <h4><?php echo esc_html( 'By ' . get_comment_author() ); ?></h4>
                    <span class="post-meta"><?php echo esc_html( get_comment_date('F d, Y') ); ?></span>
                </div>
                <p><?php comment_text(); ?></p>
                <div class="postbox__comment-reply">
                    <?php comment_reply_link( array_merge( $args, [
                        'reply_text' => 'Reply <span>' . $reply_svg . '</span>',
                        'depth'      => $depth,
                        'max_depth'  => $args['max_depth'],
                        'before'     => '',
                        'after'      => '',
                    ])); ?>
                </div>
            </div>
        </div>
    <?php
}
endif;
?>

<?php if ( have_comments() ) : ?>
<div class="postbox__comment pt-75 pb-20 wow pfFadeInUp" id="comments" data-wow-duration=".6s" data-wow-delay=".4s">
    <h3 class="postbox__comment-title">
        <?php comments_number(
            esc_html__('Comments(00)', 'skinura'),
            esc_html__('Comments(01)', 'skinura'),
            esc_html__('Comments(%)', 'skinura')
        ); ?>
    </h3>
    <ul>
        <?php wp_list_comments([
            'style'       => 'li',
            'avatar_size' => 60,
            'callback'    => 'skinura_comment_template',
        ]); ?>
    </ul>
</div>
<?php endif; ?>

<div class="postbox-comment-form mb-4 mb-lg-0 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
    <?php
    comment_form([
        'title_reply'          => '<h3 class="postbox-comment-form-title mb-10">' . esc_html__('Leave a Reply', 'skinura') . '</h3>',
        'title_reply_before'   => '',
        'title_reply_after'    => '',
        'comment_notes_before' => '<p>' . esc_html__('Your email address will not be published. Required fields are marked *', 'skinura') . '</p>',
        'comment_notes_after'  => '',
        'class_submit'         => 'theme-btn style-one',
        'label_submit'         => esc_html__('Post Comment', 'skinura'),
        'fields'               => [
            'author'  => '<div class="postbox-comment-form-area"><div class="row"><div class="col-xl-6"><div class="form-group"><label>' . esc_html__('Name *', 'skinura') . '</label><input type="text" class="form_control" name="author" placeholder="' . esc_attr__('Enter Your Full Name', 'skinura') . '" required></div></div>',
            'email'   => '<div class="col-xl-6"><div class="form-group"><label>' . esc_html__('Email *', 'skinura') . '</label><input type="email" class="form_control" name="email" placeholder="' . esc_attr__('Enter Your Email', 'skinura') . '" required></div></div>',
            'url'     => '<div class="col-xl-12"><div class="form-group"><label>' . esc_html__('Website', 'skinura') . '</label><input type="url" class="form_control" name="url" placeholder="' . esc_attr__('Enter Your Website Address', 'skinura') . '"></div></div>',
            'cookies' => '<div class="col-xl-12"></div></div></div><div class="postbox-comment-remeber mb-20"><label class="form-check-label"><input class="form-check-input" type="checkbox" name="wp-comment-cookies-consent" id="wp-comment-cookies-consent"> ' . esc_html__('Save my name, email, and website in this browser for the next time I comment.', 'skinura') . '</label></div>',
        ],
        'comment_field' => '<div class="col-xl-12"><div class="form-group"><label>' . esc_html__('Comment *', 'skinura') . '</label><textarea class="form_control" name="comment" rows="5" placeholder="' . esc_attr__('Comments', 'skinura') . '" required></textarea></div></div>',
    ]);
    ?>
</div>
