<?php
/* Template Name: About */
get_header();
?>

<section class="pf-page-banner-area text-center bg-theme-color">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h2 class="page-title mb-20"><?php esc_html_e('About Us', 'skinura'); ?></h2>
                <ul class="breadcrumb-link">
                    <li><a href="<?php echo esc_url( home_url('/') ); ?>"><?php esc_html_e('Home', 'skinura'); ?></a></li>
                    <li>-</li>
                    <li class="active"><?php esc_html_e('About Us', 'skinura'); ?></li>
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
                    <img class="br-20 mt-minus-350" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/img-banner/banner-01.png" alt="">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Story -->
<section class="pf-story-area pt-130">
    <div class="container">
        <div class="row align-items-center gap-x-110 pb-130">
            <div class="col-xl-6">
                <div class="section-title-area text-center text-xl-start">
                    <span class="section-subtitle mb-30 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">Our Story</span>
                    <p class="wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">Our story began with a simple mission — to help people feel confident in their skin. Frustrated by harsh chemicals and empty promises, we set out to create a skincare line rooted in nature.</p>
                    <div class="pf-story-btn wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                        <a class="theme-btn style-one mr-15" href="<?php echo esc_url( home_url('/contact') ); ?>">Contact Us</a>
                        <a class="theme-btn style-two" href="<?php echo esc_url( home_url('/services') ); ?>">View All Services</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <p class="text-center text-xl-start wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">We believe self-care is more than routine — it's a ritual of love and confidence. Whether you're just starting your skincare journey or refining it, we're here to support you every step of the way.</p>
            </div>
        </div>
        <div class="row row-x-gap">
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="pf-about-box d-flex align-items-center wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/About/about-box-01.png" alt="">
                    <div class="pf-about-content">
                        <h2 class="pf-about-box-title"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="97">97</span>%</h2>
                        <p class="pf-about-box-desc">Our Client Satisfaction</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="pf-about-box d-flex align-items-center wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/About/about-box-02.png" alt="">
                    <div class="pf-about-content">
                        <h2 class="pf-about-box-title"><span class="purecounter" data-purecounter-start="0" data-purecounter-end="23">23</span>K</h2>
                        <p class="pf-about-box-desc">Completed Project</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Logo Slider -->
<div class="pf-logo-slider-area inner-page p-relative pb-150 pt-70 bg-2nd-color">
    <div class="pf-logo-slider">
        <div class="swiper pf-logo-slider-active">
            <div class="swiper-wrapper pf-logo-slider-transtion align-items-center">
                <?php for ($i = 1; $i <= 6; $i++) : ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/logo-slider/logo-0<?php echo absint($i); ?>.png" alt="">
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>

<!-- Team -->
<section class="pf-our-team-area bg-theme-color pt-130 pb-130">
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
            $delays = ['.2s','.4s','.6s','.8s','1s','1.1s'];
            $timg   = ['team-member-01.png','team-member-02.png','team-member-03.png','team-member-04.png','team-member-05.png','team-member-06.png'];
            $team   = new WP_Query(['post_type' => 'team_member', 'posts_per_page' => 6, 'post_status' => 'publish']);
            $ti = 0;
            while ($team->have_posts()) : $team->the_post();
                $role  = get_post_meta(get_the_ID(), '_team_role', true) ?: 'Skin Glow Artist';
                $delay = $delays[$ti % count($delays)];
            ?>
            <div class="col-xl-4 col-lg-4 col-md-6">
                <div class="pf-our-team-item wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay="<?php echo esc_attr($delay); ?>">
                    <?php if (has_post_thumbnail()) :
                        the_post_thumbnail('medium_large', ['class' => 'w-100']);
                    else : ?>
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/team/<?php echo esc_attr($timg[$ti % 6]); ?>" alt="<?php the_title_attribute(); ?>">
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

<!-- Testimonials -->
<section class="pf-testimonial-area overflow-hidden pt-130 pb-130">
    <div class="container">
        <div class="row justify-content-center mb-20">
            <div class="col-xxl-5">
                <div class="section-title-area text-center wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <span class="section-subtitle mb-20">Testimonials</span>
                    <h2 class="section-title mb-40"><span>Trusted</span> by Thousands of Happy <span>Faces</span></h2>
                </div>
            </div>
        </div>
        <div class="pf-testimonial wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".4s">
            <div class="row gap-x-40">
                <div class="col-xl-3 col-lg-4 col-md-5">
                    <div class="pf-testimonial-thumb">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-thumb-01.png" alt="">
                    </div>
                </div>
                <div class="col-xl-6 col-lg-8 col-md-7">
                    <div class="pf-testimonial-content">
                        <div class="swiper testimonials-slider-three-active">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide" data-rate="100" data-img="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-thumb-01.png">
                                    <div class="pf-testimonial-description">
                                        <p>"I started seeing a glow within a week! My skin feels more hydrated, plump, and healthy. I love how light yet effective the formulas are—perfect for my busy lifestyle."</p>
                                    </div>
                                    <div class="pf-testimonial-bio">
                                        <div class="pf-testimonial-name"><h3 class="mb-5">Emma Thompson</h3></div>
                                        <div class="pf-testimonial-position"><span>CEO &amp; Founder</span></div>
                                    </div>
                                </div>
                                <div class="swiper-slide" data-rate="90" data-img="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-thumb-02.png">
                                    <div class="pf-testimonial-description">
                                        <p>"I saw a visible glow within a week! My skin feels soft, nourished, and vibrant. I love how lightweight yet effective the formulas are—ideal for my morning routine."</p>
                                    </div>
                                    <div class="pf-testimonial-bio">
                                        <div class="pf-testimonial-name"><h3 class="mb-5">Ella Brooks</h3></div>
                                        <div class="pf-testimonial-position"><span>Cosmetic Therapist</span></div>
                                    </div>
                                </div>
                                <div class="swiper-slide" data-rate="80" data-img="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-thumb-03.png">
                                    <div class="pf-testimonial-description">
                                        <p>"Within just a week, my skin started to shine! It feels hydrated, plump, and refreshed. I adore how simple yet powerful the products are—perfect for my hectic schedule."</p>
                                    </div>
                                    <div class="pf-testimonial-bio">
                                        <div class="pf-testimonial-name"><h3 class="mb-5">Amelia Carter</h3></div>
                                        <div class="pf-testimonial-position"><span>Skin Treatment Expert</span></div>
                                    </div>
                                </div>
                                <div class="swiper-slide" data-rate="70" data-img="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/testimonial/testimonial-thumb-04.png">
                                    <div class="pf-testimonial-description">
                                        <p>"I noticed a healthy glow in just a week! My skin feels smooth, supple, and revitalized. I love how easy-to-use yet effective these formulas are—great for daily care."</p>
                                    </div>
                                    <div class="pf-testimonial-bio">
                                        <div class="pf-testimonial-name"><h3 class="mb-5">Olivia Bennett</h3></div>
                                        <div class="pf-testimonial-position"><span>Senior Aesthetic Specialist</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3">
                    <div class="pf-testimonial-aside">
                        <div class="pf-testimonial-control">
                            <div class="pf-testimonial-navigation w-100">
                                <div class="pf-testimonial-arrow justify-content-start justify-content-xl-end">
                                    <span class="pf-testimonial-three-prev"><i class="fal fa-chevron-left"></i></span>
                                    <span class="pf-testimonial-three-next"><i class="fal fa-chevron-right"></i></span>
                                </div>
                            </div>
                            <div class="pf-testimonial-rate">
                                <h3><span class="pf-testimonial-rate-value">100</span><span>%</span></h3>
                                <p>Match Rate</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="pf-faq-area bg-theme-color pt-130 pb-130">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="section-title-area text-center text-lg-start pr-60 wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".2s">
                    <span class="section-subtitle mb-20">FAQ's</span>
                    <h2 class="section-title mb-40"><span>Got</span> Questions? We've Got <span>Answers</span></h2>
                </div>
                <div class="pf-faq wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                    <div class="pf-accordion" id="accordionAbout">
                        <div class="pf-accordion-item active">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse1" aria-expanded="true">Which products are best for my skin type?</button>
                            </h2>
                            <div id="aboutCollapse1" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
                                <div class="pf-accordion-body">We offer a range of products tailored for dry, oily, combination, sensitive, and acne-prone skin. Check our product labels or use our Skin Quiz.</div>
                            </div>
                        </div>
                        <div class="pf-accordion-item">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse2" aria-expanded="false">Are your products suitable for sensitive skin?</button>
                            </h2>
                            <div id="aboutCollapse2" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                                <div class="pf-accordion-body">Yes, all our products are dermatologically tested and free from harsh chemicals, making them suitable for sensitive skin types.</div>
                            </div>
                        </div>
                        <div class="pf-accordion-item">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse3" aria-expanded="false">Do your products contain parabens or sulfates?</button>
                            </h2>
                            <div id="aboutCollapse3" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                                <div class="pf-accordion-body">No. Our entire product line is free from parabens, sulfates, and other harmful additives. We use only clean, natural ingredients.</div>
                            </div>
                        </div>
                        <div class="pf-accordion-item">
                            <h2 class="pf-accordion-header">
                                <button class="pf-accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutCollapse4" aria-expanded="false">How long before I see visible results?</button>
                            </h2>
                            <div id="aboutCollapse4" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                                <div class="pf-accordion-body">Most customers notice improvements within 2–4 weeks of consistent use. Results may vary depending on skin type and condition.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="pf-faq-img text-end wow pfFadeInUp" data-wow-duration=".6s" data-wow-delay=".3s">
                    <img class="br-20" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/faq/faq.png" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
