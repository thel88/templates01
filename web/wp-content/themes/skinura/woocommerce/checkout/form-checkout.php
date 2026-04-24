<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-80">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php esc_html_e('Checkout', 'skinura'); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> / <span><?php esc_html_e('Checkout', 'skinura'); ?></span>
        </div>
    </div>
</section>

<section class="pf-checkout-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <?php woocommerce_output_all_notices(); ?>
        <?php do_action('woocommerce_before_checkout_form', WC()->checkout()); ?>
        <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
            <div class="row gap-y-50">
                <div class="col-xl-7">
                    <?php do_action('woocommerce_checkout_billing'); ?>
                    <?php do_action('woocommerce_checkout_shipping'); ?>
                </div>
                <div class="col-xl-5">
                    <div class="pf-checkout-order-summary bg-2nd p-40 br-10">
                        <h3 class="mb-30 color-2nd"><?php esc_html_e('Order Summary', 'skinura'); ?></h3>
                        <?php do_action('woocommerce_checkout_order_review'); ?>
                    </div>
                </div>
            </div>
        </form>
        <?php do_action('woocommerce_after_checkout_form', WC()->checkout()); ?>
    </div>
</section>

<?php get_footer(); ?>
