# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: tests/booking-form.spec.js >> Booking Form >> submit success — AJAX returns success, message shown
- Location: tests/booking-form.spec.js:51:5

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: page.waitForResponse: Test timeout of 30000ms exceeded.
```

# Page snapshot

```yaml
- generic [ref=e1]:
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
      - generic [ref=e136]:
        - generic [ref=e139]:
          - generic [ref=e140]: About
          - heading "Dedicated to delivering exceptional skincare experiences that inspire" [level=2] [ref=e141]
        - generic [ref=e144]:
          - generic [ref=e146]:
            - img [ref=e147]:
              - generic [ref=e149]: GET IN TOUCH • GET IN TOUCH • GET IN TOUCH
            - link "" [ref=e151] [cursor=pointer]:
              - /url: https://skinura.ddev.site/contact
              - generic [ref=e152]: 
          - generic [ref=e153]:
            - paragraph [ref=e154]: Glow naturally every single day with carefully crafted skincare products. Infused with gentle, nourishing ingredients, each formula supports healthy, radiant skin.
            - link "More About Us" [ref=e155] [cursor=pointer]:
              - /url: https://skinura.ddev.site/about-us
        - generic [ref=e156]:
          - generic [ref=e157]:
            - heading "0 K" [level=3] [ref=e158]:
              - generic [ref=e159]: "0"
              - generic [ref=e160]: K
            - paragraph [ref=e161]: Total Clients
          - generic [ref=e162]:
            - heading "0 K" [level=3] [ref=e163]:
              - generic [ref=e164]: "0"
              - generic [ref=e165]: K
            - paragraph [ref=e166]: Completed Projects
          - generic [ref=e167]:
            - heading "0 +" [level=3] [ref=e168]:
              - generic [ref=e169]: "0"
              - generic [ref=e170]: +
            - paragraph [ref=e171]: National Awards
          - generic [ref=e172]:
            - heading "0 M" [level=3] [ref=e173]:
              - generic [ref=e174]: "0"
              - generic [ref=e175]: M
            - paragraph [ref=e176]: Happy Customers
      - generic [ref=e178]:
        - generic [ref=e181]:
          - generic [ref=e182]: Why Choose Us
          - heading "Passionately Caring for Your Skin" [level=2] [ref=e183]
        - generic [ref=e184]:
          - generic [ref=e185]:
            - generic [ref=e186]:
              - img [ref=e188]
              - heading "Expert Skin Specialists" [level=3] [ref=e191]
              - paragraph [ref=e192]: Trained professionals delivering trusted skincare treatments.
            - generic [ref=e193]:
              - img [ref=e195]
              - heading "Cruelty-Free & Ethical" [level=3] [ref=e198]
              - paragraph [ref=e199]: We never test on animals and use only ethically sourced safe ingredients
          - generic [ref=e201]:
            - img [ref=e203]
            - heading "Tailored Skin Solutions" [level=3] [ref=e211]
            - paragraph [ref=e212]: Personalized treatments crafted to meet your unique skin type and concerns.
          - generic [ref=e214]:
            - generic [ref=e215]:
              - img [ref=e217]
              - heading "Eco-Friendly Beauty" [level=3] [ref=e223]
              - paragraph [ref=e224]: Sustainable, cruelty-free practices that care for you and the planet.
            - generic [ref=e225]:
              - img [ref=e227]
              - heading "Trusted by Thousands" [level=3] [ref=e230]
              - paragraph [ref=e231]: Loved by skincare enthusiasts worldwide, with thousands of happy glowing customers.
      - generic [ref=e233]:
        - generic [ref=e234]:
          - generic [ref=e236]:
            - generic [ref=e237]: Our Services
            - heading "Tailored Treatments for Radiant Skin" [level=2] [ref=e238]
          - paragraph [ref=e240]: Discover personalized skincare treatments designed to meet your unique needs. From deep cleansing facials to targeted therapies, our expert care helps you achieve healthy, glowing, and beautiful.
        - generic [ref=e241]:
          - generic [ref=e246]:
            - heading "All Services" [level=3] [ref=e247]
            - paragraph [ref=e248]: Replenishes deep hydration, soothes irritation, and helps restore the skin's natural glow.
            - link "View All" [ref=e250] [cursor=pointer]:
              - /url: https://skinura.ddev.site/services
          - generic [ref=e252]:
            - generic [ref=e256]:
              - heading "Anti-Aging Collagen Boost" [level=3] [ref=e257]:
                - link "Anti-Aging Collagen Boost" [ref=e258] [cursor=pointer]:
                  - /url: https://skinura.ddev.site/services/anti-aging-collagen-boost/
              - paragraph [ref=e259]: Firms skin and restores youthful elasticity with collagen technology.
              - link "Read More" [ref=e261] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/anti-aging-collagen-boost/
            - generic [ref=e265]:
              - heading "Acne Treatment Facial" [level=3] [ref=e266]:
                - link "Acne Treatment Facial" [ref=e267] [cursor=pointer]:
                  - /url: https://skinura.ddev.site/services/acne-treatment-facial/
              - paragraph [ref=e268]: Deep-pore cleansing to combat breakouts effectively.
              - link "Read More" [ref=e270] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/acne-treatment-facial/
            - generic [ref=e274]:
              - heading "Brightening Enzyme Facial" [level=3] [ref=e275]:
                - link "Brightening Enzyme Facial" [ref=e276] [cursor=pointer]:
                  - /url: https://skinura.ddev.site/services/brightening-enzyme-facial/
              - paragraph [ref=e277]: Brightens dull skin with natural fruit enzymes.
              - link "Read More" [ref=e279] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/brightening-enzyme-facial/
            - generic [ref=e283]:
              - heading "Hydrating Facial Treatment" [level=3] [ref=e284]:
                - link "Hydrating Facial Treatment" [ref=e285] [cursor=pointer]:
                  - /url: https://skinura.ddev.site/services/hydrating-facial-treatment/
              - paragraph [ref=e286]: Replenishes deep hydration and restores the skin's natural glow.
              - link "Read More" [ref=e288] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services/hydrating-facial-treatment/
      - generic [ref=e290]:
        - generic [ref=e291]:
          - generic [ref=e293]:
            - generic [ref=e294]: Our Product
            - heading "Naturally Nourishing Deeply Restoring" [level=2] [ref=e295]
          - link "See All" [ref=e298] [cursor=pointer]:
            - /url: https://skinura.ddev.site/shop/
        - generic [ref=e299]:
          - generic [ref=e301]:
            - heading "Purifying Clay Mask" [level=3] [ref=e304]:
              - link "Purifying Clay Mask" [ref=e305] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/purifying-clay-mask/
            - heading "$ 45.00" [level=4] [ref=e307]:
              - generic [ref=e308]:
                - generic [ref=e309]: $
                - text: "45.00"
            - link [ref=e311] [cursor=pointer]:
              - /url: https://skinura.ddev.site/product/purifying-clay-mask/
            - generic [ref=e312]:
              - generic [ref=e313]:
                - img [ref=e314]
                - generic [ref=e316]: "4.9"
              - link [ref=e318] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/purifying-clay-mask/
                - img [ref=e319]
          - generic [ref=e323]:
            - heading "Deep Hydration Moisturizer" [level=3] [ref=e326]:
              - link "Deep Hydration Moisturizer" [ref=e327] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/deep-hydration-moisturizer/
            - heading "$ 65.00" [level=4] [ref=e329]:
              - generic [ref=e330]:
                - generic [ref=e331]: $
                - text: "65.00"
            - link [ref=e333] [cursor=pointer]:
              - /url: https://skinura.ddev.site/product/deep-hydration-moisturizer/
            - generic [ref=e334]:
              - generic [ref=e335]:
                - img [ref=e336]
                - generic [ref=e338]: "4.9"
              - link [ref=e340] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/deep-hydration-moisturizer/
                - img [ref=e341]
          - generic [ref=e345]:
            - heading "Glow Serum Vitamin C" [level=3] [ref=e348]:
              - link "Glow Serum Vitamin C" [ref=e349] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/glow-serum-vitamin-c/
            - heading "$ 95.00" [level=4] [ref=e351]:
              - generic [ref=e352]:
                - generic [ref=e353]: $
                - text: "95.00"
            - link [ref=e355] [cursor=pointer]:
              - /url: https://skinura.ddev.site/product/glow-serum-vitamin-c/
            - generic [ref=e356]:
              - generic [ref=e357]:
                - img [ref=e358]
                - generic [ref=e360]: "4.9"
              - link [ref=e362] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/glow-serum-vitamin-c/
                - img [ref=e363]
          - generic [ref=e367]:
            - heading "Fresh Fuse Eye Cream" [level=3] [ref=e370]:
              - link "Fresh Fuse Eye Cream" [ref=e371] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/fresh-fuse-eye-cream/
            - 'heading "Original price was: $78.00. Current price is: $65.00." [level=4] [ref=e373]':
              - deletion [ref=e374]:
                - generic [ref=e375]:
                  - generic [ref=e376]: $
                  - text: "78.00"
              - generic [ref=e377]: "Original price was: $78.00."
              - insertion [ref=e378]:
                - generic [ref=e379]:
                  - generic [ref=e380]: $
                  - text: "65.00"
              - generic [ref=e381]: "Current price is: $65.00."
            - link [ref=e383] [cursor=pointer]:
              - /url: https://skinura.ddev.site/product/fresh-fuse-eye-cream/
            - generic [ref=e384]:
              - generic [ref=e385]:
                - img [ref=e386]
                - generic [ref=e388]: "4.9"
              - link [ref=e390] [cursor=pointer]:
                - /url: https://skinura.ddev.site/product/fresh-fuse-eye-cream/
                - img [ref=e391]
      - generic [ref=e395]:
        - generic [ref=e398]:
          - generic [ref=e399]: Our Team
          - heading "Skincare Specialists You Can Trust" [level=2] [ref=e400]
        - generic [ref=e404]:
          - heading "Sofia Martinez" [level=3] [ref=e405]:
            - link "Sofia Martinez" [ref=e406] [cursor=pointer]:
              - /url: https://skinura.ddev.site/team/sofia-martinez/
          - generic [ref=e407]: Skin Specialist
      - generic [ref=e411]:
        - generic [ref=e414]:
          - generic [ref=e415]: Testimonials
          - heading "Trusted Feedback from Real Clients" [level=2] [ref=e416]
        - generic [ref=e419]:
          - group "3 / 4" [ref=e420]:
            - generic [ref=e421]:
              - generic [ref=e423]:
                - img [ref=e424]
                - generic [ref=e426]: "4.9"
              - paragraph [ref=e427]: Really impressed with this glow serum! My skin started feeling softer in just a few days — more even texture and a natural radiance. And the scent is so refreshing.
              - generic [ref=e428]:
                - heading "Charlotte Harris" [level=3] [ref=e429]
                - generic [ref=e430]: CEO & Founder
          - group "4 / 4" [ref=e431]:
            - generic [ref=e432]:
              - generic [ref=e434]:
                - img [ref=e435]
                - generic [ref=e437]: "4.9"
              - paragraph [ref=e438]: Everything about this product line feels premium, from the packaging. I've dealt with dull, uneven skin for a long time, and this made a huge difference. My skin feels smooth!
              - generic [ref=e439]:
                - heading "Ava Thompson" [level=3] [ref=e440]
                - generic [ref=e441]: CEO
          - group "1 / 4" [ref=e442]:
            - generic [ref=e443]:
              - generic [ref=e445]:
                - img [ref=e446]
                - generic [ref=e448]: "4.9"
              - paragraph [ref=e449]: Absolutely love the glow serum! I noticed a difference within a week — smoother texture and brighter tone. Plus, it smells amazing. Highly recommend!
              - generic [ref=e450]:
                - heading "Charlotte Harris" [level=3] [ref=e451]
                - generic [ref=e452]: CEO & Founder
          - group "2 / 4" [ref=e453]:
            - generic [ref=e454]:
              - generic [ref=e456]:
                - img [ref=e457]
                - generic [ref=e459]: "4.9"
              - paragraph [ref=e460]: From packaging to performance, everything is top-notch. I've struggled with dry patches for years, and this line changed everything. Hydrated, balanced, and happy skin!
              - generic [ref=e461]:
                - heading "Ema Thompson" [level=3] [ref=e462]
                - generic [ref=e463]: Founder
      - generic [ref=e466]:
        - generic [ref=e468]:
          - generic [ref=e469]: Booking Appointment
          - heading "Schedule Your Appointment Today" [level=2] [ref=e470]
        - generic [ref=e473]:
          - heading "Share Your Information" [level=3] [ref=e474]
          - generic [ref=e476]:
            - generic [ref=e478]:
              - generic [ref=e479]: Name
              - textbox "Enter your name*" [ref=e480]: Nguyen Van Test
            - generic [ref=e482]:
              - generic [ref=e483]: Email
              - textbox "Enter your email*" [ref=e484]: playwright@test.com
            - generic [ref=e486]:
              - generic [ref=e487]: Phone
              - textbox "Enter your phone*" [ref=e488]: "0901234567"
            - generic [ref=e490]:
              - generic [ref=e491]: Select Options
              - generic [ref=e492] [cursor=pointer]:
                - generic [ref=e493]: Select Options
                - list:
                  - listitem: Select Options
                  - listitem: 01 People
                  - listitem: 02 People
                  - listitem: 03 People
                  - listitem: 04 People
                  - listitem: 05 People
                - text: 
            - generic [ref=e495]:
              - generic [ref=e496]: Select Schedule
              - textbox [ref=e497]: 2026-06-15
            - generic [ref=e499]:
              - generic [ref=e500]: Message
              - textbox "Write message..." [ref=e501]: Playwright test booking
            - button "Send Message" [active] [ref=e504] [cursor=pointer]
      - generic [ref=e506]:
        - generic [ref=e509]:
          - generic [ref=e510]: Our Blog
          - heading "Glow Smarter Beauty & Wellness Blog" [level=2] [ref=e511]
        - generic [ref=e512]:
          - generic [ref=e516]:
            - generic [ref=e517]:
              - generic [ref=e519]:
                - text: "["
                - link "16" [ref=e520] [cursor=pointer]:
                  - /url: https://skinura.ddev.site/category/16/
                - text: "]"
              - generic [ref=e522]: "[ April 21, 2026 ]"
            - heading "The Benefits of a Professional Facial vs At-Home Skincare Routine" [level=3] [ref=e523]:
              - link "The Benefits of a Professional Facial vs At-Home Skincare Routine" [ref=e524] [cursor=pointer]:
                - /url: https://skinura.ddev.site/2026/04/21/the-benefits-of-a-professional-facial-vs-at-home-skincare-routine/
            - generic [ref=e525]:
              - link "Read More" [ref=e527] [cursor=pointer]:
                - /url: https://skinura.ddev.site/2026/04/21/the-benefits-of-a-professional-facial-vs-at-home-skincare-routine/
              - link "By" [ref=e529] [cursor=pointer]:
                - /url: "#"
          - generic [ref=e533]:
            - generic [ref=e534]:
              - generic [ref=e536]:
                - text: "["
                - link "16" [ref=e537] [cursor=pointer]:
                  - /url: https://skinura.ddev.site/category/16/
                - text: "]"
              - generic [ref=e539]: "[ April 21, 2026 ]"
            - heading "Skincare Mistakes That Damage Your Skin Over Time" [level=3] [ref=e540]:
              - link "Skincare Mistakes That Damage Your Skin Over Time" [ref=e541] [cursor=pointer]:
                - /url: https://skinura.ddev.site/2026/04/21/skincare-mistakes-that-damage-your-skin-over-time/
            - generic [ref=e542]:
              - link "Read More" [ref=e544] [cursor=pointer]:
                - /url: https://skinura.ddev.site/2026/04/21/skincare-mistakes-that-damage-your-skin-over-time/
              - link "By" [ref=e546] [cursor=pointer]:
                - /url: "#"
    - contentinfo [ref=e547]:
      - generic [ref=e551]:
        - heading "Contact Us For More Get Information" [level=2] [ref=e553]
        - link "Contact Us" [ref=e556] [cursor=pointer]:
          - /url: https://skinura.ddev.site/contact
      - generic [ref=e559]:
        - generic [ref=e561]:
          - link "Skinura" [ref=e563] [cursor=pointer]:
            - /url: https://skinura.ddev.site/
            - img "Skinura" [ref=e564]
          - paragraph [ref=e566]:
            - text: 123 Glow Street, Suite 456
            - text: Radiance City, CA 90210
          - generic [ref=e567]:
            - generic [ref=e568]:
              - strong [ref=e569]: "Phone:"
              - link "(123) 456-7890" [ref=e570] [cursor=pointer]:
                - /url: tel:1234567890
            - generic [ref=e571]:
              - strong [ref=e572]: "Email:"
              - link "contact@skinura.com" [ref=e573] [cursor=pointer]:
                - /url: mailto:contact@skinura.com
        - generic [ref=e575]:
          - heading "Menu" [level=3] [ref=e576]
          - list [ref=e577]:
            - listitem [ref=e578]:
              - link "Home" [ref=e579] [cursor=pointer]:
                - /url: https://skinura.ddev.site/
            - listitem [ref=e580]:
              - link "About Us" [ref=e581] [cursor=pointer]:
                - /url: https://skinura.ddev.site/about-us
            - listitem [ref=e582]:
              - link "Service" [ref=e583] [cursor=pointer]:
                - /url: https://skinura.ddev.site/services
            - listitem [ref=e584]:
              - link "Shop" [ref=e585] [cursor=pointer]:
                - /url: https://skinura.ddev.site/shop/
        - generic [ref=e587]:
          - heading "Explore" [level=3] [ref=e588]
          - list [ref=e589]:
            - listitem [ref=e590]:
              - link "Blog" [ref=e591] [cursor=pointer]:
                - /url: https://skinura.ddev.site/blog
            - listitem [ref=e592]:
              - link "Contact Us" [ref=e593] [cursor=pointer]:
                - /url: https://skinura.ddev.site/contact
            - listitem [ref=e594]:
              - link "Privacy Policy" [ref=e595] [cursor=pointer]:
                - /url: "#"
            - listitem [ref=e596]:
              - link "Terms & Conditions" [ref=e597] [cursor=pointer]:
                - /url: "#"
        - generic [ref=e599]:
          - heading "Follow Us" [level=3] [ref=e600]
          - link "Facebook " [ref=e601] [cursor=pointer]:
            - /url: "#"
            - text: Facebook
            - generic [ref=e602]: 
          - link "Instagram " [ref=e603] [cursor=pointer]:
            - /url: "#"
            - text: Instagram
            - generic [ref=e604]: 
          - link "LinkedIn " [ref=e605] [cursor=pointer]:
            - /url: "#"
            - text: LinkedIn
            - generic [ref=e606]: 
          - link "Tik Tok " [ref=e607] [cursor=pointer]:
            - /url: "#"
            - text: Tik Tok
            - generic [ref=e608]: 
      - paragraph [ref=e610]: © 2026 Skinura. All rights reserved.
    - generic [ref=e612] [cursor=pointer]: 
  - status [ref=e613]
  - iframe [ref=e616]:
    - generic [ref=f1e6]:
      - text: protected by
      - strong [ref=f1e7]: reCAPTCHA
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
> 64  |             page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
      |                  ^ Error: page.waitForResponse: Test timeout of 30000ms exceeded.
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
  88  |             page.waitForResponse(res => res.url().includes('admin-ajax.php') && res.request().method() === 'POST'),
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