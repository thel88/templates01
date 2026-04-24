<?php get_header(); ?>

<section class="pf-page-header pt-160 pb-80">
    <div class="container">
        <h2 class="page-title text-center color-2nd"><?php esc_html_e('Cart', 'skinura'); ?></h2>
        <div class="breadcrumb-area text-center">
            <a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> / <span><?php esc_html_e('Cart', 'skinura'); ?></span>
        </div>
    </div>
</section>

<section class="pf-cart-area pt-130 pb-130 bg-2nd-color">
    <div class="container">
        <?php woocommerce_output_all_notices(); ?>
        <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
            <div class="table-responsive">
            <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents">
                <thead>
                    <tr>
                        <th class="product-remove"></th>
                        <th class="product-thumbnail"></th>
                        <th class="product-name"><?php esc_html_e('Product', 'skinura'); ?></th>
                        <th class="product-price"><?php esc_html_e('Price', 'skinura'); ?></th>
                        <th class="product-quantity"><?php esc_html_e('Quantity', 'skinura'); ?></th>
                        <th class="product-subtotal"><?php esc_html_e('Subtotal', 'skinura'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                        $_product = $cart_item['data'];
                        $product_permalink = $_product->is_visible() ? $_product->get_permalink($cart_item) : ''; ?>
                    <tr class="woocommerce-cart-form__cart-item cart_item">
                        <td class="product-remove">
                            <?php echo apply_filters('woocommerce_cart_item_remove_link',
                                sprintf('<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                                    esc_url( wc_get_cart_remove_url($cart_item_key) ),
                                    esc_html__('Remove this item', 'woocommerce'),
                                    esc_attr($_product->get_id()),
                                    esc_attr($_product->get_sku())
                                ), $cart_item_key); ?>
                        </td>
                        <td class="product-thumbnail">
                            <?php $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                            if ($product_permalink) echo '<a href="' . esc_url($product_permalink) . '">' . wp_kses_post($thumbnail) . '</a>';
                            else echo wp_kses_post($thumbnail); ?>
                        </td>
                        <td class="product-name">
                            <?php if ($product_permalink) echo '<a href="' . esc_url($product_permalink) . '">' . esc_html(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key)) . '</a>';
                            else echo esc_html(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key)); ?>
                        </td>
                        <td class="product-price"><?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?></td>
                        <td class="product-quantity">
                            <div class="quantity">
                                <input type="number" class="input-text qty text" name="cart[<?php echo esc_attr($cart_item_key); ?>][qty]" value="<?php echo esc_attr($cart_item['quantity']); ?>" min="0" step="1">
                            </div>
                        </td>
                        <td class="product-subtotal"><?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="6" class="actions">
                            <button type="submit" class="theme-btn style-two" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update Cart', 'woocommerce'); ?></button>
                            <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
                        </td>
                    </tr>
                </tbody>
            </table>
            </div>
        </form>
        <div class="row mt-60 justify-content-end">
            <div class="col-xl-4">
                <div class="cart_totals">
                    <h3 class="mb-20 color-2nd"><?php esc_html_e('Cart Totals', 'skinura'); ?></h3>
                    <table class="shop_table">
                        <tr><th><?php esc_html_e('Subtotal', 'woocommerce'); ?></th><td><?php wc_cart_totals_subtotal_html(); ?></td></tr>
                        <?php foreach (WC()->cart->get_fees() as $fee) : ?>
                        <tr><th><?php echo esc_html($fee->name); ?></th><td><?php wc_cart_totals_fee_html($fee); ?></td></tr>
                        <?php endforeach; ?>
                        <tr class="order-total"><th><?php esc_html_e('Total', 'woocommerce'); ?></th><td><?php wc_cart_totals_order_total_html(); ?></td></tr>
                    </table>
                    <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="theme-btn style-one bg-2nd w-100 mt-20"><?php esc_html_e('Proceed to Checkout', 'woocommerce'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
