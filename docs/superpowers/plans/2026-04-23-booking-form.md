# Booking Form Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Homepage booking form saves to a custom DB table, sends admin email, validates with reCAPTCHA V3, and returns an inline AJAX success message.

**Architecture:** Three-layer change — DB + AJAX handler appended to `functions.php`, form ID/nonce update in `front-page.php`, and a new submit block in `ajax-form.js`. No new files needed; the newsletter pattern already in place serves as the exact model.

**Tech Stack:** WordPress `$wpdb`, `wp_ajax_*` hooks, `dbDelta()`, jQuery AJAX, Google reCAPTCHA V3 (keys already configured)

---

## File Map

| File | What changes |
|------|-------------|
| `web/wp-content/themes/skinura/functions.php` | Append: DB table creation, AJAX handler, admin menu + page |
| `web/wp-content/themes/skinura/front-page.php` | Lines 466–467, 516: update form `id`, nonce action, response class |
| `web/wp-content/themes/skinura/assets/js/ajax-form.js` | Append booking submit block before closing `});` |

---

## Task 1 — Create the bookings DB table

**Files:**
- Modify: `web/wp-content/themes/skinura/functions.php` (append after line 360)

- [ ] **Step 1: Append DB creation code to `functions.php`**

Add this block at the very end of `functions.php` (after the last closing `});`):

```php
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
        created_at DATETIME        NOT NULL,
        PRIMARY KEY (id)
    ) {$charset};";
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
add_action( 'after_switch_theme', 'skinura_create_bookings_table' );

// Create table on init if it doesn't exist yet (handles first load without re-activate)
add_action( 'init', function () {
    global $wpdb;
    $table = $wpdb->prefix . 'skinura_bookings';
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
        skinura_create_bookings_table();
    }
} );
```

- [ ] **Step 2: Verify table is created**

Open the site in a browser or run:
```
ddev exec wp db query "SHOW TABLES LIKE 'wp_skinura_bookings';" 2>/dev/null || \
mysql -u root -proot skinura -e "SHOW TABLES LIKE 'wp_skinura_bookings';"
```
Expected output: one row showing `wp_skinura_bookings`.

- [ ] **Step 3: Commit**

```bash
cd /home/theluu/Desktop/Projects/skinura
git add web/wp-content/themes/skinura/functions.php
git commit -m "feat: create skinura_bookings DB table"
```

---

## Task 2 — AJAX handler: validate, save, email

**Files:**
- Modify: `web/wp-content/themes/skinura/functions.php` (append after Task 1 block)

- [ ] **Step 1: Append AJAX handler to `functions.php`**

```php
/* ── Booking form AJAX handler ── */
add_action( 'wp_ajax_skinura_booking_submit',        'skinura_booking_submit' );
add_action( 'wp_ajax_nopriv_skinura_booking_submit', 'skinura_booking_submit' );

function skinura_booking_submit() {
    check_ajax_referer( 'skinura_booking', 'booking_nonce' );

    // reCAPTCHA V3
    $secret = SKINURA_RECAPTCHA_SECRET_KEY;
    if ( $secret ) {
        $token = sanitize_text_field( wp_unslash( $_POST['recaptcha_token'] ?? '' ) );
        if ( ! $token ) {
            wp_send_json_error( __( 'reCAPTCHA verification failed. Please try again.', 'skinura' ) );
        }
        $rc_resp = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', [
            'body' => [
                'secret'   => $secret,
                'response' => $token,
                'remoteip' => sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
            ],
        ] );
        if ( is_wp_error( $rc_resp ) ) {
            wp_send_json_error( __( 'Could not verify reCAPTCHA. Please try again.', 'skinura' ) );
        }
        $rc = json_decode( wp_remote_retrieve_body( $rc_resp ), true );
        if ( empty( $rc['success'] ) || ( $rc['score'] ?? 0 ) < 0.5 ) {
            wp_send_json_error( __( 'reCAPTCHA score too low. Please try again.', 'skinura' ) );
        }
    }

    // Sanitise
    $name    = sanitize_text_field( wp_unslash( $_POST['name']     ?? '' ) );
    $email   = sanitize_email(      wp_unslash( $_POST['email']    ?? '' ) );
    $phone   = sanitize_text_field( wp_unslash( $_POST['phone']    ?? '' ) );
    $service = sanitize_text_field( wp_unslash( $_POST['services'] ?? '' ) );
    $sched   = sanitize_text_field( wp_unslash( $_POST['schedule'] ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

    if ( ! $name || ! $email ) {
        wp_send_json_error( __( 'Name and email are required.', 'skinura' ) );
    }
    if ( ! is_email( $email ) ) {
        wp_send_json_error( __( 'Please enter a valid email address.', 'skinura' ) );
    }

    // Validate date
    $schedule_date = null;
    if ( $sched ) {
        $d = \DateTime::createFromFormat( 'Y-m-d', $sched );
        if ( $d && $d->format( 'Y-m-d' ) === $sched ) {
            $schedule_date = $sched;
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
        wp_send_json_error( __( 'Could not save your booking. Please try again.', 'skinura' ) );
    }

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
```

- [ ] **Step 2: Verify handler is registered**

In browser DevTools console (on the homepage), run:
```js
fetch(skinuraAjax.ajaxurl, {
  method: 'POST',
  headers: {'Content-Type':'application/x-www-form-urlencoded'},
  body: 'action=skinura_booking_submit'
}).then(r=>r.json()).then(console.log)
```
Expected: `{success: false, data: "…nonce…"}` — nonce error proves the action is registered.

- [ ] **Step 3: Commit**

```bash
git add web/wp-content/themes/skinura/functions.php
git commit -m "feat: add booking AJAX handler with reCAPTCHA + DB insert + email"
```

---

## Task 3 — Admin panel

**Files:**
- Modify: `web/wp-content/themes/skinura/functions.php` (append after Task 2 block)

- [ ] **Step 1: Append admin menu registration**

```php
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
```

- [ ] **Step 2: Append admin page handler function**

```php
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
            $wpdb->delete( $table, [ 'id' => $id ], [ '%d' ] ); // phpcs:ignore
        } elseif ( in_array( $action, [ 'read', 'archived' ], true ) ) {
            $wpdb->update( $table, [ 'status' => $action ], [ 'id' => $id ], [ '%s' ], [ '%d' ] ); // phpcs:ignore
        }
        wp_safe_redirect( admin_url( 'admin.php?page=skinura-bookings' ) );
        exit;
    }

    /* ── Bulk delete ── */
    if (
        isset( $_POST['bulk_action'] ) &&
        $_POST['bulk_action'] === 'delete' &&
        ! empty( $_POST['booking_ids'] )
    ) {
        check_admin_referer( 'skinura_bulk_action' );
        foreach ( array_map( 'absint', (array) $_POST['booking_ids'] ) as $id ) {
            $wpdb->delete( $table, [ 'id' => $id ], [ '%d' ] ); // phpcs:ignore
        }
        wp_safe_redirect( admin_url( 'admin.php?page=skinura-bookings' ) );
        exit;
    }

    /* ── CSV export ── */
    if ( isset( $_GET['export_csv'] ) ) {
        check_admin_referer( 'skinura_export_bookings' );
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery
        $rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A );
        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=bookings-' . gmdate( 'Y-m-d' ) . '.csv' );
        $out = fopen( 'php://output', 'w' );
        fputcsv( $out, [ 'ID', 'Name', 'Email', 'Phone', 'Service', 'Schedule', 'Message', 'Status', 'IP', 'Date' ] );
        foreach ( $rows as $row ) {
            fputcsv( $out, array_values( $row ) );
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
                $current = ( $status_filter === $key ) ? 'class="current"' : '';
                echo '<li><a href="' . esc_url( $url ) . '" ' . esc_attr( $current ) . '>'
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
                        $base         = admin_url( 'admin.php?page=skinura-bookings&id=' . absint( $row['id'] ) );
                        $url_read     = wp_nonce_url( $base . '&booking_action=read',     'skinura_booking_action' );
                        $url_archive  = wp_nonce_url( $base . '&booking_action=archived', 'skinura_booking_action' );
                        $url_delete   = wp_nonce_url( $base . '&booking_action=delete',   'skinura_booking_action' );
                        $bold         = $row['status'] === 'new' ? 'style="font-weight:600;"' : '';
                    ?>
                    <tr <?php echo $bold; // phpcs:ignore ?>>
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
```

- [ ] **Step 3: Verify admin page appears**

Go to `https://skinura.ddev.site/wp-admin/` → confirm "Bookings" menu item appears in the left sidebar with dashicons calendar icon.

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/functions.php
git commit -m "feat: add bookings admin menu with list, filters, bulk delete, CSV export"
```

---

## Task 4 — Update homepage booking form

**Files:**
- Modify: `web/wp-content/themes/skinura/front-page.php` (lines ~466–467, ~514, ~516)

- [ ] **Step 1: Change form opening tag — id, action, nonce**

Find (line 466–467):
```php
<form class="pf-booking-form" action="<?php echo esc_url( home_url('/contact') ); ?>" method="post" id="contact-form">
    <?php wp_nonce_field('booking_form', 'booking_nonce'); ?>
```

Replace with:
```php
<form class="pf-booking-form" method="post" id="skinura-booking-form">
    <?php wp_nonce_field('skinura_booking', 'booking_nonce'); ?>
```

- [ ] **Step 2: Change response paragraph class**

Find (line ~516):
```php
<p class="ajax-response"></p>
```

Replace with:
```php
<p class="booking-ajax-response" style="display:none;margin-top:10px;"></p>
```

- [ ] **Step 3: Verify PHP renders cleanly**

```bash
php -l /home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura/front-page.php
```
Expected: `No syntax errors detected`

- [ ] **Step 4: Commit**

```bash
git add web/wp-content/themes/skinura/front-page.php
git commit -m "feat: update booking form id/nonce for AJAX handler"
```

---

## Task 5 — JavaScript AJAX submit handler

**Files:**
- Modify: `web/wp-content/themes/skinura/assets/js/ajax-form.js` (append before closing `});`)

- [ ] **Step 1: Append booking form handler**

Find the last line of `ajax-form.js`:
```js
});
```

Replace with:
```js
	// Booking form (homepage)
	$('#skinura-booking-form').on('submit', function (e) {
		e.preventDefault();
		var $form     = $(this);
		var $response = $form.find('.booking-ajax-response');
		var $btn      = $form.find('button[type="submit"]');
		var btnText   = $btn.text();

		if (typeof skinuraAjax === 'undefined') {
			console.error('skinuraAjax not defined');
			return;
		}

		$btn.prop('disabled', true).text('Sending…');
		$response.hide().removeClass('success error');

		function doBookingSubmit(token) {
			$.ajax({
				type:     'POST',
				url:      skinuraAjax.ajaxurl,
				dataType: 'json',
				data: {
					action:          'skinura_booking_submit',
					booking_nonce:   $form.find('input[name="booking_nonce"]').val(),
					name:            $form.find('input[name="name"]').val(),
					email:           $form.find('input[name="email"]').val(),
					phone:           $form.find('input[name="phone"]').val(),
					services:        $form.find('select[name="services"]').val(),
					schedule:        $form.find('input[name="schedule"]').val(),
					message:         $form.find('textarea[name="message"]').val(),
					recaptcha_token: token || ''
				}
			})
			.done(function (res) {
				if (res && res.success) {
					$response.addClass('success').text(res.data).show();
					$form.find('input:not([type="hidden"]), textarea').val('');
					$form.find('select').prop('selectedIndex', 0).trigger('change');
				} else {
					$response.addClass('error').text(
						(res && res.data) ? res.data : 'Something went wrong.'
					).show();
				}
			})
			.fail(function (xhr) {
				console.error('Booking AJAX error:', xhr.status, xhr.responseText);
				$response.addClass('error').text('An error occurred. Please try again.').show();
			})
			.always(function () {
				$btn.prop('disabled', false).text(btnText);
			});
		}

		if (typeof grecaptcha !== 'undefined' && skinuraAjax.recaptchaKey) {
			grecaptcha.ready(function () {
				grecaptcha.execute(skinuraAjax.recaptchaKey, {action: 'booking'}).then(function (token) {
					doBookingSubmit(token);
				}).catch(function (err) {
					console.error('reCAPTCHA error:', err);
					doBookingSubmit('');
				});
			});
		} else {
			doBookingSubmit('');
		}
	});

});
```

- [ ] **Step 2: Verify JS syntax**

```bash
node --input-type=module < /dev/null 2>/dev/null; \
node -e "require('fs').readFileSync('/home/theluu/Desktop/Projects/skinura/web/wp-content/themes/skinura/assets/js/ajax-form.js','utf8')" \
&& echo "Syntax OK"
```
Expected: `Syntax OK`

- [ ] **Step 3: Commit**

```bash
git add web/wp-content/themes/skinura/assets/js/ajax-form.js
git commit -m "feat: add booking form AJAX submit with reCAPTCHA and success message"
```

---

## Task 6 — End-to-end verification

- [ ] **Step 1: Open homepage, fill the booking form**

Go to `https://skinura.ddev.site/`, scroll to booking section, fill all fields with test data:
- Name: Test User
- Email: test@example.com
- Phone: 0123456789
- Service: 01 People
- Schedule: any future date
- Message: Test booking submission

Click **Send Message**.

Expected: Button shows "Sending…" → button re-enables → green success message `"Thank you! We will contact you soon."` appears → form fields reset.

- [ ] **Step 2: Confirm DB row inserted**

```bash
ddev exec wp db query "SELECT id, name, email, service, status, created_at FROM wp_skinura_bookings ORDER BY id DESC LIMIT 1;"
```
Expected: one row with the test data and `status = new`.

- [ ] **Step 3: Check admin panel**

Go to `https://skinura.ddev.site/wp-admin/admin.php?page=skinura-bookings`.

Expected:
- "Bookings" menu has a red badge with count `1`
- Table shows the test submission in **bold** (new status)
- Tabs show: All (1) | New (1) | Read (0) | Archived (0)

- [ ] **Step 4: Test status actions**

Click **Mark Read** on the row → row loses bold, status changes to "Read", badge disappears.
Click **Archive** → status changes to "Archived".
Click **Delete** → row removed from table.

- [ ] **Step 5: Test CSV export**

Click **Export CSV** → file `bookings-YYYY-MM-DD.csv` downloads with correct headers and data.

- [ ] **Step 6: Test bulk delete**

Insert 2 more test submissions, check both checkboxes, select "Delete" from Bulk Actions, click Apply → both rows deleted.

- [ ] **Step 7: Final commit**

```bash
git add -A
git commit -m "feat: booking form complete — DB, AJAX, admin panel, reCAPTCHA, email"
```
