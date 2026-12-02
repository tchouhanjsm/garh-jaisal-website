const fs = require('node:fs');
const path = require('node:path');
const { test, expect } = require('@playwright/test');

function getSitemapEntries() {
  const sitemap = fs.readFileSync(path.join(__dirname, '../../sitemap.xml'), 'utf8');
  return [...sitemap.matchAll(/<loc>\s*(https?:\/\/[^<]+)\s*<\/loc>/gi)]
    .map(([, value]) => new URL(value.trim()))
    .filter(url => url.hostname === 'www.hotelgarhjaisal.com')
    .map(url => url.pathname || '/');
}

const routes = [...new Set(getSitemapEntries())];

test.describe('technical SEO metadata', () => {
  for (const route of routes) {
    test(`${route} has valid metadata and stays noindex locally`, async ({ page }, testInfo) => {
      test.skip(testInfo.project.name !== 'desktop-1280', 'SEO metadata is viewport-independent');

      const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
      expect(response, `No HTTP response for ${route}`).not.toBeNull();
      expect(response.status(), `Unexpected HTTP status for ${route}`).toBe(200);
      expect(response.request().redirectedFrom(), `Sitemap route must not redirect: ${route}`).toBeNull();

      await expect(page).toHaveTitle(/\S/);
      const titleText = (await page.title()).trim();
      expect(titleText.length, 'Internal title target is 30–60 characters for ' + route).toBeGreaterThanOrEqual(30);
      expect(titleText.length, 'Internal title target is 30–60 characters for ' + route).toBeLessThanOrEqual(60);

      const description = page.locator('head meta[name="description"]');
      await expect(description, 'Expected exactly one meta description').toHaveCount(1);
      await expect(description).toHaveAttribute('content', /\S/);
      const descriptionText = ((await description.getAttribute('content')) || '').trim();
      expect(descriptionText.length, 'Internal meta-description target is 120–160 characters for ' + route).toBeGreaterThanOrEqual(120);
      expect(descriptionText.length, 'Internal meta-description target is 120–160 characters for ' + route).toBeLessThanOrEqual(160);

      const canonical = page.locator('head link[rel="canonical"]');
      await expect(canonical, 'Expected exactly one canonical link').toHaveCount(1);
      const canonicalHref = await canonical.getAttribute('href');
      expect(canonicalHref, 'Canonical URL must be absolute HTTPS').toMatch(/^https:\/\//);
      const canonicalUrl = new URL(canonicalHref);
      expect(canonicalUrl.pathname, 'Canonical path must match the sitemap route').toBe(route);
      expect(canonicalHref, 'Canonical must equal the production sitemap URL').toBe('https://www.hotelgarhjaisal.com' + route);
      await expect(page.locator('head meta[property="og:url"]')).toHaveAttribute('content', canonicalHref);
      expect(canonicalUrl.search, 'Canonical URL should not include tracking/query parameters').toBe('');

      await expect(page.locator('main h1'), 'Expected one primary H1 inside main').toHaveCount(1);

      await expect(page.locator('head meta[name="robots"]')).toHaveAttribute('content', 'noindex,follow');

      const structuredData = await page.locator('script[type="application/ld+json"]').allTextContents();
      for (const [index, source] of structuredData.entries()) {
        expect(() => JSON.parse(source), `Invalid JSON-LD block ${index + 1} on ${route}`).not.toThrow();
      }
    });
  }
});

test('experience hubs render valid structured data and tour breadcrumbs', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Experience architecture checks run once');
  for (const route of ['/pack.php', '/desert-safari.php', '/guided-jaisalmer-tour.php', '/car-tours.php']) {
    const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
    expect(response).not.toBeNull();
    expect(response.status()).toBeLessThan(400);
    await expect(page.locator('main h1')).toHaveCount(1);
    if (route !== '/pack.php') {
      await expect(page.locator('nav[aria-label="Breadcrumb"]')).toBeVisible();
    }
    const blocks = await page.locator('script[type="application/ld+json"]').allTextContents();
    for (const source of blocks) {
      const parsed = JSON.parse(source);
      const graph = Array.isArray(parsed['@graph']) ? parsed['@graph'] : [];
      const breadcrumb = graph.find(node => node['@type'] === 'BreadcrumbList');
      if (route !== '/pack.php') {
        expect(breadcrumb, `Expected BreadcrumbList structured data on ${route}`).toBeTruthy();
      }
      if (breadcrumb) {
        expect(breadcrumb.itemListElement.length).toBeGreaterThanOrEqual(2);
        expect(breadcrumb.itemListElement[breadcrumb.itemListElement.length - 1].name).toBeTruthy();
      }
    }
  }
});

test('Packages hub presents two clear, responsive experience categories', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Category architecture checks run once');
  const response = await page.goto('/pack.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);

  await expect(page.locator('#experience-categories')).toBeVisible();
  const categories = page.locator('#experience-categories .package-category-card');
  await expect(categories).toHaveCount(2);
  await expect(categories.nth(0)).toContainText('Explore the Thar Desert');
  await expect(categories.nth(0).locator('a')).toHaveAttribute('href', 'desert-safari.php');
  await expect(categories.nth(1)).toContainText('Discover Jaisalmer');
  await expect(categories.nth(1).locator('a')).toHaveAttribute('href', 'car-tours.php');

  const heroLink = page.locator('.package-hero-content a[href="#experience-categories"]');
  await expect(heroLink).toContainText('Compare tours');
  await expect(page.locator('#experience-categories')).toHaveCSS('scroll-margin-top', '96px');
});


test('Packages hub keeps a concise category-first discovery sequence', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Packages layout sequence checks run once');
  const response = await page.goto('/pack.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);

  await expect(page.locator('.packages-intro')).toHaveCount(0);
  await expect(page.locator('#experience-categories')).toBeVisible();
  await expect(page.locator('#desert-options')).toBeVisible();
  await expect(page.locator('#city-options')).toBeVisible();
  await expect(page.locator('#plan-by-time')).toBeVisible();
  await expect(page.locator('.packages-cta')).toBeVisible();

  const sequence = await page.locator('main > section').evaluateAll(sections =>
    sections.map(section => section.id || section.classList[0])
  );
  const positions = ['experience-categories', 'desert-options', 'city-options', 'plan-by-time']
    .map(id => sequence.indexOf(id));
  expect(positions.every(position => position >= 0)).toBeTruthy();
  expect(positions).toEqual([...positions].sort((a, b) => a - b));

  const quickCompare = page.locator('.experience-quick-compare');
  await expect(quickCompare.getByRole('listitem')).toHaveCount(5);
  await expect(quickCompare.locator('a[href="sunset-camel-safari.php"]')).toBeVisible();
  await expect(quickCompare).toContainText('Back in Jaisalmer the same evening.');
  await expect(quickCompare).toContainText('Swiss Deluxe Tent');

  const categoryLinks = page.locator('#experience-categories .package-category-link');
  await expect(categoryLinks).toHaveCount(2);
  await expect(categoryLinks.nth(0)).toHaveAttribute('href', 'desert-safari.php');
  await expect(categoryLinks.nth(1)).toHaveAttribute('href', 'car-tours.php');
  await expect(page.locator('#desert-options .experience-card').first()).toBeVisible();
  await expect(page.locator('#city-options .experience-card').first()).toBeVisible();
});

test('home page exposes clear primary discovery paths', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Home discovery checks run once');
  const response = await page.goto('/', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  const discovery = page.locator('.home-discovery');
  await expect(discovery).toBeVisible();
  await expect(discovery.locator('a')).toHaveCount(3);
  await expect(discovery.locator('a[href="room.php"]')).toContainText('Stay inside the Fort');
  await expect(discovery.locator('a[href="pack.php"]')).toContainText('Plan an experience');
  await expect(discovery.locator('a[href="restaurant.php"]')).toContainText('Dine on the rooftop');
});

test('home page surfaces fort arrival constraints and keeps key discovery sections addressable', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Homepage content architecture checks run once');
  const response = await page.goto('/', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);

  const arrivalNote = page.locator('.home-arrival-note');
  await expect(arrivalNote).toBeVisible();
  await expect(arrivalNote.getByRole('heading', { name: 'Arriving inside the fort' })).toBeVisible();
  await expect(arrivalNote).toContainText('Vehicles cannot enter Jaisalmer Fort');
  await expect(arrivalNote).toContainText('Walk from Fort Parking');
  await expect(arrivalNote).not.toContainText('7:00 AM–10:30 PM');
  await expect(arrivalNote.getByRole('link', { name: 'Read the arrival guide' })).toHaveAttribute('href', 'direction.php');
  await expect(arrivalNote.getByRole('link', { name: 'send an arrival enquiry' }))
    .toHaveAttribute('href', 'contact.php?topic=arrival');

  for (const [id, heading] of [
    ['rooms-preview', 'Find your room inside the Fort.'],
    ['rooftop-dining', 'Rooftop dining, with the Golden City around you.'],
    ['desert-experiences', 'From the Fort to the open Thar.'],
    ['arrival-guide', 'Arriving at the fort is part of the experience.'],
    ['property-gallery', 'A glimpse of Garh Jaisal and its surroundings.'],
  ]) {
    const section = page.locator(`#${id}`);
    await expect(section, `Expected homepage section #${id}`).toHaveCount(1);
    await expect(section.getByRole('heading', { name: heading })).toBeVisible();
  }

  const bookingLink = page.locator('.hero-content a.button-primary');
  await expect(bookingLink).toBeVisible();
  await expect(bookingLink).toHaveAttribute('href', /\S/);
  await expect(bookingLink).toHaveAttribute('target', '_blank');
  await expect(bookingLink).toHaveAttribute('rel', /noopener/);
});

test('the stay-inside-the-fort guide is reachable from Home and Rooms', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Direct-stay discovery checks run once');

  const cases = [
    { route: '/', selector: '.final-cta-guide-link' },
    { route: '/room.php', selector: '.rooms-cta-guide-link' },
  ];

  for (const item of cases) {
    const response = await page.goto(item.route, { waitUntil: 'domcontentloaded' });
    expect(response, `No HTTP response for ${item.route}`).not.toBeNull();
    expect(response.status(), `Unexpected status for ${item.route}`).toBeLessThan(400);

    const guideLink = page.locator(item.selector);
    await expect(guideLink, `Expected guide link on ${item.route}`).toBeVisible();
    await expect(guideLink).toHaveAttribute('href', 'book-rooms-in-jaisalmer.php');
    await expect(guideLink).toContainText('Read our guide to staying inside Jaisalmer Fort');

    await guideLink.click();
    await expect(page).toHaveURL(/\/book-rooms-in-jaisalmer\.php$/);
    await expect(page.locator('main h1')).toContainText('Staying inside Jaisalmer Fort');
  }
});

test('rooms page floor navigation targets each rendered room section', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Room floor navigation checks run once');
  const response = await page.goto('/room.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  const nav = page.locator('.rooms-floor-nav');
  await expect(nav).toBeVisible();
  const links = nav.locator('.rooms-floor-nav-links a');
  const count = await links.count();
  expect(count).toBeGreaterThan(0);
  for (let i = 0; i < count; i += 1) {
    const href = await links.nth(i).getAttribute('href');
    expect(href).toMatch(/^#rooms-[a-z0-9-]+$/);
    await expect(page.locator(href)).toHaveCount(1);
  }
  await expect(nav.locator('.rooms-floor-nav-book')).toHaveAttribute('target', '_blank');
  await expect(nav.locator('.rooms-floor-nav-book')).toHaveAttribute('rel', /noopener/);
});



test('Rooms page presents all registered rooms with useful comparison and booking paths', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Room directory content checks run once');
  const response = await page.goto('/room.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);

  await expect(page.getByRole('heading', { level: 1, name: 'Find your room inside Jaisalmer Fort.' })).toBeVisible();
  const roomSummary = page.locator('.rooms-hero-summary');
  const roomFacts = roomSummary.locator('dl.at-a-glance');
  await expect(roomFacts).toBeVisible();
  await expect(roomFacts.locator('.at-a-glance__item')).toHaveCount(4);
  await expect(roomFacts.locator('dt')).toHaveText([
    'Booking category',
    'Floor layout',
    'Room facilities',
    'Bed and occupancy',
  ]);
  await expect(roomFacts.locator('dd').nth(0)).toHaveText('Heritage Room');
  await expect(roomFacts.locator('dd').nth(1)).toHaveText('Ground floor and first floor');
  await expect(roomFacts.locator('dd').nth(2)).toHaveText('Vary by room');
  await expect(roomFacts.locator('dd').nth(3)).toHaveText('King-size bed · Up to 2 guests');
  await expect(page.locator('#room-directory')).toHaveCount(1);
  await expect(page.getByRole('heading', { level: 2, name: 'Choose the room that feels right.' })).toBeVisible();

  const cards = page.locator('.room-card');
  await expect(cards).toHaveCount(7);
  const expectedNames = [
    'Sweet Purple Room',
    'Rising Sun Room',
    'Scarlet Room',
    'Opium Room',
    'Red Maharani Room',
    'Green Room',
    'BlueSky Room',
  ];
  for (const name of expectedNames) {
    const card = cards.filter({ has: page.getByRole('heading', { level: 3, name, exact: true }) });
    await expect(card, `Expected registered room card: ${name}`).toHaveCount(1);
    const photoAltTexts = await card.locator('img').evaluateAll(images => images.map(image => image.getAttribute('alt')));
    expect(photoAltTexts.length, `${name}: room photos should exist`).toBeGreaterThan(0);
    expect(
      photoAltTexts.every(alt => typeof alt === 'string' && alt.trim() !== ''),
      `${name}: every room photo should have descriptive alt text`
    ).toBe(true);
    await expect(card.locator('.room-features li').first()).toBeVisible();
    await expect(card.getByRole('link', { name: 'Check availability in the Heritage Room category' })).toHaveAttribute('href', /\S/);
  }

  const floorLinks = page.locator('.rooms-floor-nav-links a');
  await expect(floorLinks).toHaveCount(2);
  await expect(floorLinks.nth(0)).toContainText('Ground Floor');
  await expect(floorLinks.nth(0)).toContainText('3 rooms');
  await expect(floorLinks.nth(1)).toContainText('First Floor');
  await expect(floorLinks.nth(1)).toContainText('4 rooms');

  const bookingHref = await page.locator('.rooms-floor-nav-book').getAttribute('href');
  expect(bookingHref).toMatch(/\S/);
  await expect(page.locator('.rooms-hero-actions a.button-primary')).toHaveAttribute('href', bookingHref);
  await expect(page.locator('.rooms-hero-actions a.button-primary')).toHaveAttribute('target', '_blank');
  await expect(page.locator('.rooms-hero-actions a.button-primary')).toHaveAttribute('rel', /noopener/);
  for (let index = 0; index < await cards.count(); index += 1) {
    const bookingLink = cards.nth(index).getByRole('link', { name: 'Check availability in the Heritage Room category' });
    await expect(bookingLink).toHaveAttribute('href', bookingHref);
    await expect(bookingLink).toHaveAttribute('target', '_blank');
    await expect(bookingLink).toHaveAttribute('rel', /noopener/);
  }
});

test('Rooms card grid adapts to the active viewport without clipping', async ({ page }) => {
  const response = await page.goto('/room.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  const grids = page.locator('.rooms-floor .room-grid');
  await expect(grids).toHaveCount(2);
  const viewportWidth = page.viewportSize().width;
  for (let index = 0; index < await grids.count(); index += 1) {
    const layout = await grids.nth(index).evaluate(element => ({
      columns: getComputedStyle(element).gridTemplateColumns.trim().split(/\s+/).length,
      scrollWidth: element.scrollWidth,
      clientWidth: element.clientWidth,
    }));
    expect(layout.scrollWidth, `Room grid ${index + 1} should not overflow its own container`)
      .toBeLessThanOrEqual(layout.clientWidth + 1);
    expect(layout.columns, `Unexpected room grid column count at ${viewportWidth}px`)
      .toBe(viewportWidth <= 760 ? 1 : 2);
  }
});

test('Car & City discovery paths remain connected without retiring legacy URLs', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Information architecture checks run once');
  const cases = [
    {
      route: '/car-tours.php',
      links: [
        ['View guided city tours', '/guided-jaisalmer-tour.php'],
        ['Explore the Fort walk', '/city-tour.php'],
        ['Ask about car arrangements', '/car-rental.php'],
      ],
    },
    {
      route: '/car-rental.php',
      links: [['Car & City Tours', '/car-tours.php']],
    },
    {
      route: '/city-tour.php',
      links: [['Car & City Tours', '/car-tours.php']],
    },
    {
      route: '/camping.php',
      links: [['Desert Tours', '/desert-safari.php']],
    },
    {
      route: '/desert-safari.php',
      links: [['camping', '/camping.php']],
    },
  ];

  for (const item of cases) {
    const response = await page.goto(item.route, { waitUntil: 'domcontentloaded' });
    expect(response, `No HTTP response for ${item.route}`).not.toBeNull();
    expect(response.status(), `Unexpected HTTP status for ${item.route}`).toBeLessThan(400);

    for (const [label, href] of item.links) {
      const matchingLinks = await page.locator('main a[href]').evaluateAll((anchors, expected) =>
        anchors.filter(anchor => {
          const target = new URL(anchor.getAttribute('href'), document.baseURI);
          return target.pathname === expected.href && anchor.textContent.includes(expected.label);
        }).length,
        { href, label }
      );
      expect(
        matchingLinks,
        `Expected ${item.route} to link to ${label} (${href})`
      ).toBeGreaterThan(0);
    }
  }
});

test('restored travel enquiry routes are discoverable without claiming confirmed itineraries', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Publication checks run once');
  for (const route of ['/explore-the-desert.php', '/longewala-tour.php', '/rajasthan-tours.php']) {
    expect(getSitemapEntries()).toContain(route);
    const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
    expect(response.status()).toBe(200);
    await expect(page.locator('main h1')).toBeVisible();
    expect(new URL(await page.locator('link[rel=canonical]').getAttribute('href')).pathname).toBe(route);
    await expect(page.locator('#experience-details-title')).toHaveText('What to discuss');
    await expect(page.locator('.experience-enquiry-note')).toContainText('not a confirmed booking');
    await expect(page.locator('main')).not.toContainText(/NEEDS OWNER INPUT|Draft tour page/);
  }
  await page.goto('/pack.php');
  for (const route of ['explore-the-desert.php', 'longewala-tour.php', 'rajasthan-tours.php']) {
    await expect(page.locator('main a[href="'+route+'"]').first()).toBeAttached();
  }
  await page.goto('/guided-jaisalmer-tour.php');
  await expect(page.locator('#guided-options .experience-card')).toHaveCount(2);
  await expect(page.locator('#guided-options a[href="rajasthan-tours.php"], #guided-options a[href="longewala-tour.php"]')).toHaveCount(0);
  await page.goto('/desert-safari.php');
  await expect(page.locator('#desert-options .experience-card a[href="explore-the-desert.php"]')).toBeVisible();
  await page.goto('/custom-itinerary.php?idea=golden-city');
  await expect(page.locator('#custom-places')).toHaveValue(/Golden City Escape/);
  await page.goto('/custom-itinerary.php?idea=%3Cscript%3E');
  await expect(page.locator('#custom-places')).toHaveValue('');
});

test('high-intent routes expose three contextual internal planning links', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Planning path contracts run once');
  const planningRoutes = [
    '/book-rooms-in-jaisalmer.php',
    '/room.php',
    '/pack.php',
    '/direction.php',
    '/roof.php',
    '/restaurant.php',
    '/about.php',
    '/contact.php',
    '/desert-safari.php',
    '/guided-jaisalmer-tour.php',
    '/city-tour.php',
  ];

  for (const route of planningRoutes) {
    const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
    expect(response, `No HTTP response for ${route}`).not.toBeNull();
    expect(response.status(), `Unexpected HTTP status for ${route}`).toBeLessThan(400);

    const section = page.locator('main section.planning-path');
    await expect(section, `Expected one contextual planning section on ${route}`).toHaveCount(1);
    await expect(section).toBeVisible();
    await expect(section.locator('h2')).toHaveCount(1);
    await expect(section.locator('nav[aria-label="Related planning pages"] a')).toHaveCount(3);

    const hrefs = await section.locator('nav[aria-label="Related planning pages"] a').evaluateAll(links =>
      links.map(link => link.getAttribute('href') || '')
    );
    expect(new Set(hrefs).size, `Planning destinations should be distinct on ${route}`).toBe(3);
    expect(
      hrefs.every(href =>
        /^[a-z0-9-]+/.test(href)
        && (href.endsWith('.php') || href.includes('.php?'))
        && !href.startsWith('//')
        && !href.startsWith('http')
        && !href.includes('#')
      ),
      `Planning links must stay on internal PHP routes on ${route}`
    ).toBeTruthy();
  }
});

// Audit rendered same-site links across the public registry; no external navigation or POST.
test('public sitemap pages have reachable internal destinations and anchors', async ({ page, baseURL }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Sitewide route audit runs once');
  test.setTimeout(180000);
  const origin = new URL(baseURL).origin;
  const allowedHosts = new Set([new URL(baseURL).hostname, 'www.hotelgarhjaisal.com', 'hotelgarhjaisal.com']);
  await page.route('**/*', route => {
    const url = new URL(route.request().url());
    return url.origin !== origin || ['image', 'font', 'media'].includes(route.request().resourceType()) ? route.abort() : route.continue();
  });
  const ids = new Map();
  const links = [];
  const faults = [];
  const external = new Map();
  const assets = new Map();
  let sourcePage = '';
  page.on('response', response => {
    const url = new URL(response.url());
    if (url.origin !== origin || !['stylesheet', 'script', 'font', 'image'].includes(response.request().resourceType())) return;
    if (response.status() >= 400) faults.push(sourcePage + ' → ' + url.pathname + ' asset returned ' + response.status());
  });
  for (const path of routes) {
    sourcePage = path;
    const response = await page.goto(path, { waitUntil: 'domcontentloaded' });
    if (!response || response.status() !== 200) { faults.push(path + ' returned ' + response?.status()); continue; }
    if (response.request().redirectedFrom()) { faults.push(path + ' redirected unexpectedly'); continue; }
    const snapshot = await page.evaluate(() => ({
      ids: Array.from(document.querySelectorAll('[id], a[name]'), node => node.id || node.getAttribute('name')),
      hrefs: Array.from(document.querySelectorAll('a[href]'), node => node.getAttribute('href')),
      assets: Array.from(document.querySelectorAll('img[src], script[src], link[rel="stylesheet"][href], source[src], video[poster]'), node =>
        node.getAttribute('src') || node.getAttribute('href') || node.getAttribute('poster'))
    }));
    ids.set(path, new Set(snapshot.ids));
    for (const raw of snapshot.assets) {
      if (!raw) continue;
      let target;
      try { target = new URL(raw, new URL(path, origin)); } catch { continue; }
      if (!['http:', 'https:'].includes(target.protocol) || !allowedHosts.has(target.hostname)) continue;
      if (!assets.has(target.pathname)) assets.set(target.pathname, new Set());
      assets.get(target.pathname).add(path);
    }
    for (const raw of snapshot.hrefs) {
      if (!raw || raw === '#') continue;
      let target;
      try { target = new URL(raw, new URL(path, origin)); } catch { continue; }
      if (!['http:', 'https:'].includes(target.protocol)) continue;
      if (!allowedHosts.has(target.hostname)) {
        // Inventory only; no third-party requests or private query values in the evidence.
        const destination = target.origin + target.pathname;
        if (!external.has(destination)) external.set(destination, new Set());
        external.get(destination).add(path);
        continue;
      }
      if (target.pathname !== '/' && !target.pathname.endsWith('.php')) continue;
      links.push({ from: path, target });
    }
  }
  const checked = new Set(ids.keys());
  const checkedQueryAnchors = new Set();
  for (const { from, target } of links) {
    if (!checked.has(target.pathname)) {
      checked.add(target.pathname);
      const response = await page.request.get(target.pathname, { maxRedirects: 0 });
      if (response.status() >= 400) faults.push(from + ' → ' + target.pathname + ' returned ' + response.status());
    }
    // Only published pages are safe to render with query parameters.
    // Form actions and non-public routes are never exercised with query data here.
    if (target.hash && target.search && routes.includes(target.pathname)) {
      const key = target.pathname + target.search;
      if (!checkedQueryAnchors.has(key)) {
        checkedQueryAnchors.add(key);
        const response = await page.goto(key, { waitUntil: 'domcontentloaded' });
        if (!response || response.status() !== 200 || response.request().redirectedFrom()) {
          faults.push(from + ' → ' + target.pathname + ' query route did not return a direct 200');
        } else {
          const anchors = await page.locator('[id], a[name]').evaluateAll(nodes => nodes.map(node => node.id || node.getAttribute('name')));
          ids.set(key, new Set(anchors));
        }
      }
    }
    const anchorKey = target.pathname + target.search;
    if (target.hash && ids.has(anchorKey)) {
      let fragment;
      try { fragment = decodeURIComponent(target.hash.slice(1)); } catch {
        faults.push(from + ' → ' + target.pathname + target.hash + ' malformed anchor encoding');
        continue;
      }
      if (fragment && !ids.get(anchorKey).has(fragment)) faults.push(from + ' → ' + target.pathname + target.hash + ' missing anchor');
    }
  }
  // Check declared local assets without downloading all photos in this audit.
  // Browser image/decode coverage remains in the existing visual suite.
  const root = path.resolve(__dirname, '../..');
  for (const [asset, sources] of assets) {
    let local;
    try { local = path.resolve(root, '.' + decodeURIComponent(asset)); } catch {
      faults.push(asset + ' has invalid URL encoding');
      continue;
    }
    if (!local.startsWith(root + path.sep) || !fs.existsSync(local) || !fs.statSync(local).isFile()) {
      faults.push([...sources].join(', ') + ' → ' + asset + ' missing local asset');
    }
  }
  // Classify root PHP files not represented by the public sitemap without
  // executing unknown handlers (including private and legacy endpoints).
  const nonSitemapRoutes = fs.readdirSync(root, { withFileTypes: true })
    .filter(entry => entry.isFile() && entry.name.endsWith('.php') && !routes.includes('/' + entry.name))
    .map(entry => ({ route: '/' + entry.name, linkedFromPublicPages: links.filter(link => link.target.pathname === '/' + entry.name).map(link => link.from).filter((value, i, all) => all.indexOf(value) === i) }));
  const report = {
    pages: routes.length, localAssetCount: assets.size, nonSitemapRoutes, checkedDestinations: checked.size, queryAnchorPages: checkedQueryAnchors.size,
    links: links.length, faults: [...new Set(faults)],
    externalDestinations: [...external].map(([destination, sources]) => ({ destination, sources: [...sources] })),
  };
  const reportDir = path.join(process.cwd(), 'artifacts', 'seo-inventory');
  fs.mkdirSync(reportDir, { recursive: true });
  fs.writeFileSync(path.join(reportDir, 'internal-route-audit.json'), JSON.stringify(report, null, 2));
  await testInfo.attach('internal-route-audit', { body: JSON.stringify(report, null, 2), contentType: 'application/json' });
  expect([...new Set(faults)]).toEqual([]);
});

// Verify the actual guest-facing CTA resolves to its allowlisted contact context.
test('Car and City Tours enquiry preserves the intended topic', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Context route is viewport independent');
  await page.goto('/car-tours.php');
  await page.locator('.package-hero a[href="contact.php?topic=city-tour"]').click();
  await expect(page.locator('.contact-topic-context')).toContainText('Jaisalmer city tour and car arrangements');
  await expect(page.locator('#message')).toHaveValue(/Preferred option:.*Fort walk/);
});
