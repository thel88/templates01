<?php
$svcs = new WP_Query(['post_type' => 'service', 'posts_per_page' => -1, 'post_status' => 'publish']);
?>
<form class="pf-booking-form" method="post" id="skinura-booking-form" novalidate>
    <?php wp_nonce_field('skinura_booking', 'booking_nonce'); ?>
    <div class="row">
        <div class="col-xl-6">
            <div class="form-group">
                <label><?php esc_html_e('Name', 'skinura'); ?></label>
                <input type="text" class="form_control" placeholder="<?php esc_attr_e('Enter your name*', 'skinura'); ?>" name="booking_name" required>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="form-group">
                <label><?php esc_html_e('Email', 'skinura'); ?></label>
                <input type="email" class="form_control" placeholder="<?php esc_attr_e('Enter your email*', 'skinura'); ?>" name="email" required>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="form-group">
                <label><?php esc_html_e('Phone', 'skinura'); ?></label>
                <input type="text" class="form_control" placeholder="<?php esc_attr_e('Enter your phone*', 'skinura'); ?>" name="phone" required>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="form-group">
                <label><?php esc_html_e('Select Service', 'skinura'); ?></label>
                <select class="wide" name="services" required>
                    <option value="" disabled selected><?php esc_html_e('Select Service', 'skinura'); ?></option>
                    <?php while ($svcs->have_posts()) : $svcs->the_post(); ?>
                    <option value="<?php echo esc_attr(get_the_title()); ?>"><?php the_title(); ?></option>
                    <?php endwhile; wp_reset_postdata(); ?>
                </select>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="form-group">
                <label><?php esc_html_e('Select Schedule', 'skinura'); ?></label>
                <input type="date" class="form_control" name="schedule" required>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="form-group">
                <label><?php esc_html_e('Message', 'skinura'); ?></label>
                <textarea name="message" class="form_control" placeholder="<?php esc_attr_e('Write message...', 'skinura'); ?>" rows="5" cols="5"></textarea>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="pf-booking-btn">
                <button type="submit" class="theme-btn style-one bg-2nd w-100"><?php esc_html_e('Send Message', 'skinura'); ?></button>
            </div>
            <p class="booking-ajax-response" style="display:none;margin-top:10px;"></p>
        </div>
    </div>
</form>
