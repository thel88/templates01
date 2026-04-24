<?php
/* Template Name: Contact */
get_header();
?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php esc_html_e('Contact Us', 'skinura'); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php esc_html_e('Contact Us', 'skinura'); ?></li>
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
                    <img class="br-20 mt-minus-350" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/img-banner/banner-03.png" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Appointment -->
<section class="pf-booking-area pt-130 pb-130">
    <div class="container">
        <div class="row gap-x-110">
            <div class="col-xl-6">
                <div class="section-title-area mb-70 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                    <span class="section-subtitle mb-20">Booking Appointment</span>
                    <h2 class="section-title">Schedule Your Appointment Today</h2>
                </div>
                <div class="pf-booking-img wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/booking/booking-01.png" alt="">
                </div>
            </div>
            <div class="col-xl-6">
                <div class="pf-booking-wrapper contact-page wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <h3 class="pf-booking-title mb-50"><?php esc_html_e('Share Your Information', 'skinura'); ?></h3>
                    <?php get_template_part('template-parts/booking-form'); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="pf-contact-cart-area pt-130">
    <div class="container">
        <div class="row gap-y-30">
            <div class="col-xl-4">
                <div class="pf-contact-cart wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <div class="pf-contact-cart-head">
                        <div class="pf-contact-cart-heading">
                            <h4 class="pf-contact-cart-title"><?php esc_html_e('Email Address', 'skinura'); ?></h4>
                            <span><?php esc_html_e('Email for support or inquiries', 'skinura'); ?></span>
                        </div>
                        <div class="pf-contact-cart-icon">
                            <i class="fal fa-envelope"></i>
                        </div>
                    </div>
                    <div class="pf-contact-cart-list">
                        <ul>
                            <li><a href="mailto:contact@glownest.com">contact@glownest.com</a></li>
                            <li><a href="mailto:info@glownest.com">info@glownest.com</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="pf-contact-cart wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <div class="pf-contact-cart-head">
                        <div class="pf-contact-cart-heading">
                            <h4 class="pf-contact-cart-title"><?php esc_html_e('Phone Number', 'skinura'); ?></h4>
                            <span><?php esc_html_e('Phone for support or inquiries', 'skinura'); ?></span>
                        </div>
                        <div class="pf-contact-cart-icon">
                            <i class="fal fa-phone-alt"></i>
                        </div>
                    </div>
                    <div class="pf-contact-cart-list">
                        <ul>
                            <li><a href="tel:1234567890">(123) 456-7890</a></li>
                            <li><a href="tel:1234457543">(123) 445-7543</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="pf-contact-cart wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".6s">
                    <div class="pf-contact-cart-head">
                        <div class="pf-contact-cart-heading">
                            <h4 class="pf-contact-cart-title"><?php esc_html_e('Location', 'skinura'); ?></h4>
                            <span><?php esc_html_e('Location for support or inquiries', 'skinura'); ?></span>
                        </div>
                        <div class="pf-contact-cart-icon">
                            <i class="fal fa-map-marker-alt"></i>
                        </div>
                    </div>
                    <div class="pf-contact-cart-list">
                        <ul>
                            <li>123 Glow Street, Suite 456 Radiance City, CA 90210</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="pf-faq-area faq-inner-page pt-130 pb-130">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="section-title-area text-center text-lg-start pr-60 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                    <span class="section-subtitle mb-20">FAQ's</span>
                    <h2 class="section-title mb-40"><span>Got</span> Questions? We've Got <span>Answers</span></h2>
                </div>
                <div class="pf-faq wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <div class="pf-accordion" id="accordionContact">
                        <div class="pf-accordion-item active">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#contactCollapse1" aria-expanded="true">Which products are best for my skin type?</button>
                            </h2>
                            <div id="contactCollapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionContact">
                                <div class="pf-accordion-body">We offer a range of products tailored for dry, oily, combination, sensitive, and acne-prone skin. Check our product labels or use our Skin Quiz.</div>
                            </div>
                        </div>
                        <div class="pf-accordion-item">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#contactCollapse2" aria-expanded="false">Are your products suitable for sensitive skin?</button>
                            </h2>
                            <div id="contactCollapse2" class="accordion-collapse collapse" data-bs-parent="#accordionContact">
                                <div class="pf-accordion-body">Yes, all our products are dermatologically tested and free from harsh chemicals, suitable for sensitive skin.</div>
                            </div>
                        </div>
                        <div class="pf-accordion-item">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#contactCollapse3" aria-expanded="false">Do your products contain parabens or sulfates?</button>
                            </h2>
                            <div id="contactCollapse3" class="accordion-collapse collapse" data-bs-parent="#accordionContact">
                                <div class="pf-accordion-body">No. Our entire product line is free from parabens, sulfates, and other harmful additives. We use only clean, natural ingredients.</div>
                            </div>
                        </div>
                        <div class="pf-accordion-item">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#contactCollapse4" aria-expanded="false">How long before I see visible results?</button>
                            </h2>
                            <div id="contactCollapse4" class="accordion-collapse collapse" data-bs-parent="#accordionContact">
                                <div class="pf-accordion-body">Most customers notice improvements within 2–4 weeks of consistent use. Results may vary depending on skin type and condition.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="pf-faq-img text-end wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <img class="br-20" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/faq/faq.png" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
