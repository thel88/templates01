<?php
defined('ABSPATH') || exit;

function skinura_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'skinura'),
        'footer'  => __('Footer Menu', 'skinura'),
    ]);
}
add_action('after_setup_theme', 'skinura_setup');

function skinura_enqueue() {
    $v = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri() . '/assets';

    wp_enqueue_style('skinura-magnific',    $uri . '/css/magnific-popup.css', [], $v);
    wp_enqueue_style('skinura-fontawesome', $uri . '/css/fontawesome-pro.css', [], $v);
    wp_enqueue_style('skinura-bootstrap',   $uri . '/css/bootstrap.min.css', [], $v);
    wp_enqueue_style('skinura-swiper',      $uri . '/css/swiper-bundle.min.css', [], $v);
    wp_enqueue_style('skinura-slick',       $uri . '/css/slick.css', [], $v);
    wp_enqueue_style('skinura-nice-select', $uri . '/css/nice-select.css', [], $v);
    wp_enqueue_style('skinura-main',        $uri . '/css/style.css', [], $v);

    wp_enqueue_script('jquery');
    wp_enqueue_script('skinura-bootstrap-js',    $uri . '/js/bootstrap.bundle.js', ['jquery'], $v, true);
    wp_enqueue_script('skinura-ajax-form',        $uri . '/js/ajax-form.js', ['jquery'], $v . '-5', true);
    wp_enqueue_script('skinura-gsap',             $uri . '/js/gsap.min.js', [], $v, true);
    wp_enqueue_script('skinura-scroll-trigger',   $uri . '/js/ScrollTrigger.min.js', ['skinura-gsap'], $v, true);
    wp_enqueue_script('skinura-scroll-smoother',  $uri . '/js/ScrollSmoother.min.js', ['skinura-gsap'], $v, true);
    wp_enqueue_script('skinura-magnific-js',      $uri . '/js/jquery.magnific-popup.min.js', ['jquery'], $v, true);
    wp_enqueue_script('skinura-swiper-js',        $uri . '/js/swiper-bundle.min.js', [], $v, true);
    wp_enqueue_script('skinura-slick-js',         $uri . '/js/slick.min.js', ['jquery'], $v, true);
    wp_enqueue_script('skinura-nice-select-js',   $uri . '/js/jquery.nice-select.min.js', ['jquery'], $v, true);
    wp_enqueue_script('skinura-purecounter',      $uri . '/js/purecounter.js', [], $v, true);
    wp_enqueue_script('skinura-wow',              $uri . '/js/wow.min.js', [], $v, true);
    wp_enqueue_script('skinura-main-js',          $uri . '/js/main.js', ['jquery'], $v, true);

    wp_localize_script('skinura-ajax-form', 'skinuraAjax', [
        'ajaxurl'     => admin_url('admin-ajax.php'),
        'recaptchaKey' => SKINURA_RECAPTCHA_SITE_KEY,
    ]);
}
add_action('wp_enqueue_scripts', 'skinura_enqueue');

/* ── Custom Post Types ── */
function skinura_register_cpts() {
    // Services
    register_post_type('service', [
        'labels'      => ['name' => 'Services', 'singular_name' => 'Service'],
        'public'      => true,
        'has_archive' => false,
        'supports'    => ['title','editor','thumbnail','excerpt'],
        'menu_icon'   => 'dashicons-heart',
        'rewrite'     => ['slug' => 'services'],
    ]);

    // Team
    register_post_type('team_member', [
        'labels'      => ['name' => 'Team', 'singular_name' => 'Team Member'],
        'public'      => true,
        'has_archive' => false,
        'supports'    => ['title','editor','thumbnail','excerpt'],
        'menu_icon'   => 'dashicons-groups',
        'rewrite'     => ['slug' => 'team'],
    ]);
}
add_action('init', 'skinura_register_cpts');

/* ── Custom Meta Boxes ── */
function skinura_add_meta_boxes() {
    add_meta_box('service_meta', 'Service Details', 'skinura_service_meta_cb', 'service', 'normal');
    add_meta_box('team_meta',    'Team Member Details', 'skinura_team_meta_cb', 'team_member', 'normal');
}
add_action('add_meta_boxes', 'skinura_add_meta_boxes');

function skinura_service_meta_cb($post) {
    $price    = get_post_meta($post->ID, '_service_price', true);
    $duration = get_post_meta($post->ID, '_service_duration', true);
    $category = get_post_meta($post->ID, '_service_category', true);
    wp_nonce_field('skinura_service_meta', 'skinura_service_nonce');
    echo '<p><label>Price: <input type="text" class="widefat" name="_service_price" value="' . esc_attr($price) . '" /></label></p>';
    echo '<p><label>Duration: <input type="text" class="widefat" name="_service_duration" value="' . esc_attr($duration) . '" /></label></p>';
    echo '<p><label>Category: <input type="text" class="widefat" name="_service_category" value="' . esc_attr($category) . '" /></label></p>';
}

function skinura_team_meta_cb($post) {
    $role    = get_post_meta($post->ID, '_team_role', true);
    $twitter = get_post_meta($post->ID, '_team_twitter', true);
    $insta   = get_post_meta($post->ID, '_team_instagram', true);
    wp_nonce_field('skinura_team_meta', 'skinura_team_nonce');
    echo '<p><label>Role/Position: <input type="text" class="widefat" name="_team_role" value="' . esc_attr($role) . '" /></label></p>';
    echo '<p><label>Twitter URL: <input type="text" class="widefat" name="_team_twitter" value="' . esc_attr($twitter) . '" /></label></p>';
    echo '<p><label>Instagram URL: <input type="text" class="widefat" name="_team_instagram" value="' . esc_attr($insta) . '" /></label></p>';
}

function skinura_save_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['skinura_service_nonce']) && wp_verify_nonce(wp_unslash($_POST['skinura_service_nonce']), 'skinura_service_meta')) {
        foreach (['_service_price','_service_duration','_service_category'] as $key) {
            if (isset($_POST[$key])) update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }

    if (isset($_POST['skinura_team_nonce']) && wp_verify_nonce(wp_unslash($_POST['skinura_team_nonce']), 'skinura_team_meta')) {
        foreach (['_team_role','_team_twitter','_team_instagram'] as $key) {
            if (!isset($_POST[$key])) continue;
            $value = '_team_role' === $key
                ? sanitize_text_field(wp_unslash($_POST[$key]))
                : esc_url_raw(wp_unslash($_POST[$key]));
            update_post_meta($post_id, $key, $value);
        }
    }
}
add_action('save_post', 'skinura_save_meta');

/* ── WooCommerce: remove default wrappers ── */
add_action('after_setup_theme', function() {
    if (!class_exists('WooCommerce')) return;
    remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
    remove_action('woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10);
});

/* ── WooCommerce Blocks removed wc-cart-fragments — re-enqueue it manually ── */
add_action('wp_enqueue_scripts', function() {
    if (!class_exists('WooCommerce')) return;
    // WooCommerce registers the script + localization but doesn't enqueue it in Blocks mode
    wp_enqueue_script('wc-cart-fragments');

}, 20);

/* ── Cart page: update header count via AJAX after item removed ── */
add_action('wp_footer', function() {
    if (!function_exists('is_cart') || !is_cart()) return;
    ?>
    <script>
    (function() {
        var cartTable = document.querySelector('.woocommerce-cart-form__contents');
        if (!cartTable) return;

        var updating = false;

        function updateCartCount() {
            if (updating) return;
            updating = true;
            fetch('/?wc-ajax=get_refreshed_fragments')
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data && data.fragments && data.fragments['span.header-quantity']) {
                        var tmp = document.createElement('div');
                        tmp.innerHTML = data.fragments['span.header-quantity'];
                        var el = document.querySelector('span.header-quantity');
                        if (el) el.textContent = tmp.querySelector('span.header-quantity').textContent;
                    }
                })
                .finally(function() { updating = false; });
        }

        // Watch the cart table — fires when cart.js removes a row from DOM
        var observer = new MutationObserver(function() {
            updateCartCount();
        });
        observer.observe(cartTable, { childList: true, subtree: true });
    })();
    </script>
    <?php
}, 99);

/* ── WooCommerce: update cart count via fragments ── */
add_filter('woocommerce_add_to_cart_fragments', function($fragments) {
    $count = absint(WC()->cart->get_cart_contents_count());
    $fragments['span.header-quantity'] = '<span class="header-quantity">' . $count . '</span>';
    return $fragments;
});


/* ── Newsletter subscription AJAX handler ── */
add_action('wp_ajax_skinura_newsletter_subscribe',        'skinura_newsletter_subscribe');
add_action('wp_ajax_nopriv_skinura_newsletter_subscribe', 'skinura_newsletter_subscribe');

function skinura_newsletter_subscribe() {
    check_ajax_referer('skinura_newsletter', 'newsletter_nonce');

    $secret_key = SKINURA_RECAPTCHA_SECRET_KEY;
    if ($secret_key) {
        $token = sanitize_text_field(wp_unslash($_POST['recaptcha_token'] ?? ''));
        if (!$token) {
            wp_send_json_error(esc_html__('reCAPTCHA verification failed. Please try again.', 'skinura'));
        }
        $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', [
            'body' => [
                'secret'   => $secret_key,
                'response' => $token,
                'remoteip' => sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'] ?? '')),
            ],
        ]);
        if (is_wp_error($response)) {
            wp_send_json_error(esc_html__('Could not verify reCAPTCHA. Please try again.', 'skinura'));
        }
        $result = json_decode(wp_remote_retrieve_body($response), true);
        if (!empty($result['success']) && isset($result['score']) && $result['score'] < 0.5) {
            wp_send_json_error(esc_html__('reCAPTCHA score too low. Please try again.', 'skinura'));
        }
    }

    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) {
        wp_send_json_error(esc_html__('Please enter a valid email address.', 'skinura'));
    }

    $subscribers = get_option('skinura_newsletter_subscribers', []);
    if (in_array($email, $subscribers, true)) {
        wp_send_json_error(esc_html__('This email is already subscribed.', 'skinura'));
    }

    $subscribers[] = $email;
    update_option('skinura_newsletter_subscribers', $subscribers);

    wp_mail(
        get_option('admin_email'),
        sprintf(esc_html__('New Newsletter Subscriber: %s', 'skinura'), $email),
        sprintf(esc_html__('%s has subscribed to your newsletter.', 'skinura'), $email)
    );

    wp_send_json_success(esc_html__('Thank you for subscribing!', 'skinura'));
}

/* ── reCAPTCHA v3 keys — replace with your actual keys from google.com/recaptcha/admin ── */
define('SKINURA_RECAPTCHA_SITE_KEY',   '6LdlGKEsAAAAACcVAgRHDBgpxdnErvrQWqxrX0rA');
define('SKINURA_RECAPTCHA_SECRET_KEY', '6LdlGKEsAAAAADNsytlEG2T-Kym77jKqlOioyRBc');

/* ── reCAPTCHA v3: enqueue on all pages (contact form + footer newsletter) ── */
add_action('wp_enqueue_scripts', function() {
    $site_key = SKINURA_RECAPTCHA_SITE_KEY;
    if (!$site_key) return;
    wp_enqueue_script(
        'google-recaptcha',
        'https://www.google.com/recaptcha/api.js?render=' . esc_attr($site_key),
        [],
        null,
        true
    );
});

/* ── Newsletter Admin Page ── */
add_action('admin_menu', function() {
    add_menu_page(
        __('Newsletter Subscribers', 'skinura'),
        __('Newsletter', 'skinura'),
        'manage_options',
        'skinura-newsletter',
        'skinura_newsletter_admin_page',
        'dashicons-email-alt',
        30
    );
});

function skinura_newsletter_admin_page() {
    if (!current_user_can('manage_options')) return;

    // Handle delete single
    if (isset($_GET['delete_email']) && check_admin_referer('skinura_delete_subscriber')) {
        $email = sanitize_email(wp_unslash($_GET['delete_email']));
        $subscribers = get_option('skinura_newsletter_subscribers', []);
        $subscribers = array_values(array_filter($subscribers, fn($e) => $e !== $email));
        update_option('skinura_newsletter_subscribers', $subscribers);
        echo '<div class="notice notice-success"><p>' . esc_html__('Subscriber removed.', 'skinura') . '</p></div>';
    }

    // Handle CSV export
    if (isset($_GET['export_csv']) && check_admin_referer('skinura_export_csv')) {
        $subscribers = get_option('skinura_newsletter_subscribers', []);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=newsletter-subscribers-' . date('Y-m-d') . '.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Email', 'Exported At']);
        foreach ($subscribers as $email) {
            fputcsv($out, [$email, date('Y-m-d H:i:s')]);
        }
        fclose($out);
        exit;
    }

    $subscribers = get_option('skinura_newsletter_subscribers', []);
    $count = count($subscribers);
    $export_url = wp_nonce_url(admin_url('admin.php?page=skinura-newsletter&export_csv=1'), 'skinura_export_csv');
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Newsletter Subscribers', 'skinura'); ?> <span class="title-count">(<?php echo esc_html($count); ?>)</span></h1>
        <p>
            <a href="<?php echo esc_url($export_url); ?>" class="button button-primary">
                <?php esc_html_e('Export CSV', 'skinura'); ?>
            </a>
        </p>
        <?php if ($count === 0) : ?>
        <p><?php esc_html_e('No subscribers yet.', 'skinura'); ?></p>
        <?php else : ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php esc_html_e('#', 'skinura'); ?></th>
                    <th><?php esc_html_e('Email', 'skinura'); ?></th>
                    <th><?php esc_html_e('Actions', 'skinura'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subscribers as $i => $email) :
                    $delete_url = wp_nonce_url(
                        admin_url('admin.php?page=skinura-newsletter&delete_email=' . rawurlencode($email)),
                        'skinura_delete_subscriber'
                    );
                ?>
                <tr>
                    <td><?php echo esc_html($i + 1); ?></td>
                    <td><?php echo esc_html($email); ?></td>
                    <td>
                        <a href="<?php echo esc_url($delete_url); ?>" class="button button-small"
                            onclick="return confirm('<?php esc_attr_e('Remove this subscriber?', 'skinura'); ?>')">
                            <?php esc_html_e('Remove', 'skinura'); ?>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php
}

/* ── Booking submissions ── */
function skinura_create_bookings_table() {
    global $wpdb;
    $table   = $wpdb->prefix . 'skinura_bookings';
    $charset = $wpdb->get_charset_collate();
    $sql     = "CREATE TABLE {$table} (
        id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name       VARCHAR(100)    NOT NULL DEFAULT '',
        email      VARCHAR(100)    NOT NULL DEFAULT '',
        phone      VARCHAR(30)     NOT NULL DEFAULT '',
        service    VARCHAR(150)    NOT NULL DEFAULT '',
        schedule   DATE            DEFAULT NULL,
        message    TEXT,
        status     VARCHAR(20)     NOT NULL DEFAULT 'new',
        ip_address VARCHAR(45)     NOT NULL DEFAULT '',
        created_at DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) {$charset};";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
add_action( 'after_switch_theme', 'skinura_create_bookings_table' );

// Run dbDelta on first install and on schema version bumps
add_action( 'init', function () {
    if ( get_option( 'skinura_db_version' ) !== '1.0' ) {
        skinura_create_bookings_table();
        update_option( 'skinura_db_version', '1.0' );
    }
} );

/* ── Booking form AJAX handler ── */
add_action( 'wp_ajax_skinura_booking_submit',        'skinura_booking_submit' );
add_action( 'wp_ajax_nopriv_skinura_booking_submit', 'skinura_booking_submit' );

function skinura_log( $msg ) {
    error_log( '[Skinura] ' . $msg );
}

function skinura_booking_submit() {
    skinura_log( 'booking_submit called — nonce check start' );

    check_ajax_referer( 'skinura_booking', 'booking_nonce' );

    skinura_log( 'nonce OK' );

    // reCAPTCHA V3 — only enforce on production (when WP_DEBUG is off)
    $secret = SKINURA_RECAPTCHA_SECRET_KEY;
    if ( $secret && ! ( defined('WP_DEBUG') && WP_DEBUG ) ) {
        $token = sanitize_text_field( wp_unslash( $_POST['recaptcha_token'] ?? '' ) );
        if ( $token ) {
            $rc_resp = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', [
                'body' => [
                    'secret'   => $secret,
                    'response' => $token,
                    'remoteip' => sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
                ],
            ] );
            if ( ! is_wp_error( $rc_resp ) ) {
                $rc = json_decode( wp_remote_retrieve_body( $rc_resp ), true );
                skinura_log( 'reCAPTCHA result: ' . wp_json_encode( $rc ) );
                if ( empty( $rc['success'] ) || ( $rc['score'] ?? 0 ) < 0.5 ) {
                    skinura_log( 'reCAPTCHA failed — score too low' );
                    wp_send_json_error( __( 'reCAPTCHA score too low. Please try again.', 'skinura' ) );
                }
            }
        }
    }

    // Sanitise
    $name    = sanitize_text_field( wp_unslash( $_POST['booking_name'] ?? '' ) );
    $email   = sanitize_email(      wp_unslash( $_POST['email']        ?? '' ) );
    $phone   = sanitize_text_field( wp_unslash( $_POST['phone']        ?? '' ) );
    $service = sanitize_text_field( wp_unslash( $_POST['services']     ?? '' ) );
    $sched   = sanitize_text_field( wp_unslash( $_POST['schedule']     ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['message']  ?? '' ) );

    skinura_log( sprintf( 'fields — name="%s" email="%s" phone="%s" service="%s" schedule="%s"',
        $name, $email, $phone, $service, $sched ) );

    if ( ! $name || ! $email ) {
        skinura_log( 'validation failed — name or email empty' );
        wp_send_json_error( __( 'Name and email are required.', 'skinura' ) );
    }
    if ( ! is_email( $email ) ) {
        skinura_log( 'validation failed — invalid email: ' . $email );
        wp_send_json_error( __( 'Please enter a valid email address.', 'skinura' ) );
    }

    // Validate date
    $schedule_date = null;
    if ( $sched ) {
        $d = \DateTime::createFromFormat( 'Y-m-d', $sched );
        if ( $d && $d->format( 'Y-m-d' ) === $sched ) {
            $schedule_date = $sched;
        } else {
            skinura_log( 'invalid date format: ' . $sched );
        }
    }

    // Insert
    global $wpdb;
    $table    = $wpdb->prefix . 'skinura_bookings';
    $inserted = $wpdb->insert(
        $table,
        [
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'service'    => $service,
            'schedule'   => $schedule_date,
            'message'    => $message,
            'status'     => 'new',
            'ip_address' => sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
            'created_at' => current_time( 'mysql' ),
        ],
        [ '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' ]
    );

    if ( ! $inserted ) {
        skinura_log( 'DB insert failed — last error: ' . $wpdb->last_error );
        wp_send_json_error( __( 'Could not save your booking. Please try again.', 'skinura' ) );
    }

    skinura_log( 'DB insert OK — id=' . $wpdb->insert_id );

    // Admin email
    $admin_email = get_option( 'admin_email' );
    $subject     = sprintf( 'New Booking Request from %s', $name );
    $body        = sprintf(
        "New booking submission:\n\nName: %s\nEmail: %s\nPhone: %s\nService: %s\nSchedule: %s\n\nMessage:\n%s\n\nManage bookings: %s",
        $name, $email, $phone, $service,
        $schedule_date ?: 'Not specified',
        $message,
        admin_url( 'admin.php?page=skinura-bookings' )
    );
    wp_mail( $admin_email, $subject, $body, [ "Reply-To: {$email}" ] );

    wp_send_json_success( __( 'Thank you! We will contact you soon.', 'skinura' ) );
}

/* ── Bookings admin menu ── */
add_action( 'admin_menu', function () {
    global $wpdb;
    $table     = $wpdb->prefix . 'skinura_bookings';
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    $new_count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table} WHERE status = 'new'" );
    $bubble    = $new_count
        ? ' <span class="awaiting-mod update-plugins">' . $new_count . '</span>'
        : '';

    add_menu_page(
        __( 'Bookings', 'skinura' ),
        __( 'Bookings', 'skinura' ) . $bubble,
        'manage_options',
        'skinura-bookings',
        'skinura_bookings_admin_page',
        'dashicons-calendar-alt',
        25
    );
} );

function skinura_bookings_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    global $wpdb;
    $table = $wpdb->prefix . 'skinura_bookings';

    /* ── Single row actions ── */
    if ( isset( $_GET['booking_action'], $_GET['id'] ) ) {
        check_admin_referer( 'skinura_booking_action' );
        $id     = absint( $_GET['id'] );
        $action = sanitize_key( $_GET['booking_action'] );
        if ( $action === 'delete' ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            $wpdb->delete( $table, [ 'id' => $id ], [ '%d' ] );
        } elseif ( in_array( $action, [ 'read', 'archived' ], true ) ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            $wpdb->update( $table, [ 'status' => $action ], [ 'id' => $id ], [ '%s' ], [ '%d' ] );
        }
        wp_safe_redirect( admin_url( 'admin.php?page=skinura-bookings' ) );
        exit;
    }

    /* ── Bulk delete ── */
    if (
        isset( $_POST['bulk_action'] ) &&
        sanitize_key( wp_unslash( $_POST['bulk_action'] ) ) === 'delete' &&
        ! empty( $_POST['booking_ids'] )
    ) {
        check_admin_referer( 'skinura_bulk_action' );
        foreach ( array_map( 'absint', (array) $_POST['booking_ids'] ) as $id ) {
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery
            $wpdb->delete( $table, [ 'id' => $id ], [ '%d' ] );
        }
        wp_safe_redirect( admin_url( 'admin.php?page=skinura-bookings' ) );
        exit;
    }

    /* ── CSV export ── */
    if ( isset( $_GET['export_csv'] ) ) {
        check_admin_referer( 'skinura_export_bookings' );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        $rows = $wpdb->get_results(
            "SELECT id, name, email, phone, service, schedule, message, status, ip_address, created_at FROM {$table} ORDER BY created_at DESC",
            ARRAY_A
        );
        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=bookings-' . gmdate( 'Y-m-d' ) . '.csv' );
        $out = fopen( 'php://output', 'w' );
        fputcsv( $out, [ 'ID', 'Name', 'Email', 'Phone', 'Service', 'Schedule', 'Message', 'Status', 'IP', 'Date' ] );
        foreach ( $rows as $row ) {
            fputcsv( $out, [
                $row['id'], $row['name'], $row['email'], $row['phone'],
                $row['service'], $row['schedule'], $row['message'],
                $row['status'], $row['ip_address'], $row['created_at'],
            ] );
        }
        fclose( $out );
        exit;
    }

    /* ── Filter + fetch ── */
    $status_filter = '';
    if ( isset( $_GET['status'] ) && in_array( $_GET['status'], [ 'new', 'read', 'archived' ], true ) ) {
        $status_filter = sanitize_key( $_GET['status'] );
    }
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    $rows = $status_filter
        ? $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE status = %s ORDER BY created_at DESC", $status_filter ), ARRAY_A )
        : $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A ); // phpcs:ignore

    $counts = [];
    foreach ( [ 'new', 'read', 'archived' ] as $s ) {
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        $counts[ $s ] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $s ) );
    }
    $total = array_sum( $counts );

    $export_url = wp_nonce_url( admin_url( 'admin.php?page=skinura-bookings&export_csv=1' ), 'skinura_export_bookings' );

    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Booking Submissions', 'skinura' ); ?></h1>
        <p>
            <a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary">
                <?php esc_html_e( 'Export CSV', 'skinura' ); ?>
            </a>
        </p>

        <ul class="subsubsub">
            <?php
            $filters = [
                ''         => __( 'All', 'skinura' ),
                'new'      => __( 'New', 'skinura' ),
                'read'     => __( 'Read', 'skinura' ),
                'archived' => __( 'Archived', 'skinura' ),
            ];
            $last = array_key_last( $filters );
            foreach ( $filters as $key => $label ) :
                $count   = $key ? $counts[ $key ] : $total;
                $url     = $key
                    ? admin_url( 'admin.php?page=skinura-bookings&status=' . $key )
                    : admin_url( 'admin.php?page=skinura-bookings' );
                $current_class = ( $status_filter === $key ) ? 'current' : '';
                echo '<li><a href="' . esc_url( $url ) . '" class="' . esc_attr( $current_class ) . '">'
                    . esc_html( $label ) . ' <span class="count">(' . esc_html( $count ) . ')</span></a>'
                    . ( $key !== $last ? ' | ' : '' ) . '</li>';
            endforeach;
            ?>
        </ul>

        <?php if ( empty( $rows ) ) : ?>
            <p><?php esc_html_e( 'No bookings found.', 'skinura' ); ?></p>
        <?php else : ?>
        <form method="post">
            <?php wp_nonce_field( 'skinura_bulk_action' ); ?>
            <div class="tablenav top">
                <div class="alignleft actions bulkactions">
                    <select name="bulk_action">
                        <option value=""><?php esc_html_e( 'Bulk Actions', 'skinura' ); ?></option>
                        <option value="delete"><?php esc_html_e( 'Delete', 'skinura' ); ?></option>
                    </select>
                    <input type="submit" class="button action" value="<?php esc_attr_e( 'Apply', 'skinura' ); ?>">
                </div>
            </div>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <td class="manage-column check-column">
                            <input type="checkbox" id="cb-select-all">
                        </td>
                        <th><?php esc_html_e( '#', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Name', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Email', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Phone', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Service', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Schedule', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Message', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Date', 'skinura' ); ?></th>
                        <th><?php esc_html_e( 'Actions', 'skinura' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $rows as $row ) :
                        $base        = admin_url( 'admin.php?page=skinura-bookings&id=' . absint( $row['id'] ) );
                        $url_read    = wp_nonce_url( $base . '&booking_action=read',     'skinura_booking_action' );
                        $url_archive = wp_nonce_url( $base . '&booking_action=archived', 'skinura_booking_action' );
                        $url_delete  = wp_nonce_url( $base . '&booking_action=delete',   'skinura_booking_action' );
                        $bold        = $row['status'] === 'new' ? 'style="font-weight:600;"' : '';
                    ?>
                    <tr <?php echo $bold; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
                        <th scope="row" class="check-column">
                            <input type="checkbox" name="booking_ids[]" value="<?php echo absint( $row['id'] ); ?>">
                        </th>
                        <td><?php echo absint( $row['id'] ); ?></td>
                        <td><?php echo esc_html( $row['name'] ); ?></td>
                        <td><a href="mailto:<?php echo esc_attr( $row['email'] ); ?>"><?php echo esc_html( $row['email'] ); ?></a></td>
                        <td><?php echo esc_html( $row['phone'] ); ?></td>
                        <td><?php echo esc_html( $row['service'] ); ?></td>
                        <td><?php echo esc_html( $row['schedule'] ?: '—' ); ?></td>
                        <td><?php echo esc_html( wp_trim_words( $row['message'], 12 ) ); ?></td>
                        <td><?php echo esc_html( ucfirst( $row['status'] ) ); ?></td>
                        <td><?php echo esc_html( $row['created_at'] ); ?></td>
                        <td>
                            <?php if ( $row['status'] !== 'read' ) : ?>
                            <a href="<?php echo esc_url( $url_read ); ?>" class="button button-small">
                                <?php esc_html_e( 'Mark Read', 'skinura' ); ?>
                            </a>
                            <?php endif; ?>
                            <?php if ( $row['status'] !== 'archived' ) : ?>
                            <a href="<?php echo esc_url( $url_archive ); ?>" class="button button-small">
                                <?php esc_html_e( 'Archive', 'skinura' ); ?>
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $url_delete ); ?>" class="button button-small"
                                onclick="return confirm('<?php esc_attr_e( 'Delete this booking?', 'skinura' ); ?>')">
                                <?php esc_html_e( 'Delete', 'skinura' ); ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </form>
        <script>
        document.getElementById('cb-select-all').addEventListener('change', function() {
            document.querySelectorAll('input[name="booking_ids[]"]').forEach(function(cb) {
                cb.checked = document.getElementById('cb-select-all').checked;
            });
        });
        </script>
        <?php endif; ?>
    </div>
    <?php
}

/* ── Debug Log viewer ── */
add_action( 'admin_menu', function () {
    add_submenu_page(
        'skinura-bookings',
        __( 'Debug Log', 'skinura' ),
        __( 'Debug Log', 'skinura' ),
        'manage_options',
        'skinura-debug-log',
        'skinura_debug_log_page'
    );
} );

function skinura_debug_log_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $log_file = WP_CONTENT_DIR . '/debug.log';

    // Handle clear log
    if ( isset( $_POST['clear_log'] ) && check_admin_referer( 'skinura_clear_log' ) ) {
        file_put_contents( $log_file, '' );
        echo '<div class="notice notice-success"><p>Log đã được xóa.</p></div>';
    }

    // Handle download
    if ( isset( $_GET['download_log'] ) && check_admin_referer( 'skinura_download_log' ) ) {
        header( 'Content-Type: text/plain; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=debug-' . gmdate( 'Y-m-d' ) . '.log' );
        readfile( $log_file );
        exit;
    }

    $lines      = [];
    $file_size  = 0;
    $exists     = file_exists( $log_file );

    if ( $exists ) {
        $file_size = filesize( $log_file );
        // Đọc 200 dòng cuối để tránh quá tải
        $all_lines = file( $log_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
        $lines     = array_slice( $all_lines, -200 );
        $lines     = array_reverse( $lines ); // mới nhất lên trên
    }

    $download_url = wp_nonce_url( admin_url( 'admin.php?page=skinura-debug-log&download_log=1' ), 'skinura_download_log' );
    ?>
    <div class="wrap">
        <h1>Debug Log</h1>

        <p>
            File: <code><?php echo esc_html( $log_file ); ?></code>
            &nbsp;|&nbsp;
            Size: <strong><?php echo esc_html( $exists ? number_format( $file_size / 1024, 1 ) . ' KB' : '—' ); ?></strong>
            &nbsp;|&nbsp;
            <?php if ( $exists ) : ?>
                <a href="<?php echo esc_url( $download_url ); ?>" class="button button-small">Download</a>
            <?php endif; ?>
        </p>

        <form method="post" style="display:inline;">
            <?php wp_nonce_field( 'skinura_clear_log' ); ?>
            <button name="clear_log" class="button button-small"
                onclick="return confirm('Xóa toàn bộ log?')">Clear Log</button>
        </form>

        <hr>

        <?php if ( ! $exists || empty( $lines ) ) : ?>
            <p>Chưa có log nào. Submit form để tạo log.</p>
        <?php else : ?>
            <p style="color:#666;font-size:12px;">Hiển thị <?php echo count( $lines ); ?> dòng cuối (mới nhất lên trên).</p>
            <div style="background:#1e1e1e;color:#d4d4d4;padding:16px;border-radius:4px;font-family:monospace;font-size:12px;line-height:1.6;max-height:600px;overflow-y:auto;">
                <?php foreach ( $lines as $line ) :
                    // Màu theo loại log
                    if ( str_contains( $line, '[Skinura]' ) ) {
                        $color = str_contains( $line, 'failed' ) || str_contains( $line, 'error' ) ? '#f48771' : '#4ec9b0';
                    } elseif ( str_contains( $line, 'PHP Fatal' ) || str_contains( $line, 'PHP Error' ) ) {
                        $color = '#f48771';
                    } elseif ( str_contains( $line, 'PHP Warning' ) || str_contains( $line, 'PHP Notice' ) ) {
                        $color = '#dcdcaa';
                    } else {
                        $color = '#d4d4d4';
                    }
                    ?>
                    <div style="color:<?php echo esc_attr( $color ); ?>;border-bottom:1px solid #2d2d2d;padding:2px 0;"><?php echo esc_html( $line ); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
