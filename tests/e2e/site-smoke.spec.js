const fs = require('node:fs');
const path = require('node:path');
const { test, expect } = require('@playwright/test');

function getSitemapRoutes() {
  const sitemap = fs.readFileSync(path.join(__dirname, '../../sitemap.xml'), 'utf8');
  const locations = [...sitemap.matchAll(/<loc>\s*(https?:\/\/[^<]+)\s*<\/loc>/gi)];
  const routes = locations.map(([, value]) => {
    const url = new URL(value.trim());
    return url.pathname || '/';
  });
  return [...new Set(routes)].sort((a, b) => a === '/' ? -1 : b === '/' ? 1 : a.localeCompare(b));
}

const routes = getSitemapRoutes();
const screenshotRoutes = new Set(['/', '/room.php', '/contact.php', '/direction.php']);

test('sitemap contains at least one browser-test route', async () => {
  expect(routes.length).toBeGreaterThan(0);
});

for (const route of routes) {
  test(`renders ${route} without horizontal overflow`, async ({ page }, testInfo) => {
    const pageErrors = [];
    page.on('pageerror', error => pageErrors.push(error.message));
    // Smoke screenshots verify layout independently of third-party font availability.
    await page.route('https://fonts.googleapis.com/**', route => route.abort());
    await page.route('https://fonts.gstatic.com/**', route => route.abort());

    const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
    expect(response, `No HTTP response for ${route}`).not.toBeNull();
    expect(response.status(), `Unexpected HTTP status for ${route}`).toBeLessThan(400);

    await expect(page.locator('html')).toHaveAttribute('lang', /.+/);
    await expect(page).toHaveTitle(/\S/);

    // Every public route shares a keyboard skip link and one focusable main landmark.
    await expect(page.locator('.skip-link')).toHaveCount(1);
    await expect(page.locator('.skip-link')).toHaveAttribute('href', '#main-content');
    await expect(page.locator('main#main-content[tabindex="-1"]')).toHaveCount(1);
    await expect(page.getByRole('main')).toHaveCount(1);

    const footerBooking = page.locator('.footer-booking-button');
    await expect(footerBooking).toHaveCount(1);
    await expect(footerBooking).toHaveAttribute('href', await page.locator('.nav-book').getAttribute('href'));
    await expect(footerBooking).toHaveText('Check dates & current rates');
    await expect(footerBooking).toHaveAttribute('target', '_blank');
    await expect(footerBooking).toHaveAttribute('rel', /noopener/);

    const dimensions = await page.evaluate(() => ({
      viewport: document.documentElement.clientWidth,
      document: document.documentElement.scrollWidth,
    }));
    expect(dimensions.document, `Horizontal overflow on ${route}: ${JSON.stringify(dimensions)}`)
      .toBeLessThanOrEqual(dimensions.viewport + 1);

    // Wait for web fonts where available without making external network idle a requirement.
    await page.evaluate(() => Promise.race([
      document.fonts.ready,
      new Promise(resolve => setTimeout(resolve, 1500)),
    ]));

    if (screenshotRoutes.has(route)) {
      const routeName = route === '/' ? 'home' : route.replace(/^\//, '').replace(/[^a-zA-Z0-9._-]+/g, '-');
      const screenshotDir = path.join(process.cwd(), 'artifacts', 'screenshots', testInfo.project.name);
      fs.mkdirSync(screenshotDir, { recursive: true });
      const screenshotPath = path.join(screenshotDir, `${routeName}.jpg`);
  
      await page.screenshot({ path: screenshotPath, type: 'jpeg', quality: 72, fullPage: true, animations: 'disabled', timeout: 20_000 });
      await testInfo.attach(`screenshot-${routeName}`, {
        path: screenshotPath,
        contentType: 'image/jpeg',
      });
    }


    expect(pageErrors, `Uncaught browser errors on ${route}`).toEqual([]);
  });
}


test('mobile navigation opens and closes with Escape', async ({ page }, testInfo) => {
  test.skip(!testInfo.project.name.startsWith('mobile-'), 'Mobile navigation is only shown at mobile/tablet widths');

  await page.goto('/');
  const toggle = page.getByRole('button', { name: 'Open navigation' });
  const navigation = page.getByRole('navigation', { name: 'Primary navigation' });

  await toggle.click();
  const menuButton = page.locator('.nav-toggle');
  await expect(menuButton).toHaveAttribute('aria-expanded', 'true');
  await expect(navigation).toBeVisible();

  await page.keyboard.press('Escape');
  await expect(menuButton).toHaveAttribute('aria-expanded', 'false');
  await expect(navigation).toBeHidden();
  await expect(menuButton).toBeFocused();
});

test('skip link is the first tab stop and transfers focus to main content', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Skip-link keyboard behavior is checked once');
  await page.goto('/');
  await page.keyboard.press('Tab');
  await expect(page.locator('.skip-link')).toBeFocused();
  await page.keyboard.press('Enter');
  await expect(page.locator('main#main-content')).toBeFocused();
});

test('compact navigation Escape closes the submenu and restores focus to its toggle', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'mobile-390', 'Compact navigation keyboard behavior is checked once');
  await page.goto('/');
  const navToggle = page.locator('.nav-toggle');
  const nav = page.locator('#main-nav');
  await navToggle.click();
  await expect(nav).toBeVisible();

  const item = page.locator('[data-nav-item]').first();
  const toggle = item.locator('.nav-sub-toggle');
  await toggle.click();
  await expect(toggle).toHaveAttribute('aria-expanded', 'true');
  await expect(item.locator('.nav-sub')).toBeVisible();

  await page.keyboard.press('Escape');
  await expect(toggle).toBeFocused();
  await expect(toggle).toHaveAttribute('aria-expanded', 'false');
  await expect(item.locator('.nav-sub')).toBeHidden();
  await expect(nav, 'Escape should close the submenu before closing the overall compact menu').toBeVisible();
  await page.setViewportSize({ width: 320, height: 430 });
  await nav.getByRole('button', { name: 'Show Plan your visit submenu' }).click();
  const contact = nav.getByRole('link', { name: 'Contact', exact: true });
  await contact.click();
  await expect(page).toHaveURL(/contact\.php$/);

});

test('Escape dismisses the desktop hover menu without moving focus', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Desktop hover behavior is checked once');
  await page.goto('/');
  const item = page.locator('.nav-item').filter({ has: page.getByRole('link', { name: 'Experiences', exact: true }) });
  const toggle = item.locator('.nav-sub-toggle');
  const submenu = item.locator('.nav-sub');
  const booking = page.locator('.nav-book');
  await booking.focus();
  await item.getByRole('link', { name: 'Experiences', exact: true }).hover();
  await expect(toggle).toHaveAttribute('aria-expanded', 'true');
  await expect(submenu).toBeVisible();
  await page.keyboard.press('Escape');
  await expect(toggle).toHaveAttribute('aria-expanded', 'false');
  await expect(submenu).toBeHidden();
  await expect(booking).toBeFocused();
});

test('shared design tokens and primitives are defined with responsive and reduced-motion guards', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Design-system invariants are checked once');
  await page.goto('/');
  const tokens = await page.evaluate(() => {
    const root = getComputedStyle(document.documentElement);
    const names = [
      '--fs-hero', '--fs-h2', '--fs-h3', '--fs-body', '--fs-small',
      '--sp-1', '--sp-2', '--sp-3', '--sp-4', '--sp-5', '--sp-6',
      '--radius', '--radius-sm', '--shadow-sm', '--accent', '--accent-hover', '--focus'
    ];
    return Object.fromEntries(names.map(name => [name, root.getPropertyValue(name).trim()]));
  });
  for (const [name, value] of Object.entries(tokens)) {
    expect(value, `Missing design token ${name}`).not.toBe('');
  }

  const primitives = await page.evaluate(() => {
    const sheetText = [...document.styleSheets].map(sheet => {
      try { return [...sheet.cssRules].map(rule => rule.cssText).join('\n'); }
      catch { return ''; }
    }).join('\n');
    return {
      designCard: sheetText.includes('.design-card'),
      atAGlance: sheetText.includes('.at-a-glance'),
      ctaBand: sheetText.includes('.cta-band'),
      reducedMotion: sheetText.includes('prefers-reduced-motion: reduce') || sheetText.includes('prefers-reduced-motion:reduce'),
      focusVisible: sheetText.includes(':focus-visible'),
      smallScreenRules: sheetText.includes('max-width: 600px') || sheetText.includes('max-width:600px'),
    };
  });
  expect(primitives).toEqual({
    designCard: true, atAGlance: true, ctaBand: true,
    reducedMotion: true, focusVisible: true, smallScreenRules: true
  });
});

test('primary booking button contrast meets WCAG AA for normal text', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Contrast token check runs once');
  await page.goto('/');
  const colors = await page.locator('.nav-book').evaluate(element => {
    const style = getComputedStyle(element);
    return { foreground: style.color, background: style.backgroundColor };
  });
  const rgb = value => {
    const match = value.match(/^rgba?\(([^)]+)\)$/);
    if (!match) throw new Error(`Unsupported computed color: ${value}`);
    return match[1].split(',').slice(0, 3).map(part => Number(part.trim()) / 255);
  };
  const luminance = value => {
    const channels = rgb(value).map(channel => {
      const linear = channel <= 0.04045 ? channel / 12.92 : ((channel + 0.055) / 1.055) ** 2.4;
      return linear;
    });
    return 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
  };
  const [foreground, background] = [luminance(colors.foreground), luminance(colors.background)];
  const ratio = (Math.max(foreground, background) + 0.05) / (Math.min(foreground, background) + 0.05);
  expect(ratio, `Book Now foreground/background contrast is ${ratio.toFixed(2)}:1`).toBeGreaterThanOrEqual(4.5);
});


test('dark-surface secondary actions expose the intended white text and outline styles', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Dark-surface style contract is checked once');
  const selectors = [
    '.experience-hero .button-light', '.package-hero .button-light', '.about-cta .button-light',
    '.arrival-contact .button-light', '.restaurant-reserve .button-light', '.wide-feature .button-light',
    '.article-footer-cta .button-secondary', '.experience-cta .button-secondary'
  ];
  const candidates = new Set();
  for (const route of routes) {
    await page.goto(route, { waitUntil: 'domcontentloaded' });
    for (const selector of selectors) {
      const matches = await page.locator(selector).evaluateAll(elements => elements.filter(el => el.offsetParent !== null).map(el => ({
        selector: el.className, color: getComputedStyle(el).color, borderColor: getComputedStyle(el).borderTopColor,
        borderWidth: getComputedStyle(el).borderTopWidth, text: (el.textContent || '').trim()
      })));
      for (const item of matches) candidates.add(JSON.stringify({ route, ...item }));
    }
  }
  const failures = [...candidates].map(item => JSON.parse(item)).filter(item =>
    item.color !== 'rgb(255, 255, 255)' || Number.parseFloat(item.borderWidth) <= 0 || item.borderColor === 'rgba(0, 0, 0, 0)'
  );
  expect(failures, `Dark-surface secondary button style failures: ${JSON.stringify(failures, null, 2)}`).toEqual([]);
});


test('homepage room previews use registered room content and stable detail anchors', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Homepage room-preview consistency is checked once');
  await page.goto('/');
  const cards = page.locator('.home-room-card');
  await expect(cards).toHaveCount(3);

  const preview = await cards.evaluateAll(elements => elements.map(card => ({
    name: (card.querySelector('h3')?.textContent || '').trim(),
    alt: card.querySelector('img')?.getAttribute('alt') || '',
    href: card.querySelector('.home-room-detail-link')?.getAttribute('href') || '',
  })));
  for (const room of preview) {
    expect(room.name).not.toBe('');
    expect(room.alt).not.toBe('');
    expect(room.href).toMatch(/^room\.php#room-[a-z0-9-]+$/);
  }

  await page.goto('/room.php');
  for (const room of preview) {
    const anchor = room.href.split('#')[1];
    await expect(page.locator('#' + anchor)).toHaveCount(1);
  }
});


test('contact page presents direct booking and arrival paths beside the enquiry form', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Contact conversion path is checked once');
  await page.goto('/contact.php', { waitUntil: 'domcontentloaded' });
  const booking = page.locator('.contact-booking-button');
  await expect(booking).toHaveAttribute('href', await page.locator('.nav-book').getAttribute('href'));
  await expect(booking).toHaveAttribute('target', '_blank');
  await expect(booking).toHaveAttribute('rel', /noopener/);
  await expect(page.locator('.contact-arrival-link')).toHaveAttribute('href', 'direction.php');
  await expect(page.getByRole('heading', { name: 'Send an enquiry' })).toBeVisible();
});

test('rooftop menu CTA opens the in-page menu section', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Rooftop-to-menu journey is checked once');
  await page.goto('/roof.php');
  const menuLink = page.getByRole('link', { name: /^(?:View|Ask about) the menu$/ });
  await expect(menuLink).toHaveAttribute('href', '#menu');
  await menuLink.click();
  await expect(page).toHaveURL(/\/roof\.php#menu$/);
  await expect(page.locator('#menu')).toBeVisible();
  await expect(page.locator('#menu h2')).toHaveText('Our menu');
  await expect(page.locator('#menu [data-menu-booklet]')).toBeVisible();
  await expect(page.locator('#menu .restaurant-dish')).toHaveCount(142);
  await expect(page.locator('#menu [data-menu-page]:visible')).toHaveCount(1);
});


test('experience availability CTAs carry live tour context into the enquiry form', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Contextual enquiry journey is checked once');
  const scenarios = [
    {
      route: '/sunset-camel-safari.php',
      slug: 'sunset-camel-safari',
      title: 'Sunset Camel Safari in Jaisalmer',
    },
    {
      route: '/half-day-jaisalmer-tour.php',
      slug: 'half-day-jaisalmer-tour',
      title: 'Half-Day Guided Jaisalmer Tour',
    },
  ];

  for (const scenario of scenarios) {
    await page.goto(scenario.route, { waitUntil: 'domcontentloaded' });

    if (scenario.slug === 'half-day-jaisalmer-tour') {
      const quoteLinks = page.getByRole('link', { name: 'Ask on WhatsApp' });
      await expect(quoteLinks).toHaveCount(3);
      for (const link of await quoteLinks.all()) {
        await expect(link).toHaveAttribute('href', /^https:\/\/wa\.me\//);
        await expect(link).toHaveAttribute('target', '_blank');
        await expect(link).toHaveAttribute('rel', /noopener/);
        const message = await link.evaluate(element => new URL(element.href).searchParams.get('text') || '');
        expect(message).toContain(scenario.title);
        expect(message).toContain('current price');
      }
      continue;
    }

    await expect(page.locator('.experience-hero').getByRole('link', { name: 'Ask about availability' }))
      .toHaveAttribute('href', 'contact.php?experience=' + scenario.slug);
    await expect(page.getByRole('link', { name: 'Contact us' }))
      .toHaveAttribute('href', 'contact.php?experience=' + scenario.slug);

    await page.goto('/contact.php?experience=' + scenario.slug, { waitUntil: 'domcontentloaded' });
    await expect(page.locator('.contact-experience-context')).toContainText(scenario.title);
    await expect(page.locator('#message')).toHaveValue(new RegExp('about ' + scenario.title));
  }
});

test('public travel enquiries resolve from the registry; unknown and hub slugs do not', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Experience publication boundary is checked once');
  for (const [slug, title] of [
    ['explore-the-desert', 'Explore the Desert Your Way'],
    ['longewala-tour', 'Longewala Excursion Enquiry'],
    ['rajasthan-tours', 'Private Rajasthan Journeys'],
  ]) {
    await page.goto('/contact.php?experience=' + slug, { waitUntil: 'domcontentloaded' });
    await expect(page.locator('.contact-experience-context')).toContainText(title);
    await expect(page.locator('#message')).toHaveValue(new RegExp(title));
  }
  for (const slug of ['not-a-real-experience', 'desert-safari', 'guided-jaisalmer-tour']) {
    await page.goto('/contact.php?experience=' + slug, { waitUntil: 'domcontentloaded' });
    await expect(page.locator('.contact-experience-context')).toHaveCount(0);
    await expect(page.locator('#message')).toHaveValue('');
  }
});

test('Packages tour cards use nested section headings', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Packages heading hierarchy is checked once');
  await page.goto('/pack.php', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('main h1')).toHaveCount(1);
  await expect(page.locator('.experience-card h2')).toHaveCount(0);
  expect(await page.locator('.experience-card h3').count()).toBeGreaterThan(0);
});


test('room enquiry retains the selected room from detail card to contact form', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Room enquiry journey is checked once');
  await page.goto('/room.php', { waitUntil: 'domcontentloaded' });
  const cards = page.locator('.room-card');
  await expect(cards).toHaveCount(7);
  await expect(page.locator('.room-enquiry-link')).toHaveCount(7);

  const rooms = await cards.evaluateAll(elements => elements.map(card => ({
    slug: (card.id || '').replace(/^room-/, ''),
    name: (card.querySelector('h3')?.textContent || '').trim(),
  })));

  const bookingUrl = await page.locator('.nav-book').getAttribute('href');

  // Verify every room card while the browser is still on the Rooms page.
  for (const room of rooms) {
    expect(room.slug).toMatch(/^[a-z0-9-]+$/);
    expect(room.name).not.toBe('');
    const card = page.locator('#room-' + room.slug);
    await expect(card).toHaveCount(1);
    await expect(card.locator('.room-book')).toHaveAttribute('href', bookingUrl);
    await expect(card.locator('.room-book')).toHaveAttribute('target', '_blank');
    await expect(card.locator('.room-book')).toHaveAttribute('rel', /noopener/);
    await expect(card.locator('.room-enquiry-link')).toHaveAttribute('href', 'contact.php?room=' + room.slug);
    await expect(card.locator('.room-enquiry-link')).toHaveAttribute('aria-label', 'Ask about ' + room.name);
  }

  // Then verify every room-specific enquiry independently. These navigations
  // leave /room.php, so they must not be mixed into the room-card assertion loop.
  for (const room of rooms) {
    await page.goto('/contact.php?room=' + room.slug, { waitUntil: 'domcontentloaded' });
    await expect(page.locator('.contact-room-context')).toContainText(room.name);
    await expect(page.locator('#message')).toHaveValue(new RegExp('enquire about ' + room.name));
  }
});

test('arrival and dining contact links preserve their topic in the editable enquiry', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Arrival and dining enquiry routes are checked once');

  await page.goto('/direction.php', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('.arrival-contact a[href="contact.php?topic=arrival"]')).toContainText('Contact the hotel');
  await expect(page.locator('.final-cta a[href="contact.php?topic=arrival"]')).toContainText('Contact us');
  await expect(page.locator('.arrival-faq a[href="contact.php?topic=arrival"]')).toContainText(/arrival enquiry form/i);
  await page.goto('/contact.php?topic=arrival', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('.contact-topic-context')).toContainText('Arrival arrangements');
  await expect(page.locator('#message')).toHaveValue(/confirm arrival arrangements/);

  await page.goto('/roof.php', { waitUntil: 'domcontentloaded' });
  await expect(page.getByRole('link', { name: 'Contact the hotel' }).first())
    .toHaveAttribute('href', 'contact.php?topic=dining');
  await expect(page.locator('.roof-copy a[href="contact.php?topic=dining"]')).toHaveCount(1);

  await page.goto('/restaurant.php', { waitUntil: 'domcontentloaded' });
  await expect(page.getByRole('link', { name: 'Send a dining enquiry →', exact: true })).toHaveAttribute('href', 'contact.php?topic=dining');
  await expect(page.locator('#menu h2')).toHaveText('Our menu');
  await expect(page.locator('#menu .restaurant-note')).toHaveText('Prices in INR. Dishes and prices may change.');
  await expect(page.locator('#menu .restaurant-dish')).toHaveCount(142);

  await page.goto('/contact.php?topic=dining', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('.contact-topic-context')).toContainText('Rooftop dining');
  const diningMessage = page.locator('#message');
  await expect(diningMessage).toHaveValue(/enquire about a table at Garh Jaisal's Kitchen/);
  await expect(diningMessage).toHaveValue(/Preferred date: \[add date\]/);
  await expect(diningMessage).toHaveValue(/Preferred time: \[add time\]/);
  await expect(diningMessage).toHaveValue(/Number of guests: \[add number\]/);
  await expect(diningMessage).toHaveValue(/confirm current service hours, table availability/);
});

test('invalid enquiry context is ignored and a selected room takes precedence over a generic topic', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Context validation and precedence are checked once');

  for (const query of ['?room=not-a-room', '?topic=not-a-topic']) {
    await page.goto('/contact.php' + query, { waitUntil: 'domcontentloaded' });
    await expect(page.locator('.contact-room-context, .contact-topic-context')).toHaveCount(0);
    await expect(page.locator('#message')).toHaveValue('');
  }

  await page.goto('/contact.php?room=opium-room&topic=arrival', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('.contact-room-context')).toContainText('Opium Room');
  await expect(page.locator('.contact-topic-context')).toHaveCount(0);
  await expect(page.locator('#message')).toHaveValue(/enquire about Opium Room/);
});
