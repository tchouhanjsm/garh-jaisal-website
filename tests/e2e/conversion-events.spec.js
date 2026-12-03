const { test, expect } = require('@playwright/test');

const EXPECTED_ANALYTICS_IDS = ['G-0C646S1FQ0', 'G-6S5PCEVXH4'];

async function preventTrackedNavigation(page) {
  await page.addInitScript(() => {
    document.addEventListener('click', event => {
      const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;
      if (!anchor) return;
      try {
        const destination = new URL(anchor.href, window.location.href);
        if (destination.protocol === 'tel:' || destination.origin !== window.location.origin) {
          event.preventDefault();
        }
      } catch {
        // Invalid destinations are outside this tracking regression.
      }
    }, true);
  });
}

async function readTrackedEvents(page) {
  return page.evaluate(() => (window.dataLayer || [])
    .map(entry => Array.from(entry || []))
    .filter(entry => entry[0] === 'event')
    .map(entry => ({ name: entry[1], parameters: entry[2] || {} })));
}

function expectRoutedOnce(events, eventName, expectedPath, expectedContext) {
  const matches = events.filter(event => event.name === eventName);
  expect(matches, eventName + ' should be tracked once per interaction').toHaveLength(1);
  expect(matches[0].parameters.send_to).toEqual(EXPECTED_ANALYTICS_IDS);
  expect(matches[0].parameters.transport_type).toBe('beacon');
  expect(matches[0].parameters.page_path).toBe(expectedPath);
  if (expectedContext) {
    expect(matches[0].parameters.page_context).toBe(expectedContext);
  }
  return matches[0].parameters;
}

test('booking, call and WhatsApp intent events route to both approved GA4 IDs', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Conversion event routing runs once on desktop-1280');
  await page.route('https://www.googletagmanager.com/**', route => route.abort());
  await preventTrackedNavigation(page);

  await page.goto('/contact.php?utm_source=google&utm_medium=cpc&utm_campaign=fort_offer&topic=arrival&email=private%40example.com', { waitUntil: 'domcontentloaded', referer: 'https://example.com/referrer/private%40example.com?email=private%40example.com' });
  const pageViewConfigs = await page.evaluate(() => window.dataLayer
    .filter(entry => entry[0] === 'config')
    .map(entry => ({ destination: entry[1], settings: entry[2] })));
  expect(pageViewConfigs.map(entry => entry.destination)).toEqual(EXPECTED_ANALYTICS_IDS);
  for (const { settings } of pageViewConfigs) {
    expect(settings).toEqual({
      page_location: 'https://www.hotelgarhjaisal.com/contact.php',
      page_referrer: 'https://example.com',
      campaign_source: 'google',
      campaign_medium: 'cpc',
      campaign_name: 'fort_offer'
    });
  }

  const config = await page.evaluate(() => window.gjAnalyticsConfig || null);
  expect(config, 'shared page head exposes analytics routing from site config').not.toBeNull();
  expect(config.destinations).toEqual(EXPECTED_ANALYTICS_IDS);
  expect(new URL(config.bookingUrl).hostname).toBe('asiatech.in');

  const bookingHref = await page.locator('a.contact-booking-button').getAttribute('href');
  const bookingUrl = new URL(bookingHref, 'https://www.hotelgarhjaisal.com');
  expect(bookingUrl.searchParams.get('token')).toBe('NjA2Ng==');
  expect(bookingUrl.searchParams.get('utm_source')).toBe('google');
  expect(bookingUrl.searchParams.get('utm_medium')).toBe('cpc');
  expect(bookingUrl.searchParams.get('utm_campaign')).toBe('fort_offer');
  expect(bookingUrl.searchParams.get('utm_content')).toBe('contact');
  expect(bookingUrl.searchParams.has('email')).toBe(false);
  expect(bookingUrl.searchParams.has('topic')).toBe(false);

  const genericWhatsAppHref = await page.locator('.nav-mega-foot a[href*="wa.me"]').first().getAttribute('href');
  const genericWhatsAppUrl = new URL(genericWhatsAppHref);
  expect(genericWhatsAppUrl.searchParams.get('text')).toMatch(/enquiring about/i);
  expect(genericWhatsAppUrl.searchParams.get('email')).toBeNull();

  await page.locator('a.contact-booking-button').click();
  let events = await readTrackedEvents(page);
  const booking = expectRoutedOnce(events, 'booking_outbound_click', '/contact.php', 'contact');
  expect(booking.cta_label).toMatch(/availability/i);
  expect(booking.cta_id).toBe('booking-contact-top');
  expect(booking.cta_location).toBe('contact-booking-actions');
  expect(booking.utm_source).toBe('google');
  expect(booking.utm_medium).toBe('cpc');
  expect(booking.utm_campaign).toBe('fort_offer');
  expect(booking).not.toHaveProperty('email');
  expect(booking).not.toHaveProperty('topic');

  await page.locator('a[href^="tel:"]').first().click();
  events = await readTrackedEvents(page);
  const call = expectRoutedOnce(events, 'click_to_call', '/contact.php', 'contact');
  expect(call.cta_label).toBe('call');

  await page.locator('a.contact-whatsapp-button').click();
  events = await readTrackedEvents(page);
  const whatsapp = expectRoutedOnce(events, 'click_whatsapp', '/contact.php', 'contact');
  expect(whatsapp.cta_label).toBe('whatsapp');
});

test('first-touch campaign attribution survives internal navigation to a room booking CTA', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'First-touch attribution runs once on desktop-1280');
  await page.route('https://www.googletagmanager.com/**', route => route.abort());
  await preventTrackedNavigation(page);

  await page.goto('/jaisalmer-honeymoon-guide.php?utm_source=google&utm_medium=cpc&utm_campaign=fort_offer&email=private%40example.com', { waitUntil: 'domcontentloaded' });
  await page.goto('/room.php', { waitUntil: 'domcontentloaded' });

  const bookingLink = page.locator('a.room-book').first();
  const bookingUrl = new URL(await bookingLink.getAttribute('href'), 'https://www.hotelgarhjaisal.com');
  expect(bookingUrl.searchParams.get('utm_source')).toBe('google');
  expect(bookingUrl.searchParams.get('utm_medium')).toBe('cpc');
  expect(bookingUrl.searchParams.get('utm_campaign')).toBe('fort_offer');
  expect(bookingUrl.searchParams.get('utm_content')).toBe('jaisalmer-honeymoon-guide');
  expect(bookingUrl.searchParams.has('email')).toBe(false);

  await bookingLink.click();
  const events = await readTrackedEvents(page);
  const booking = expectRoutedOnce(events, 'booking_outbound_click', '/room.php', 'rooms');
  expect(booking.cta_id).toBe('booking-room-card');
  expect(booking.cta_location).toBe('room-card');
  expect(booking.utm_source).toBe('google');
  expect(booking.utm_campaign).toBe('fort_offer');
  expect(booking).not.toHaveProperty('email');
});

test('enquiry_start reports room, dining, arrival or general on first form interaction only', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Enquiry context regression runs once on desktop-1280');
  await page.route('https://www.googletagmanager.com/**', route => route.abort());

  await page.goto('/room.php', { waitUntil: 'domcontentloaded' });
  const roomEnquiryPath = await page.locator('a.room-enquiry-link').first().getAttribute('href');
  expect(roomEnquiryPath, 'room cards provide a contextual enquiry link').toBeTruthy();

  const cases = [
    { path: roomEnquiryPath, expectedContext: 'room' },
    { path: '/contact.php?topic=dining', expectedContext: 'dining' },
    { path: '/contact.php?topic=arrival', expectedContext: 'arrival' },
    { path: '/contact.php', expectedContext: 'general' }
  ];

  for (const entry of cases) {
    await page.goto(entry.path, { waitUntil: 'domcontentloaded' });
    await page.locator('#name').focus();
    await page.locator('#email').focus();

    const events = await readTrackedEvents(page);
    const parameters = expectRoutedOnce(events, 'enquiry_start', '/contact.php', 'contact');
    expect(parameters.enquiry_context).toBe(entry.expectedContext);
    expect(parameters).not.toHaveProperty('name');
    expect(parameters).not.toHaveProperty('email');
    expect(parameters).not.toHaveProperty('message');
    expect(parameters).not.toHaveProperty('link_url');
  }
});

test('restaurant fallback call and WhatsApp intents route safely to both approved analytics destinations', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Restaurant fallback analytics runs once on desktop-1280');
  await page.route('https://www.googletagmanager.com/**', route => route.abort());
  await preventTrackedNavigation(page);

  await page.goto('/restaurant.php?utm_source=google&utm_medium=cpc&utm_campaign=restaurant_cta&utm_content=dining&email=private%40example.com&topic=private', {
    waitUntil: 'domcontentloaded'
  });
  const reservation = page.locator('.restaurant-reserve');
  await expect(reservation.locator('form.restaurant-form')).toBeVisible();

  const callLink = reservation.locator('a[href^="tel:"]').first();
  await expect(callLink).toBeVisible();
  await callLink.click();
  let events = await readTrackedEvents(page);
  const call = expectRoutedOnce(events, 'click_to_call', '/restaurant.php', 'dining');
  expect(call.cta_label).toBe('call');
  expect(call.utm_source).toBe('google');
  expect(call.utm_medium).toBe('cpc');
  expect(call.utm_campaign).toBe('restaurant_cta');
  expect(call.utm_content).toBe('dining');
  expect(call).not.toHaveProperty('email');
  expect(call).not.toHaveProperty('topic');

  const whatsappLink = reservation.locator('a[href^="https://wa.me/"]').first();
  await expect(whatsappLink).toBeVisible();
  await whatsappLink.click();
  events = await readTrackedEvents(page);
  const whatsapp = expectRoutedOnce(events, 'click_whatsapp', '/restaurant.php', 'dining');
  expect(whatsapp.cta_label).toBe('whatsapp');
  expect(whatsapp.utm_source).toBe('google');
  expect(whatsapp).not.toHaveProperty('email');
  expect(whatsapp).not.toHaveProperty('topic');
});


test('homepage hero, room discovery and closing booking CTAs report attributable booking intent without query PII', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Homepage booking attribution runs once on desktop-1280');
  await page.route('https://www.googletagmanager.com/**', route => route.abort());
  await preventTrackedNavigation(page);

  await page.goto('/?utm_source=google&utm_medium=cpc&utm_campaign=homepage_direct&email=private%40example.com&topic=private', {
    waitUntil: 'domcontentloaded'
  });

  const heroBooking = page.locator('a[data-cta-id="booking-home-hero"]');
  await expect(heroBooking).toBeVisible();
  const heroHref = new URL(await heroBooking.getAttribute('href'), 'https://www.hotelgarhjaisal.com');
  expect(heroHref.hostname).toBe('asiatech.in');
  expect(heroHref.searchParams.get('utm_source')).toBe('google');
  expect(heroHref.searchParams.get('utm_medium')).toBe('cpc');
  expect(heroHref.searchParams.get('utm_campaign')).toBe('homepage_direct');
  expect(heroHref.searchParams.has('email')).toBe(false);
  expect(heroHref.searchParams.has('topic')).toBe(false);

  await heroBooking.click();
  let events = await readTrackedEvents(page);
  const hero = expectRoutedOnce(events, 'booking_outbound_click', '/', 'home');
  expect(hero.cta_id).toBe('booking-home-hero');
  expect(hero.cta_location).toBe('home-hero');
  expect(hero.utm_campaign).toBe('homepage_direct');
  expect(hero).not.toHaveProperty('email');
  expect(hero).not.toHaveProperty('topic');

  await page.evaluate(() => { if (Array.isArray(window.dataLayer)) window.dataLayer.length = 0; });
  const roomsBooking = page.locator('#rooms-preview a.home-room-section-booking');
  await expect(roomsBooking).toBeVisible();
  await roomsBooking.click();
  events = await readTrackedEvents(page);
  const rooms = expectRoutedOnce(events, 'booking_outbound_click', '/', 'home');
  expect(rooms.cta_id).toBe('booking-home-rooms');
  expect(rooms.cta_location).toBe('home-rooms-section');
  expect(rooms.utm_campaign).toBe('homepage_direct');
  expect(rooms).not.toHaveProperty('email');
  expect(rooms).not.toHaveProperty('topic');

  await page.evaluate(() => { if (Array.isArray(window.dataLayer)) window.dataLayer.length = 0; });
  const finalBooking = page.locator('.final-cta a[data-cta-id="booking-home-final"]');
  await expect(finalBooking).toBeVisible();
  await finalBooking.click();
  events = await readTrackedEvents(page);
  const final = expectRoutedOnce(events, 'booking_outbound_click', '/', 'home');
  expect(final.cta_id).toBe('booking-home-final');
  expect(final.cta_location).toBe('home-final-cta');
  expect(final.utm_campaign).toBe('homepage_direct');
  expect(final).not.toHaveProperty('email');
  expect(final).not.toHaveProperty('topic');
});


test('arrival booking CTA records attributable booking intent without forwarding private query values', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Arrival booking attribution runs once on desktop-1280');
  await page.route('https://www.googletagmanager.com/**', route => route.abort());
  await preventTrackedNavigation(page);
  await page.goto('/direction.php?utm_source=google&utm_medium=cpc&utm_campaign=arrival_guide&email=private%40example.com&topic=private', { waitUntil: 'domcontentloaded' });
  const bookingLink = page.locator('.arrival-page .final-cta a[data-cta-id="booking-arrival-final"]');
  await expect(bookingLink).toBeVisible();
  const bookingUrl = new URL(await bookingLink.getAttribute('href'), 'https://www.hotelgarhjaisal.com');
  expect(bookingUrl.hostname).toBe('asiatech.in');
  expect(bookingUrl.searchParams.get('utm_source')).toBe('google');
  expect(bookingUrl.searchParams.get('utm_medium')).toBe('cpc');
  expect(bookingUrl.searchParams.get('utm_campaign')).toBe('arrival_guide');
  expect(bookingUrl.searchParams.has('email')).toBe(false);
  expect(bookingUrl.searchParams.has('topic')).toBe(false);
  await bookingLink.click();
  const events = await readTrackedEvents(page);
  const booking = expectRoutedOnce(events, 'booking_outbound_click', '/direction.php', 'arrival');
  expect(booking.cta_id).toBe('booking-arrival-final');
  expect(booking.cta_location).toBe('arrival-final-cta');
  expect(booking.utm_campaign).toBe('arrival_guide');
  expect(booking).not.toHaveProperty('email');
  expect(booking).not.toHaveProperty('topic');
});
