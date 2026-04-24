<?php
/* Template Name: Services */
get_header();

$all_services = get_posts([
    'post_type'      => 'service',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
]);

$tab_groups = [];
foreach ( $all_services as $svc ) {
    $meta = get_post_meta( $svc->ID, '_service_category', true );
    if ( $meta ) {
        foreach ( array_map('trim', explode(',', $meta)) as $part ) {
            if ( $part && ! in_array($part, $tab_groups, true) ) {
                $tab_groups[] = $part;
            }
        }
    }
}
$tab_groups = array_values( array_unique($tab_groups) );
?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php esc_html_e('Our Services', 'skinura'); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php esc_html_e('Our Services', 'skinura'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Img Banner -->
<div class="pf-img-banner-area">
    <div class="pf-img-banner-space p-175 bg-theme-color"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="pf-img-banner-wrapper wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <img class="br-20 mt-minus-350" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/img-banner/banner-02.png" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<section class="pf-service-section pt-130 pb-130">
    <div class="container">
        <div class="row align-items-center mb-70">
            <div class="col-xl-4">
                <div class="section-title-area text-center text-xl-start mb-4 mb-xl-0 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <h2 class="section-title"><span><?php esc_html_e('What', 'skinura'); ?></span> <?php esc_html_e('We Offer for Your', 'skinura'); ?> <span><?php esc_html_e('Skin', 'skinura'); ?></span></h2>
                </div>
            </div>
            <?php if ( ! empty($tab_groups) ) : ?>
            <div class="col-xl-8">
                <div class="pf-services-tabs wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <nav>
                        <div class="nav justify-content-center justify-content-xl-end" id="nav-tab" role="tablist">
                            <button class="tab-btn theme-btn style-two active" data-bs-toggle="tab" data-bs-target="#tab-all" type="button" role="tab" aria-selected="true">
                                <?php esc_html_e('All Services', 'skinura'); ?>
                            </button>
                            <?php foreach ( $tab_groups as $i => $group ) : ?>
                            <button class="tab-btn theme-btn style-two" data-bs-toggle="tab" data-bs-target="#tab-group-<?php echo esc_attr($i); ?>" type="button" role="tab" aria-selected="false">
                                <?php echo esc_html($group); ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </nav>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="tab-all" role="tabpanel" tabindex="0">
                <div class="row gap-y-30 pf-services-list-wrapper">
                    <?php
                    $bg_imgs = ['services-bg-01.png','services-bg-02.png','services-bg-03.png','services-bg-04.png','services-bg-05.png','services-bg-06.png'];
                    $si = 0;
                    foreach ( $all_services as $svc ) :
                        setup_postdata( $svc );
                        $cat       = get_post_meta( $svc->ID, '_service_category', true ) ?: 'Facial Treatment';
                        $cat_parts = array_map('trim', explode(',', $cat));
                    ?>
                    <div class="col-xl-12">
                        <div class="pf-services-tab-box d-flex wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                            <div class="pf-services-tab-content">
                                <div class="pf-services-tab-heading">
                                    <div class="pf-services-tab-cat mb-20">
                                        <?php foreach ( $cat_parts as $cat_part ) : ?>
                                        <a class="tab-cat-btn" href="#"><?php echo esc_html($cat_part); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                    <h3 class="pf-services-tab-title mb-10"><a href="<?php echo esc_url( get_permalink($svc->ID) ); ?>"><?php echo esc_html( $svc->post_title ); ?></a></h3>
                                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                                </div>
                                <div class="pf-services-tab-btn">
                                    <a class="theme-btn style-two" href="<?php echo esc_url( get_permalink($svc->ID) ); ?>"><?php esc_html_e('Read More', 'skinura'); ?></a>
                                </div>
                            </div>
                            <div class="pf-services-tab-thumb">
                                <?php if ( has_post_thumbnail($svc->ID) ) :
                                    echo wp_kses_post( get_the_post_thumbnail($svc->ID, 'medium') );
                                else : ?>
                                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/services/<?php echo esc_attr( $bg_imgs[$si % 6] ); ?>" alt="">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php $si++; endforeach; wp_reset_postdata(); ?>
                </div>
            </div>

            <?php foreach ( $tab_groups as $gi => $group ) : ?>
            <div class="tab-pane fade" id="tab-group-<?php echo esc_attr($gi); ?>" role="tabpanel" tabindex="0">
                <div class="row gap-y-30 pf-services-list-wrapper">
                    <?php
                    $si = 0;
                    foreach ( $all_services as $svc ) :
                        $cat       = get_post_meta( $svc->ID, '_service_category', true );
                        $cat_parts = array_map('trim', explode(',', $cat));
                        if ( ! in_array($group, $cat_parts, true) ) continue;
                        setup_postdata( $svc );
                    ?>
                    <div class="col-xl-12">
                        <div class="pf-services-tab-box d-flex wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                            <div class="pf-services-tab-content">
                                <div class="pf-services-tab-heading">
                                    <div class="pf-services-tab-cat mb-20">
                                        <?php foreach ( $cat_parts as $cat_part ) : ?>
                                        <a class="tab-cat-btn" href="#"><?php echo esc_html($cat_part); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                    <h3 class="pf-services-tab-title mb-10"><a href="<?php echo esc_url( get_permalink($svc->ID) ); ?>"><?php echo esc_html( $svc->post_title ); ?></a></h3>
                                    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
                                </div>
                                <div class="pf-services-tab-btn">
                                    <a class="theme-btn style-two" href="<?php echo esc_url( get_permalink($svc->ID) ); ?>"><?php esc_html_e('Read More', 'skinura'); ?></a>
                                </div>
                            </div>
                            <div class="pf-services-tab-thumb">
                                <?php if ( has_post_thumbnail($svc->ID) ) :
                                    echo wp_kses_post( get_the_post_thumbnail($svc->ID, 'medium') );
                                else : ?>
                                <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/services/<?php echo esc_attr( $bg_imgs[$si % 6] ); ?>" alt="">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php $si++; endforeach; wp_reset_postdata(); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Booking Appointment -->
<section class="pf-booking-area bg-2nd-color pt-130 pb-130">
    <div class="container">
        <div class="row gap-x-110">
            <div class="col-xl-6">
                <div class="section-title-area mb-70 text-center text-xl-start wow pfFadeInLeft" data-wow-duration=".6s" data-wow-delay=".2s">
                    <span class="section-subtitle mb-20">Booking Appointment</span>
                    <h2 class="section-title">Schedule Your Appointment Today</h2>
                </div>
                <div class="pf-booking-img wow pfFadeInLeft" data-wow-duration=".6s" data-wow-delay=".3s">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/booking/booking-01.png" alt="">
                </div>
            </div>
            <div class="col-xl-6">
                <div class="pf-booking-wrapper wow pfFadeInRight" data-wow-duration=".6s" data-wow-delay=".3s">
                    <h3 class="pf-booking-title mb-50 text-center text-xl-start"><?php esc_html_e('Share Your Information', 'skinura'); ?></h3>
                    <form class="pf-booking-form skinura-contact-form" method="post" action="" id="services-contact-form">
                        <?php wp_nonce_field('skinura_contact', 'skinura_contact_nonce'); ?>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="form-group">
                                    <label><?php esc_html_e('Name', 'skinura'); ?></label>
                                    <input type="text" class="form_control" name="contact_name" placeholder="Enter your name*" required>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label><?php esc_html_e('Email', 'skinura'); ?></label>
                                    <input type="email" class="form_control" name="contact_email" placeholder="Enter your email*" required>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label><?php esc_html_e('Phone', 'skinura'); ?></label>
                                    <input type="text" class="form_control" name="contact_phone" placeholder="Enter your phone*">
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label><?php esc_html_e('Select Options', 'skinura'); ?></label>
                                    <select class="wide" name="contact_service">
                                        <option value="" disabled selected><?php esc_html_e('Select Service', 'skinura'); ?></option>
                                        <?php
                                        $svcs = new WP_Query(['post_type' => 'service', 'posts_per_page' => -1, 'post_status' => 'publish']);
                                        while ($svcs->have_posts()) : $svcs->the_post(); ?>
                                        <option value="<?php the_ID(); ?>"><?php the_title(); ?></option>
                                        <?php endwhile; wp_reset_postdata(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="form-group">
                                    <label><?php esc_html_e('Select Schedule', 'skinura'); ?></label>
                                    <input type="date" class="form_control" name="contact_date">
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="form-group">
                                    <label><?php esc_html_e('Message', 'skinura'); ?></label>
                                    <textarea class="form_control" name="contact_message" rows="5" placeholder="Write your message..."></textarea>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="pf-booking-btn">
                                    <button type="submit" class="theme-btn style-one hover-bg w-100"><?php esc_html_e('Send Message', 'skinura'); ?></button>
                                </div>
                                <p class="ajax-response"></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Client Feedback -->
<section class="pf-client-feedback-area pb-130 pt-130">
    <div class="container">
        <div class="row justify-content-center mb-70">
            <div class="col-xxl-5">
                <div class="section-title-area text-center wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <span class="section-subtitle mb-20">Testimonials</span>
                    <h2 class="section-title"><span>Glow-Up</span> Reviews from Happy <span>Clients</span></h2>
                </div>
            </div>
        </div>
        <div class="swiper testimonials-slider-four-active wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="pf-client-feedback__box">
                        <div class="pf-client-feedback__content">
                            <div class="pf-client-feedback__author">
                                <div class="pf-client-feedback__media">
                                    <img class="br-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-01.png" alt="Emma Thompson">
                                </div>
                                <div class="pf-client-feedback__meta">
                                    <div class="pf-client-feedback__name"><h3>Emma Thompson</h3></div>
                                    <div class="pf-client-feedback__position"><span>CEO &amp; Founder</span></div>
                                </div>
                            </div>
                            <div class="pf-client-feedback__rating">
                                <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.38488 0.690724C8.68423 -0.230587 9.98764 -0.230588 10.287 0.690722L11.8056 5.36448C11.9395 5.77651 12.3234 6.05547 12.7566 6.05547H17.6709C18.6397 6.05547 19.0424 7.29508 18.2587 7.86448L14.283 10.753C13.9325 11.0077 13.7858 11.459 13.9197 11.8711L15.4383 16.5448C15.7377 17.4661 14.6832 18.2323 13.8995 17.6629L9.92372 14.7743C9.57324 14.5197 9.09864 14.5197 8.74815 14.7743L4.77241 17.6629C3.9887 18.2323 2.93422 17.4661 3.23357 16.5448L4.75217 11.8711C4.88604 11.459 4.73938 11.0077 4.3889 10.753L0.413159 7.86448C-0.370555 7.29508 0.0322201 6.05547 1.00094 6.05547H5.91523C6.34845 6.05547 6.73241 5.77651 6.86628 5.36448L8.38488 0.690724Z" fill="currentColor" /></svg>
                                <span>4.9</span>
                            </div>
                        </div>
                        <div class="pf-client-feedback__description">
                            <p>My skin feels incredibly soft and hydrated since using this serum. It absorbs quickly, doesn't feel greasy, and gives me a healthy glow. I absolutely love it!</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="pf-client-feedback__box">
                        <div class="pf-client-feedback__content">
                            <div class="pf-client-feedback__author">
                                <div class="pf-client-feedback__media">
                                    <img class="br-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-02.png" alt="Ava Richardson">
                                </div>
                                <div class="pf-client-feedback__meta">
                                    <div class="pf-client-feedback__name"><h3>Ava Richardson</h3></div>
                                    <div class="pf-client-feedback__position"><span>CEO</span></div>
                                </div>
                            </div>
                            <div class="pf-client-feedback__rating">
                                <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.38488 0.690724C8.68423 -0.230587 9.98764 -0.230588 10.287 0.690722L11.8056 5.36448C11.9395 5.77651 12.3234 6.05547 12.7566 6.05547H17.6709C18.6397 6.05547 19.0424 7.29508 18.2587 7.86448L14.283 10.753C13.9325 11.0077 13.7858 11.459 13.9197 11.8711L15.4383 16.5448C15.7377 17.4661 14.6832 18.2323 13.8995 17.6629L9.92372 14.7743C9.57324 14.5197 9.09864 14.5197 8.74815 14.7743L4.77241 17.6629C3.9887 18.2323 2.93422 17.4661 3.23357 16.5448L4.75217 11.8711C4.88604 11.459 4.73938 11.0077 4.3889 10.753L0.413159 7.86448C-0.370555 7.29508 0.0322201 6.05547 1.00094 6.05547H5.91523C6.34845 6.05547 6.73241 5.77651 6.86628 5.36448L8.38488 0.690724Z" fill="currentColor" /></svg>
                                <span>4.8</span>
                            </div>
                        </div>
                        <div class="pf-client-feedback__description">
                            <p>This sunscreen is a lifesaver. Lightweight, non-greasy, and no white cast at all. I wear it every day, and my skin stays protected and smooth. Love it so much!</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="pf-client-feedback__box">
                        <div class="pf-client-feedback__content">
                            <div class="pf-client-feedback__author">
                                <div class="pf-client-feedback__media">
                                    <img class="br-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-03.png" alt="Ella Brooks">
                                </div>
                                <div class="pf-client-feedback__meta">
                                    <div class="pf-client-feedback__name"><h3>Ella Brooks</h3></div>
                                    <div class="pf-client-feedback__position"><span>Cosmetic Therapist</span></div>
                                </div>
                            </div>
                            <div class="pf-client-feedback__rating">
                                <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.38488 0.690724C8.68423 -0.230587 9.98764 -0.230588 10.287 0.690722L11.8056 5.36448C11.9395 5.77651 12.3234 6.05547 12.7566 6.05547H17.6709C18.6397 6.05547 19.0424 7.29508 18.2587 7.86448L14.283 10.753C13.9325 11.0077 13.7858 11.459 13.9197 11.8711L15.4383 16.5448C15.7377 17.4661 14.6832 18.2323 13.8995 17.6629L9.92372 14.7743C9.57324 14.5197 9.09864 14.5197 8.74815 14.7743L4.77241 17.6629C3.9887 18.2323 2.93422 17.4661 3.23357 16.5448L4.75217 11.8711C4.88604 11.459 4.73938 11.0077 4.3889 10.753L0.413159 7.86448C-0.370555 7.29508 0.0322201 6.05547 1.00094 6.05547H5.91523C6.34845 6.05547 6.73241 5.77651 6.86628 5.36448L8.38488 0.690724Z" fill="currentColor" /></svg>
                                <span>4.9</span>
                            </div>
                        </div>
                        <div class="pf-client-feedback__description">
                            <p>Incredibly soft and hydrated skin after just one week. Lightweight formulas that absorb instantly — like a mini spa treatment every morning!</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="pf-client-feedback__box">
                        <div class="pf-client-feedback__content">
                            <div class="pf-client-feedback__author">
                                <div class="pf-client-feedback__media">
                                    <img class="br-100" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-04.png" alt="Olivia Bennett">
                                </div>
                                <div class="pf-client-feedback__meta">
                                    <div class="pf-client-feedback__name"><h3>Olivia Bennett</h3></div>
                                    <div class="pf-client-feedback__position"><span>Senior Aesthetic Specialist</span></div>
                                </div>
                            </div>
                            <div class="pf-client-feedback__rating">
                                <svg width="19" height="18" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.38488 0.690724C8.68423 -0.230587 9.98764 -0.230588 10.287 0.690722L11.8056 5.36448C11.9395 5.77651 12.3234 6.05547 12.7566 6.05547H17.6709C18.6397 6.05547 19.0424 7.29508 18.2587 7.86448L14.283 10.753C13.9325 11.0077 13.7858 11.459 13.9197 11.8711L15.4383 16.5448C15.7377 17.4661 14.6832 18.2323 13.8995 17.6629L9.92372 14.7743C9.57324 14.5197 9.09864 14.5197 8.74815 14.7743L4.77241 17.6629C3.9887 18.2323 2.93422 17.4661 3.23357 16.5448L4.75217 11.8711C4.88604 11.459 4.73938 11.0077 4.3889 10.753L0.413159 7.86448C-0.370555 7.29508 0.0322201 6.05547 1.00094 6.05547H5.91523C6.34845 6.05547 6.73241 5.77651 6.86628 5.36448L8.38488 0.690724Z" fill="currentColor" /></svg>
                                <span>5.0</span>
                            </div>
                        </div>
                        <div class="pf-client-feedback__description">
                            <p>Truly the best skincare products I've tried. My skin is smoother, clearer, and more radiant than ever. The results speak for themselves!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
