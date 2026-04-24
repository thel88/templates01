# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: tests/booking-form.spec.js >> Booking Form >> validation — missing name returns server error
- Location: tests/booking-form.spec.js:74:5

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: page.waitForResponse: Test timeout of 30000ms exceeded.
```

# Page snapshot

```yaml
- generic [active] [ref=e1]:
  - generic [ref=e2]:
    - generic [ref=e3]:
      - link "Skinura" [ref=e5] [cursor=pointer]:
        - /url: https://skinura.ddev.site/
        - img "Skinura" [ref=e6]
      - button "" [ref=e8] [cursor=pointer]:
        - generic [ref=e9]: 
    - navigation [ref=e11]:
      - list [ref=e12]:
        - listitem [ref=e13]:
          - link "Home" [ref=e14] [cursor=pointer]:
            - /url: https://skinura.ddev.site/
        - listitem [ref=e15]:
          - link "About Us" [ref=e16] [cursor=pointer]:
            - /url: https://skinura.ddev.site/about-us/
        - listitem [ref=e17]:
          - link "Services" [ref=e18] [cursor=pointer]:
            - /url: https://skinura.ddev.site/services/
        - listitem [ref=e19]:
          - link "Shop" [ref=e20] [cursor=pointer]:
            - /url: https://skinura.ddev.site/shop/
        - listitem [ref=e21]:
          - link "Blog" [ref=e22] [cursor=pointer]:
            - /url: https://skinura.ddev.site/blog/
        - listitem [ref=e23]:
          - link "Team" [ref=e24] [cursor=pointer]:
            - /url: https://skinura.ddev.site/team/
        - listitem [ref=e25]:
          - link "Contact" [ref=e26] [cursor=pointer]:
            - /url: https://skinura.ddev.site/contact/
      - list [ref=e27]:
        - listitem [ref=e28]:
          - link "Home" [ref=e29] [cursor=pointer]:
            - /url: https://skinura.ddev.site/
        - listitem [ref=e30]:
          - link "About Us" [ref=e31] [cursor=pointer]:
            - /url: https://skinura.ddev.site/about-us/
        - listitem [ref=e32]:
          - link "Services" [ref=e33] [cursor=pointer]:
            - /url: https://skinura.ddev.site/services/
        - listitem [ref=e34]:
          - link "Shop" [ref=e35] [cursor=pointer]:
            - /url: https://skinura.ddev.site/shop/
        - listitem [ref=e36]:
          - link "Blog" [ref=e37] [cursor=pointer]:
            - /url: https://skinura.ddev.site/blog/
        - listitem [ref=e38]:
          - link "Team" [ref=e39] [cursor=pointer]:
            - /url: https://skinura.ddev.site/team/
        - listitem [ref=e40]:
          - link "Contact" [ref=e41] [cursor=pointer]:
            - /url: https://skinura.ddev.site/contact/
    - generic [ref=e42]:
      - heading "Information" [level=3] [ref=e43]
      - link "(123) 456-7890" [ref=e45] [cursor=pointer]:
        - /url: tel:1234567890
      - link "contact@skinura.com" [ref=e47] [cursor=pointer]:
        - /url: mailto:contact@skinura.com
    - generic [ref=e48]:
      - heading "Follow Us" [level=3] [ref=e49]
      - link "" [ref=e50] [cursor=pointer]:
        - /url: "#"
        - generic [ref=e51]: 
      - link "" [ref=e52] [cursor=pointer]:
        - /url: "#"
        - generic [ref=e53]: 
      - link "" [ref=e54] [cursor=pointer]:
        - /url: "#"
        - generic [ref=e55]: 
  - banner [ref=e56]:
    - generic [ref=e58]:
      - link "Skinura" [ref=e61] [cursor=pointer]:
        - /url: https://skinura.ddev.site/
        - img "Skinura" [ref=e62]
      - generic [ref=e63]:
        - navigation [ref=e65]:
          - list [ref=e66]:
            - listitem [ref=e67]:
              - link "Home" [ref=e68] [cursor=pointer]:
                - /url: https://skinura.ddev.site/
            - listitem [ref=e69]:
              - link "About Us" [ref=e70] [cursor=pointer]:
                - /url: https://skinura.ddev.site/about-us/
            - listitem [ref=e71]:
              - link "Services" [ref=e72] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/
            - listitem [ref=e73]:
              - link "Shop" [ref=e74] [cursor=pointer]:
                - /url: https://skinura.ddev.site/shop/
            - listitem [ref=e75]:
              - link "Blog" [ref=e76] [cursor=pointer]:
                - /url: https://skinura.ddev.site/blog/
            - listitem [ref=e77]:
              - link "Team" [ref=e78] [cursor=pointer]:
                - /url: https://skinura.ddev.site/team/
            - listitem [ref=e79]:
              - link "Contact" [ref=e80] [cursor=pointer]:
                - /url: https://skinura.ddev.site/contact/
        - generic [ref=e81]:
          - link "Cart 0" [ref=e83] [cursor=pointer]:
            - /url: https://skinura.ddev.site/cart/
            - img [ref=e84]
            - generic [ref=e86]: Cart
            - generic [ref=e87]: "0"
          - link "Book a Consultation" [ref=e89] [cursor=pointer]:
            - /url: https://skinura.ddev.site/contact
        - text: 
  - generic [ref=e91]:
    - main [ref=e92]:
      - generic [ref=e94]:
        - generic [ref=e97]:
          - heading "Let Your Skin Breathe" [level=2] [ref=e99]
          - paragraph [ref=e100]: Let your skin breathe naturally with our gentle, nourishing formulas designed to cleanse, hydrate, and restore
          - link "Book a Consultation" [ref=e101] [cursor=pointer]:
            - /url: https://skinura.ddev.site/contact
        - generic [ref=e102]:
          - generic [ref=e106]:
            - heading "Skin care Product Collection" [level=3] [ref=e107]:
              - link "Skin care Product Collection" [ref=e108] [cursor=pointer]:
                - /url: https://skinura.ddev.site/shop/
            - link "" [ref=e109] [cursor=pointer]:
              - /url: https://skinura.ddev.site/shop/
              - generic [ref=e110]: 
          - generic [ref=e114]:
            - link "" [ref=e117] [cursor=pointer]:
              - /url: https://www.youtube.com/watch?v=Fjf20HmHRd8
              - generic [ref=e118]: 
            - generic [ref=e120]:
              - generic [ref=e121]:
                - generic [ref=e122]: "0"
                - generic [ref=e123]: k+
              - paragraph [ref=e124]: Satisfied Clients
      - generic [ref=e128]:
        - group "6 / 6" [ref=e129]
        - group "1 / 6" [ref=e130]
        - group "2 / 6" [ref=e131]
        - group "3 / 6" [ref=e132]
        - group "4 / 6" [ref=e133]
        - group "5 / 6" [ref=e134]
      - generic [ref=e143]:
        - img [ref=e144]:
          - generic [ref=e146]: GET IN TOUCH • GET IN TOUCH • GET IN TOUCH
        - link "" [ref=e148] [cursor=pointer]:
          - /url: https://skinura.ddev.site/contact
          - generic [ref=e149]: 
      - generic [ref=e164]:
        - generic [ref=e169]:
          - heading "All Services" [level=3] [ref=e170]
          - paragraph [ref=e171]: Replenishes deep hydration, soothes irritation, and helps restore the skin's natural glow.
          - link "View All" [ref=e173] [cursor=pointer]:
            - /url: https://skinura.ddev.site/services
        - generic [ref=e175]:
          - generic [ref=e179]:
            - heading "Anti-Aging Collagen Boost" [level=3] [ref=e180]:
              - link "Anti-Aging Collagen Boost" [ref=e181] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/anti-aging-collagen-boost/
            - paragraph [ref=e182]: Firms skin and restores youthful elasticity with collagen technology.
            - link "Read More" [ref=e184] [cursor=pointer]:
              - /url: https://skinura.ddev.site/services/anti-aging-collagen-boost/
          - generic [ref=e188]:
            - heading "Acne Treatment Facial" [level=3] [ref=e189]:
              - link "Acne Treatment Facial" [ref=e190] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/acne-treatment-facial/
            - paragraph [ref=e191]: Deep-pore cleansing to combat breakouts effectively.
            - link "Read More" [ref=e193] [cursor=pointer]:
              - /url: https://skinura.ddev.site/services/acne-treatment-facial/
          - generic [ref=e197]:
            - heading "Brightening Enzyme Facial" [level=3] [ref=e198]:
              - link "Brightening Enzyme Facial" [ref=e199] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/brightening-enzyme-facial/
            - paragraph [ref=e200]: Brightens dull skin with natural fruit enzymes.
            - link "Read More" [ref=e202] [cursor=pointer]:
              - /url: https://skinura.ddev.site/services/brightening-enzyme-facial/
          - generic [ref=e206]:
            - heading "Hydrating Facial Treatment" [level=3] [ref=e207]:
              - link "Hydrating Facial Treatment" [ref=e208] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/hydrating-facial-treatment/
            - paragraph [ref=e209]: Replenishes deep hydration and restores the skin's natural glow.
            - link "Read More" [ref=e211] [cursor=pointer]:
              - /url: https://skinura.ddev.site/services/hydrating-facial-treatment/
      - generic [ref=e227]:
        - heading "Sofia Martinez" [level=3] [ref=e228]:
          - link "Sofia Martinez" [ref=e229] [cursor=pointer]:
            - /url: https://skinura.ddev.site/team/sofia-martinez/
        - generic [ref=e230]: Skin Specialist
    - contentinfo [ref=e247]:
      - paragraph [ref=e262]: © 2026 Skinura. All rights reserved.
    - text: 
  - status [ref=e263]
  - iframe [ref=e266]:
    - generic [ref=f3e6]:
      - text: protected by
      - strong [ref=f3e7]: reCAPTCHA
```

# Test source

```ts
  1   | const { test, expect } = require('@playwright/test');
  2   | 
  3   | const URL = 'https://skinura.ddev.site/';
  4   | 
  5   | async function prepareForm(page) {
  6   |     await page.evaluate(() => {
  7   |         // Remove WOW.js visibility:hidden so fields are interactable
  8   |         document.querySelectorAll('.wow').forEach(el => {
  9   |             el.style.visibility = 'visible';
  10  |             el.style.animationName = 'none';
  11  |         });
  12  |     });
  13  |     await page.locator('#skinura-booking-form').scrollIntoViewIfNeeded();
  14  | }
  15  | 
  16  | async function setService(page, value) {
  17  |     // nice-select hides the original <select> — set value via JS
  18  |     await page.evaluate((v) => {
  19  |         const sel = document.querySelector('select[name="services"]');
  20  |         sel.value = v;
  21  |         sel.dispatchEvent(new Event('change', { bubbles: true }));
  22  |     }, value);
  23  | }
  24  | 
  25  | async function triggerAjaxSubmit(page) {
  26  |     // Trigger jQuery submit to bypass HTML5 required validation
  27  |     return page.evaluate(() => {
  28  |         return new Promise(resolve => {
  29  |             jQuery('#skinura-booking-form').trigger('submit');
  30  |             resolve();
  31  |         });
  32  |     });
  33  | }
  34  | 
  35  | test.describe('Booking Form', () => {
  36  | 
  37  |     test('form exists with all required fields', async ({ page }) => {
  38  |         await page.goto(URL);
  39  |         await prepareForm(page);
  40  |         const form = page.locator('#skinura-booking-form');
  41  |         await expect(form).toBeVisible();
  42  |         await expect(form.locator('[name="booking_name"]')).toBeVisible();
  43  |         await expect(form.locator('[name="email"]')).toBeVisible();
  44  |         await expect(form.locator('[name="phone"]')).toBeVisible();
  45  |         await expect(form.locator('[name="schedule"]')).toBeVisible();
  46  |         await expect(form.locator('[name="message"]')).toBeVisible();
  47  |         await expect(form.locator('[name="services"]')).toBeAttached();
  48  |         await expect(form.locator('button[type="submit"]')).toBeVisible();
  49  |     });
  50  | 
  51  |     test('submit success — AJAX returns success, message shown', async ({ page }) => {
  52  |         await page.goto(URL);
  53  |         await prepareForm(page);
  54  |         const form = page.locator('#skinura-booking-form');
  55  | 
  56  |         await form.locator('[name="booking_name"]').fill('Nguyen Van Test');
  57  |         await form.locator('[name="email"]').fill('playwright@test.com');
  58  |         await form.locator('[name="phone"]').fill('0901234567');
  59  |         await form.locator('[name="schedule"]').fill('2026-06-15');
  60  |         await form.locator('[name="message"]').fill('Playwright test booking');
  61  |         await setService(page, '01');
  62  | 
  63  |         const [ajaxResponse] = await Promise.all([
  64  |             page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
  65  |             form.locator('button[type="submit"]').click(),
  66  |         ]);
  67  | 
  68  |         const json = await ajaxResponse.json();
  69  |         expect(json.success).toBe(true);
  70  |         await expect(form.locator('.booking-ajax-response')).toBeVisible();
  71  |         await expect(form.locator('.booking-ajax-response')).toHaveClass(/success/);
  72  |     });
  73  | 
  74  |     test('validation — missing name returns server error', async ({ page }) => {
  75  |         await page.goto(URL);
  76  |         await prepareForm(page);
  77  |         const form = page.locator('#skinura-booking-form');
  78  | 
  79  |         // Leave name empty, fill everything else
  80  |         await form.locator('[name="email"]').fill('test@test.com');
  81  |         await form.locator('[name="phone"]').fill('0901234567');
  82  |         await form.locator('[name="schedule"]').fill('2026-06-15');
  83  |         await form.locator('[name="message"]').fill('Test');
  84  |         await setService(page, '01');
  85  | 
  86  |         // Bypass HTML5 required validation via jQuery trigger
  87  |         const [ajaxResponse] = await Promise.all([
> 88  |             page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
      |                  ^ Error: page.waitForResponse: Test timeout of 30000ms exceeded.
  89  |             triggerAjaxSubmit(page),
  90  |         ]);
  91  | 
  92  |         const json = await ajaxResponse.json();
  93  |         expect(json.success).toBe(false);
  94  |         await expect(form.locator('.booking-ajax-response')).toHaveClass(/error/);
  95  |     });
  96  | 
  97  |     test('validation — invalid email returns server error', async ({ page }) => {
  98  |         await page.goto(URL);
  99  |         await prepareForm(page);
  100 |         const form = page.locator('#skinura-booking-form');
  101 | 
  102 |         await form.locator('[name="booking_name"]').fill('Test User');
  103 |         await form.locator('[name="email"]').fill('not-an-email');
  104 |         await form.locator('[name="phone"]').fill('0901234567');
  105 |         await form.locator('[name="schedule"]').fill('2026-06-15');
  106 |         await form.locator('[name="message"]').fill('Test');
  107 |         await setService(page, '02');
  108 | 
  109 |         const [ajaxResponse] = await Promise.all([
  110 |             page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
  111 |             triggerAjaxSubmit(page),
  112 |         ]);
  113 | 
  114 |         const json = await ajaxResponse.json();
  115 |         expect(json.success).toBe(false);
  116 |         await expect(form.locator('.booking-ajax-response')).toHaveClass(/error/);
  117 |     });
  118 | 
  119 |     test('button re-enabled after submit', async ({ page }) => {
  120 |         await page.goto(URL);
  121 |         await prepareForm(page);
  122 |         const form = page.locator('#skinura-booking-form');
  123 |         const btn = form.locator('button[type="submit"]');
  124 | 
  125 |         await form.locator('[name="booking_name"]').fill('Test');
  126 |         await form.locator('[name="email"]').fill('test@test.com');
  127 |         await form.locator('[name="phone"]').fill('0901234567');
  128 |         await form.locator('[name="schedule"]').fill('2026-06-15');
  129 |         await form.locator('[name="message"]').fill('Test');
  130 |         await setService(page, '02');
  131 | 
  132 |         await Promise.all([
  133 |             page.waitForResponse(res => res.url().includes('admin-ajax.php')),
  134 |             btn.click(),
  135 |         ]);
  136 | 
  137 |         await expect(btn).toBeEnabled();
  138 |     });
  139 | 
  140 | });
  141 | 
```