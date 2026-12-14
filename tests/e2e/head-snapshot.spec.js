const fs = require('node:fs');
const path = require('node:path');
const { test, expect } = require('@playwright/test');
const { getSitemapRoutes, REPOSITORY_ROOT } = require('./helpers/sitemap-routes');

const FIXTURE_PATH = path.join(REPOSITORY_ROOT, 'tests/fixtures/head-snapshot.json');
const ARTIFACT_PATH = path.join(REPOSITORY_ROOT, 'artifacts/head-snapshot/head-snapshot.json');
// The three formerly unpublished routes are now explicit enquiry-only public pages.
const DRAFT_AND_HIDDEN_ROUTES = [];
const RESTORED_ROUTES = ['/longewala-tour.php', '/rajasthan-tours.php', '/explore-the-desert.php'];

// New routes remain covered by their own SEO and visible content tests.
const ROUTES_ADDED_AFTER_FROZEN_HEAD_BASELINE = [
  ...RESTORED_ROUTES,
  '/jaisalmer-3-day-itinerary.php',
  '/jaisalmer-honeymoon-guide.php',
  '/catalogue.php',
  '/custom-itinerary.php',
  '/privacy.php',
  '/booking-policy.php',
  '/best-time-to-visit-jaisalmer.php',
  '/how-to-reach-jaisalmer.php',
  '/how-to-reach-jaisalmer-ja.php',
  '/india-esim-guide.php',
  '/golden-triangle-jaisalmer-guide.php',
  '/rajasthan-travel-guide.php',
  '/first-trip-to-india-guide.php',
  '/jaipur-travel-guide.php',
  '/jodhpur-travel-guide.php',
  '/udaipur-travel-guide.php',
  '/jaisalmer-history-guide.php',
  '/top-rajasthan-palaces.php',
  '/jaisalmer-desert-safari-packing-list.php',
  '/jaisalmer-havelis-guide.php',
  '/jaisalmer-food-guide.php',
  '/jaisalmer-beyond-the-fort-guide.php',
  '/jaisalmer-markets-and-crafts-guide.php',
  '/heritage-rickshaw-tours.php',
];

async function captureHead(page, route, expectedStatus = 'success') {
  const response = await page.goto(route, { waitUntil: 'domcontentloaded', timeout: 20_000 });
  expect(response, 'No HTTP response for ' + route).not.toBeNull();
  if (expectedStatus === 404) {
    expect(response.status(), 'Private or unpublished route must return 404: ' + route).toBe(404);
  } else {
    expect(response.status(), 'Unexpected status for ' + route).toBeLessThan(400);
  }

  const snapshot = await page.evaluate(({ route }) => {
    // Migrated pages now emit the shared Hotel and WebSite graph roots from
    // page-head.php. Keep the frozen fixture focused on the page-specific
    // schema from before migration; the next test asserts these shared nodes.
    const readMeta = selector => {
      const element = document.querySelector(selector);
      return element ? element.getAttribute('content') : null;
    };

    const social = Array.from(document.querySelectorAll('meta[property^="og:"], meta[name^="twitter:"]'))
      .map(element => ({
        key: element.getAttribute('property') || element.getAttribute('name') || '',
        content: element.getAttribute('content') || '',
      }))
      .sort((left, right) => left.key.localeCompare(right.key) || left.content.localeCompare(right.content));

    const jsonLdTypes = [];
    const siteBase = new URL('/', document.querySelector('link[rel="canonical"]')?.href || window.location.href).href;
    const ignoreSharedRootsForBaseline = [
      '/about.php',
      '/room.php',
      '/contact.php',
      '/direction.php',
      '/gallery.php',
      '/pack.php',
      '/desert-safari.php',
      '/car-tours.php',
      '/guided-jaisalmer-tour.php',
      '/camping.php',
      '/car-rental.php',
      '/city-tour.php',
      '/book-rooms-in-jaisalmer.php',
      '/roof.php',
      '/blog.php',
      '/jaisalmer-fort-guide.php',
      '/desert-safari-guide.php',
      '/jaisalmer-2-day-itinerary.php',
      '/cultural-safari.php',
      '/sleep-under-the-stars.php',
      '/sunset-camel-safari.php',
      '/swiss-tent-safari.php',
    ].includes(route);
    const sharedRootIds = new Set([siteBase + '#hotel', siteBase + '#website']);
    let invalidJsonLdScripts = 0;
    const visitJsonLd = value => {
      if (Array.isArray(value)) {
        value.forEach(visitJsonLd);
        return;
      }
      if (!value || typeof value !== 'object') {
        return;
      }
      if (ignoreSharedRootsForBaseline && sharedRootIds.has(value['@id'])) {
        return;
      }
      // These exact Sprint 29 nodes did not exist in the frozen pre-refactor
      // fixture. Their visible/schema parity is asserted in schema-fidelity.spec.js.
      // Keep this allowlist ID-specific: unrelated JSON-LD changes must still fail.
      const sprint29SchemaNodeIds = new Set([
        siteBase + 'contact.php#breadcrumb',
        siteBase + 'direction.php#breadcrumb',
        siteBase + 'direction.php#webpage',
      ]);
      if (sprint29SchemaNodeIds.has(value['@id'])) {
        return;
      }
      // HotelRoom nodes on /room.php are intentionally tested against the
      // live room registry in schema-fidelity.spec.js, not the frozen baseline.
      if (route === '/room.php' && value['@type'] === 'HotelRoom') {
        return;
      }
      if (value['@type']) {
        const values = Array.isArray(value['@type']) ? value['@type'] : [value['@type']];
        values.forEach(type => jsonLdTypes.push(String(type)));
      }
      Object.values(value).forEach(visitJsonLd);
    };

    for (const script of document.querySelectorAll('script[type="application/ld+json"]')) {
      try {
        visitJsonLd(JSON.parse(script.textContent || 'null'));
      } catch {
        invalidJsonLdScripts += 1;
      }
    }

    // The shared bootstrap supplies IDs from configuration instead of spelling
    // out one literal gtag('config', ...) call per destination.
    const gtagConfigIds = (window.dataLayer || [])
      .filter(event => event[0] === 'config' && typeof event[1] === 'string')
      .map(event => event[1]);

    return {
      title: document.querySelector('title')?.textContent?.trim() || null,
      description: readMeta('meta[name="description"]'),
      canonical: document.querySelector('link[rel="canonical"]')?.href || null,
      robots: readMeta('meta[name="robots"]'),
      social,
      jsonLdTypes: jsonLdTypes.sort(),
      invalidJsonLdScripts,
      gtagScriptCount: document.querySelectorAll('script[src*="googletagmanager.com/gtag/js"]').length,
      gtagConfigIds,
    };
  }, { route });

  return { route, status: response.status(), ...snapshot };
}


function normalizeSocialImageValues(snapshot) {
  // The snapshot and frozen fixture are compact snapshots whose string table
  // may still contain now-unreferenced social-image URLs. Rebuild the table
  // from referenced values after replacing reviewed social-image URLs. New image-alt
  // tags are filtered from this frozen legacy baseline above because the dedicated
  // route-complete social metadata contract tests their presence and content.
  const source = JSON.parse(JSON.stringify(snapshot));
  const sourceStrings = source.strings || [];
  const imageKeys = new Set(['og:image', 'twitter:image']);
  const placeholder = '[reviewed social image asset]';
  const strings = [];
  const stringIndexes = new Map();

  const internValue = value => {
    if (value === null || value === undefined) return null;
    if (!stringIndexes.has(value)) {
      stringIndexes.set(value, strings.length);
      strings.push(value);
    }
    return stringIndexes.get(value);
  };
  const internIndex = index => {
    if (index === null || index === undefined) return null;
    const value = sourceStrings[index];
    if (typeof value !== 'string') {
      throw new TypeError('Snapshot string reference is invalid.');
    }
    return internValue(value);
  };

  const normalized = {
    schemaVersion: source.schemaVersion,
    strings,
    sitemapRoutes: (source.sitemapRoutes || []).map(internIndex),
    pageHeads: (source.pageHeads || []).map(head => [
      internIndex(head[0]),
      internIndex(head[1]),
      internIndex(head[2]),
      internIndex(head[3]),
      internIndex(head[4]),
      (head[5] || [])
        // Accessible image descriptions and intrinsic Open Graph image dimensions/type are checked by dedicated route-wide media tests; keep the frozen legacy baseline focused on its reviewed historical fields rather than treating these intentional additions as drift.
        .filter(tag => !['og:image:alt', 'twitter:image:alt', 'og:image:width', 'og:image:height', 'og:image:type'].includes(sourceStrings[tag[0]]))
        .map(tag => {
        const key = sourceStrings[tag[0]];
        const contentIndex = imageKeys.has(key)
          ? internValue(placeholder)
          : internIndex(tag[1]);
        return [internIndex(tag[0]), contentIndex];
      }),
      // ImageObject is now explicitly emitted for reviewed hero media and
      // is independently validated by editorial-media-readiness.spec.js.
      (head[6] || []).filter(type => sourceStrings[type] !== 'ImageObject').map(internIndex),
      head[7],
      head[8],
      (head[9] || []).map(internIndex),
    ]),
    draftAndHiddenPages: (source.draftAndHiddenPages || []).map(page => [
      internIndex(page[0]),
      internIndex(page[1]),
      internIndex(page[2]),
      page[3] ?? null,
    ]),
  };

  return normalized;
}

function compactSnapshot(snapshot) {
  const strings = [];
  const stringIndexes = new Map();
  const intern = value => {
    if (value === null || value === undefined) return null;
    if (typeof value !== 'string') {
      throw new TypeError('Head snapshot string table only accepts strings or null.');
    }
    if (!stringIndexes.has(value)) {
      stringIndexes.set(value, strings.length);
      strings.push(value);
    }
    return stringIndexes.get(value);
  };

  return {
    schemaVersion: 2,
    strings,
    sitemapRoutes: snapshot.sitemapRoutes.map(intern),
    pageHeads: snapshot.pageHeads.map(head => [
      intern(head.route),
      intern(head.title),
      intern(head.description),
      intern(head.canonical),
      intern(head.robots),
      head.social.map(tag => [intern(tag.key), intern(tag.content)]),
      head.jsonLdTypes.map(intern),
      head.invalidJsonLdScripts,
      head.gtagScriptCount,
      head.gtagConfigIds.map(intern),
    ]),
    draftAndHiddenPages: snapshot.draftAndHiddenPages.map(page => [
      intern(page.route),
      intern(page.title),
      intern(page.robots),
      page.status,
    ]),
  };
}

test('sitemap head output matches the reviewed public-page metadata baseline', async ({ browser }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'SEO head snapshot is captured once on desktop-1280');
  test.setTimeout(240_000);

  const context = await browser.newContext({
    baseURL: testInfo.project.use.baseURL,
    viewport: { width: 1280, height: 800 },
    deviceScaleFactor: 1,
  });
  // Measure server-rendered head output only. Third-party gtag.js can mutate the
  // document by adding another script element after navigation; that runtime side
  // effect is not part of the page's emitted HTML and makes this snapshot flaky.
  await context.route('https://www.googletagmanager.com/**', route => route.abort());
  const page = await context.newPage();
  const sitemapRoutes = getSitemapRoutes();
  const pageHeads = [];
  const draftAndHiddenPages = [];

  try {
    expect(sitemapRoutes.length, 'Sitemap must contain public routes').toBeGreaterThan(0);

    for (const route of sitemapRoutes) {
      pageHeads.push(await captureHead(page, route));
    }

    for (const route of RESTORED_ROUTES) {
      const restored = pageHeads.find(head => head.route === route);
      expect(restored, route + ': restored route is in sitemap').toBeDefined();
      expect(restored.status).toBe(200);
      expect(restored.canonical).toBe('https://www.hotelgarhjaisal.com' + route);
      expect(restored.title).toBeTruthy();
      expect(restored.description).toBeTruthy();
      expect(restored.invalidJsonLdScripts).toBe(0);
    }
    for (const route of DRAFT_AND_HIDDEN_ROUTES) {
      const head = await captureHead(page, route, 404);
      draftAndHiddenPages.push({
        route: head.route,
        status: head.status,
        title: head.title,
        robots: head.robots,
      });
    }
  } finally {
    await context.close();
  }

  const snapshot = {
    schemaVersion: 1,
    sitemapRoutes,
    pageHeads,
    draftAndHiddenPages,
  };

  expect(
    fs.existsSync(FIXTURE_PATH),
    'Missing reviewed public-page metadata fixture; commit it alongside deliberate metadata changes.'
  ).toBe(true);
  const expected = JSON.parse(fs.readFileSync(FIXTURE_PATH, 'utf8'));
  // This reviewed baseline includes approved copy changes on existing routes. Keep
  // those routes strict against accidental metadata drift; the current 404 status
  // and generic not-found head are asserted below and in seo.spec.js. The artifact
  // still records the current private-route status.
  const isFrozenRoute = route => !ROUTES_ADDED_AFTER_FROZEN_HEAD_BASELINE.includes(route)
    && !/-(?:ja|ko|th)\.php$/.test(route);
  const frozenBaseline = {
    ...snapshot,
    draftAndHiddenPages: [],
    sitemapRoutes: snapshot.sitemapRoutes.filter(isFrozenRoute),
    pageHeads: snapshot.pageHeads.filter(head => isFrozenRoute(head.route)),
  };
  const expectedBaseline = { ...expected, draftAndHiddenPages: [] };
  const comparable = normalizeSocialImageValues(compactSnapshot(frozenBaseline));
  expect(
    comparable,
    'Existing public route titles, metadata, canonicals, social tags, JSON-LD types and analytics changed'
  ).toEqual(normalizeSocialImageValues(expectedBaseline));

  // Keep full current output as an artifact; only the fixture comparison omits
  // newer routes whose metadata and visible-content contracts have their own tests.
  const fullComparable = compactSnapshot(snapshot);
  fs.mkdirSync(path.dirname(ARTIFACT_PATH), { recursive: true });
  const json = JSON.stringify(fullComparable, null, 2) + '\n';
  fs.writeFileSync(ARTIFACT_PATH, json);
  await testInfo.attach('current-head-snapshot', {
    path: ARTIFACT_PATH,
    contentType: 'application/json',
  });
});

test('migrated page heads contain one shared Hotel and WebSite schema node', async ({ browser }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Shared schema is verified once on desktop-1280');
  test.setTimeout(120_000);

  const routes = getSitemapRoutes();
  const context = await browser.newContext({
    baseURL: testInfo.project.use.baseURL,
    viewport: { width: 1280, height: 800 },
    deviceScaleFactor: 1,
  });
  await context.route('https://www.googletagmanager.com/**', route => route.abort());
  const page = await context.newPage();

  try {
    for (const route of routes) {
      const response = await page.goto(route, { waitUntil: 'domcontentloaded', timeout: 20_000 });
      expect(response, 'No HTTP response for ' + route).not.toBeNull();
      expect(response.status(), 'Unexpected status for ' + route).toBeLessThan(400);

      const entities = await page.evaluate(() => {
        const base = new URL('/', document.querySelector('link[rel="canonical"]')?.href || window.location.href).href;
        const hotelId = base + '#hotel';
        const websiteId = base + '#website';
        const hotel = [];
        const website = [];
        const visit = value => {
          if (Array.isArray(value)) {
            value.forEach(visit);
            return;
          }
          if (!value || typeof value !== 'object') return;

          if (value['@id'] === hotelId && value['@type'] === 'Hotel') hotel.push(value);
          if (value['@id'] === websiteId && value['@type'] === 'WebSite') website.push(value);
          Object.values(value).forEach(visit);
        };

        for (const script of document.querySelectorAll('script[type="application/ld+json"]')) {
          try {
            visit(JSON.parse(script.textContent || 'null'));
          } catch {
            // The snapshot regression test separately reports invalid JSON-LD.
          }
        }
        return { base, hotel, website };
      });

      expect(entities.hotel, route + ': exactly one shared Hotel node').toHaveLength(1);
      expect(entities.website, route + ': exactly one shared WebSite node').toHaveLength(1);
      expect(entities.hotel[0]).toMatchObject({
        '@type': 'Hotel',
        '@id': entities.base + '#hotel',
        name: 'Hotel Garh Jaisal Haveli',
        url: entities.base,
        telephone: '+91-7727047567',
        image: [
          entities.base + 'img/v2/facade.jpg',
          entities.base + 'img/5.webp',
        ],
        address: {
          '@type': 'PostalAddress',
          streetAddress: 'Fort Kotari Para, Inside Jaisalmer Fort',
          addressLocality: 'Jaisalmer',
          addressRegion: 'Rajasthan',
          postalCode: '345001',
          addressCountry: 'IN',
        },
      });
      expect(entities.website[0]).toMatchObject({
        '@type': 'WebSite',
        '@id': entities.base + '#website',
        url: entities.base,
        name: 'Garh Jaisal Haveli',
        publisher: { '@id': entities.base + '#hotel' },
      });
    }
  } finally {
    await context.close();
  }
});
