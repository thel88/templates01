# Booking Form — Save to DB, Admin Panel, reCAPTCHA V3

**Date:** 2026-04-23  
**Scope:** Homepage booking form (`front-page.php`) — AJAX submit, DB storage, admin management, reCAPTCHA V3, email notification

---

## 1. Database

**Table:** `{wpdb->prefix}skinura_bookings`

| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY | |
| name | VARCHAR(100) NOT NULL | |
| email | VARCHAR(100) NOT NULL | |
| phone | VARCHAR(30) | |
| service | VARCHAR(150) | Selected service name or "01-05 People" option |
| schedule | DATE | |
| message | TEXT | |
| status | ENUM('new','read','archived') DEFAULT 'new' | |
| ip_address | VARCHAR(45) | IPv4/IPv6 |
| created_at | DATETIME DEFAULT CURRENT_TIMESTAMP | |

Created via `dbDelta()` on `after_switch_theme` hook in `functions.php`.

---

## 2. Backend — AJAX Handler

**Action:** `skinura_booking_submit` (public + logged-in: `wp_ajax` + `wp_ajax_nopriv`)

**Flow:**
1. `check_ajax_referer('skinura_booking', 'booking_nonce')` — abort on fail
2. Verify reCAPTCHA V3 token via `https://www.google.com/recaptcha/api/siteverify`
   - Use existing `SKINURA_RECAPTCHA_SECRET_KEY` constant
   - Reject if `score < 0.5`
3. Sanitize all fields: `sanitize_text_field` for text, `sanitize_email` for email, `sanitize_textarea_field` for message, `sanitize_text_field` + `date()` validation for schedule
4. Validate: name and email required, email format check
5. Insert row into `skinura_bookings` via `$wpdb->insert()`
6. Send admin notification email (to `get_option('admin_email')`)
7. `wp_send_json_success()` with success message string

**Email to admin:**
- Subject: `New Booking Request from {name}`
- Body: all fields formatted as plain text
- From: site name / no-reply

---

## 3. Frontend

### Form (`front-page.php`)
- Add `id="skinura-booking-form"` (distinct from `#contact-form` on contact page)
- Add `wp_nonce_field('skinura_booking', 'booking_nonce')`
- Remove `action` attribute (AJAX handles submit)
- Add `<p class="booking-ajax-response"></p>` below submit button

### JavaScript (`assets/js/ajax-form.js` — extend existing file)
Pattern mirrors the existing newsletter block:

```js
$('#skinura-booking-form').on('submit', function(e) {
  e.preventDefault();
  // 1. Disable button
  // 2. grecaptcha.execute(siteKey, {action:'booking'}).then(token => {
  //      POST to skinuraAjax.ajaxurl with all fields + token
  //      On success: show message, reset fields, re-enable button
  //      On fail: show error message, re-enable button
  //    });
});
```

Uses `skinuraAjax.ajaxurl` and `skinuraAjax.recaptchaKey` already localized.

### Success / Error UX
- Success: `.booking-ajax-response` shows green "Thank you! We'll be in touch soon." — fields reset
- Error: `.booking-ajax-response` shows red error text — fields preserved
- Button text changes to "Sending…" during request

---

## 4. Admin Panel

**Menu:** "Bookings" (dashicons-calendar-alt, position 25) added via `admin_menu` hook

**Page features:**

| Feature | Detail |
|---------|--------|
| Status filter tabs | All / New / Read / Archived |
| Sortable table | #, Name, Email, Phone, Service, Schedule, Date, Status, Actions |
| Row actions | Mark as Read, Archive, Delete (with nonce) |
| Bulk delete | Checkbox select + bulk action dropdown |
| Export CSV | Button → downloads `bookings-YYYY-MM-DD.csv` with all visible rows |
| Badge count | "New" status count shown in menu badge |

**Status transitions:**
- All new submissions start as `new`
- Clicking "Mark as Read" → `read`; "Archive" → `archived`
- Delete removes the row permanently

---

## 5. reCAPTCHA V3 Integration

- Keys already defined: `SKINURA_RECAPTCHA_SITE_KEY`, `SKINURA_RECAPTCHA_SECRET_KEY`
- reCAPTCHA script already enqueued globally
- Frontend: call `grecaptcha.execute(key, {action: 'booking'})` before POST
- Backend: verify token, check `success === true` and `score >= 0.5`
- Action name: `"booking"` (visible in reCAPTCHA console)

---

## 6. Files Changed

| File | Change |
|------|--------|
| `functions.php` | Add DB create on theme switch, AJAX handler, admin menu + page, status-change handlers |
| `front-page.php` | Update booking form: add id, nonce, remove action attr |
| `assets/js/ajax-form.js` | Add booking form AJAX block |

No new files created — all changes stay within the existing theme structure.

---

## 7. Security Checklist

- Nonce on every form submit and admin action
- reCAPTCHA V3 score gate (≥ 0.5)
- All user input sanitized before DB insert
- `$wpdb->insert()` with `%s`/`%d` placeholders (no raw SQL)
- Admin page checks `current_user_can('manage_options')` before any action
- `check_admin_referer()` on all admin destructive actions
