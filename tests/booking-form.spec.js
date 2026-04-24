const { test, expect } = require('@playwright/test');

const URL = 'https://skinura.ddev.site/';

async function gotoWithMocks(page) {
    // Mock reCAPTCHA so execute() resolves immediately with a dummy token
    await page.addInitScript(() => {
        window.grecaptcha = {
            ready: (fn) => fn(),
            execute: () => Promise.resolve('test-token'),
        };
    });
    await page.goto(URL);
}

async function prepareForm(page) {
    await page.evaluate(() => {
        // Remove WOW.js visibility:hidden so fields are interactable
        document.querySelectorAll('.wow').forEach(el => {
            el.style.visibility = 'visible';
            el.style.animationName = 'none';
        });
    });
    await page.locator('#skinura-booking-form').scrollIntoViewIfNeeded();
}

async function setService(page, value) {
    // nice-select hides the original <select> — set value via JS
    await page.evaluate((v) => {
        const sel = document.querySelector('select[name="services"]');
        sel.value = v;
        sel.dispatchEvent(new Event('change', { bubbles: true }));
    }, value);
}

async function triggerAjaxSubmit(page) {
    // Trigger jQuery submit to bypass HTML5 required validation
    return page.evaluate(() => {
        return new Promise(resolve => {
            jQuery('#skinura-booking-form').trigger('submit');
            resolve();
        });
    });
}

test.describe('Booking Form', () => {

    test('form exists with all required fields', async ({ page }) => {
        await gotoWithMocks(page);
        await prepareForm(page);
        const form = page.locator('#skinura-booking-form');
        await expect(form).toBeVisible();
        await expect(form.locator('[name="booking_name"]')).toBeVisible();
        await expect(form.locator('[name="email"]')).toBeVisible();
        await expect(form.locator('[name="phone"]')).toBeVisible();
        await expect(form.locator('[name="schedule"]')).toBeVisible();
        await expect(form.locator('[name="message"]')).toBeVisible();
        await expect(form.locator('[name="services"]')).toBeAttached();
        await expect(form.locator('button[type="submit"]')).toBeVisible();
    });

    test('submit success — AJAX returns success, message shown', async ({ page }) => {
        await gotoWithMocks(page);
        await prepareForm(page);
        const form = page.locator('#skinura-booking-form');

        await form.locator('[name="booking_name"]').fill('Nguyen Van Test');
        await form.locator('[name="email"]').fill('playwright@test.com');
        await form.locator('[name="phone"]').fill('0901234567');
        await form.locator('[name="schedule"]').fill('2026-06-15');
        await form.locator('[name="message"]').fill('Playwright test booking');
        await setService(page, '01');

        const [ajaxResponse] = await Promise.all([
            page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
            form.locator('button[type="submit"]').click(),
        ]);

        const json = await ajaxResponse.json();
        expect(json.success).toBe(true);
        await expect(form.locator('.booking-ajax-response')).toBeVisible();
        await expect(form.locator('.booking-ajax-response')).toHaveClass(/success/);
    });

    test('validation — missing name returns server error', async ({ page }) => {
        await gotoWithMocks(page);
        await prepareForm(page);
        const form = page.locator('#skinura-booking-form');

        // Leave name empty, fill everything else
        await form.locator('[name="email"]').fill('test@test.com');
        await form.locator('[name="phone"]').fill('0901234567');
        await form.locator('[name="schedule"]').fill('2026-06-15');
        await form.locator('[name="message"]').fill('Test');
        await setService(page, '01');

        // Bypass HTML5 required validation via jQuery trigger
        const [ajaxResponse] = await Promise.all([
            page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
            triggerAjaxSubmit(page),
        ]);

        const json = await ajaxResponse.json();
        expect(json.success).toBe(false);
        await expect(form.locator('.booking-ajax-response')).toHaveClass(/error/);
    });

    test('validation — invalid email returns server error', async ({ page }) => {
        await gotoWithMocks(page);
        await prepareForm(page);
        const form = page.locator('#skinura-booking-form');

        await form.locator('[name="booking_name"]').fill('Test User');
        await form.locator('[name="email"]').fill('not-an-email');
        await form.locator('[name="phone"]').fill('0901234567');
        await form.locator('[name="schedule"]').fill('2026-06-15');
        await form.locator('[name="message"]').fill('Test');
        await setService(page, '02');

        const [ajaxResponse] = await Promise.all([
            page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
            triggerAjaxSubmit(page),
        ]);

        const json = await ajaxResponse.json();
        expect(json.success).toBe(false);
        await expect(form.locator('.booking-ajax-response')).toHaveClass(/error/);
    });

    test('button re-enabled after submit', async ({ page }) => {
        await gotoWithMocks(page);
        await prepareForm(page);
        const form = page.locator('#skinura-booking-form');
        const btn = form.locator('button[type="submit"]');

        await form.locator('[name="booking_name"]').fill('Test');
        await form.locator('[name="email"]').fill('test@test.com');
        await form.locator('[name="phone"]').fill('0901234567');
        await form.locator('[name="schedule"]').fill('2026-06-15');
        await form.locator('[name="message"]').fill('Test');
        await setService(page, '02');

        await Promise.all([
            page.waitForResponse(res => res.url().includes('admin-ajax.php')),
            btn.click(),
        ]);

        await expect(btn).toBeEnabled();
    });

});
