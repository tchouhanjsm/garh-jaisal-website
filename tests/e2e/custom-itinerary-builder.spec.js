const { test, expect } = require('@playwright/test');

test('custom itinerary builder combines interests and prepares an explicit WhatsApp draft', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Builder interaction runs once on desktop-1280.');
  await page.goto('/custom-itinerary.php', { waitUntil: 'domcontentloaded' });
  await expect(page.getByRole('heading', { level: 1, name: 'Build a Jaisalmer route around your interests.' })).toBeVisible();
  await expect(page.getByRole('group', { name: 'Interests to explore' })).toBeVisible();
  await expect(page.locator('.custom-itinerary-booking-note')).toContainText('does not book a tour');
  const whatsapp = page.locator('#custom-itinerary-whatsapp');
  await expect(whatsapp).toHaveAttribute('aria-disabled', 'true');
  const initialUrl = page.url();
  // The anchor is intentionally disabled until the draft has valid content; invoke its handler directly to verify the guard.
  await whatsapp.evaluate(link => link.click());
  await expect(page).toHaveURL(initialUrl);

  await page.getByLabel('Fort & historic architecture').check();
  await page.getByLabel('Markets, crafts & local life').check();
  await page.locator('#custom-travel-date').fill('2027-02-15');
  await page.locator('#custom-time-available').selectOption({ label: 'Half a day' });
  await page.locator('#custom-group-size').fill('4');
  await page.locator('#custom-travel-style').selectOption({ label: 'A mix of walking and transport' });
  await page.locator('#custom-places').fill('Gadisar Lake, local crafts and any other suitable stops');
  await page.locator('#custom-preferences').fill('A relaxed pace with time for photos');

  const preview = page.locator('#custom-itinerary-draft');
  await expect(preview).toHaveValue(/Fort and historic architecture/);
  await expect(preview).toHaveValue(/Markets, crafts and local life/);
  await expect(preview).toHaveValue(/Travel date or period: 2027-02-15/);
  await expect(preview).toHaveValue(/Time available: Half a day/);
  await expect(preview).toHaveValue(/Group size: 4/);
  await expect(preview).toHaveValue(/Gadisar Lake, local crafts and any other suitable stops/);
  await expect(preview).toHaveValue(/enquiry only, not a booking/);
  await expect(whatsapp).toHaveAttribute('aria-disabled', 'false');

  const destination = await whatsapp.evaluate(link => ({ href: link.href, target: link.target }));
  const targetUrl = new URL(destination.href);
  expect(targetUrl.hostname).toMatch(/^(?:wa\.me|api\.whatsapp\.com)$/);
  expect(destination.target).toBe('_blank');
  expect(targetUrl.searchParams.get('text')).toContain('Fort and historic architecture');
  expect(targetUrl.searchParams.get('text')).toContain('Markets, crafts and local life');
  expect(targetUrl.searchParams.get('text')).toContain('Gadisar Lake, local crafts and any other suitable stops');
  await expect(page).toHaveURL(initialUrl);

  await page.context().route(url => url.origin === targetUrl.origin, route => route.fulfill({ body: 'Synthetic enquiry draft' }));
  const popupPromise = page.waitForEvent('popup');
  await whatsapp.click();
  const popup = await popupPromise;
  const popupDestination = new URL(popup.url());
  expect(popupDestination.hostname).toMatch(/^(?:wa\.me|api\.whatsapp\.com|web\.whatsapp\.com|www\.whatsapp\.com)$/);
  expect(popupDestination.searchParams.get('text')).toContain('enquiry only, not a booking');
});

test('custom itinerary page stays responsive without horizontal overflow', async ({ page }, testInfo) => {
  test.skip(!['mobile-320', 'mobile-390', 'desktop-1280', 'desktop-1440'].includes(testInfo.project.name), 'Responsive custom itinerary coverage.');
  const response = await page.goto('/custom-itinerary.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  await expect(page.getByRole('heading', { level: 1, name: 'Build a Jaisalmer route around your interests.' })).toBeVisible();
  await expect(page.locator('#custom-itinerary-form')).toBeVisible();
  await expect(page.locator('#custom-itinerary-draft')).toBeVisible();
  const dimensions = await page.evaluate(() => ({
    viewport: document.documentElement.clientWidth,
    document: document.documentElement.scrollWidth,
  }));
  expect(dimensions.document, 'Custom itinerary page must not overflow horizontally at ' + testInfo.project.name)
    .toBeLessThanOrEqual(dimensions.viewport + 1);
  await expect(page.getByRole('link', { name: 'Use the contact page instead' })).toHaveAttribute('href', 'contact.php?topic=custom-itinerary');
});

test('Rajasthan enquiry prepares a route and quote request from the Tours hub', async ({ page, baseURL }, testInfo) => {
  test.skip(!['mobile-320', 'desktop-1280'].includes(testInfo.project.name), 'Check the Rajasthan enquiry on a narrow phone and desktop.');
  const origin = new URL(baseURL).origin;
  await page.route(url => url.origin !== origin, route => route.abort());
  await page.goto('/pack.php', { waitUntil: 'domcontentloaded' });
  await page.getByRole('link', { name: 'Request a Rajasthan itinerary', exact: true }).click();
  await expect(page).toHaveURL(/\/custom-itinerary\.php\?mode=rajasthan$/);
  await expect(page.getByRole('heading', { level: 1, name: 'Enquire about a Rajasthan tour.' })).toBeVisible();
  await expect(page.locator('meta[name="robots"]')).toHaveAttribute('content', 'noindex,follow');
  await expect(page.locator('link[rel="canonical"]')).toHaveAttribute('href', /\/custom-itinerary\.php$/);

  const whatsapp = page.getByRole('link', { name: 'Open WhatsApp with this enquiry' });
  await expect(whatsapp).toHaveAttribute('aria-disabled', 'true');
  await page.getByLabel('Travel dates or month').fill('February 2027');
  await page.getByLabel('Duration').fill('5 days');
  await page.getByLabel('Preferred route or places to visit').fill('Jaisalmer and two other stops');
  await page.getByLabel('Pickup city or location').fill('Jodhpur Railway Station');
  await page.getByLabel('Drop-off city or location').fill('Jaipur Airport');
  await page.getByLabel('Number of travellers (optional)').fill('2');
  await page.getByLabel('What should the quote include?').fill('Vehicle and guide, with hotels priced separately');
  await page.getByLabel('Budget or pricing questions (optional)').fill('Quote in INR');
  await expect(whatsapp).toHaveAttribute('aria-disabled', 'false');

  const draft = await page.getByLabel('Message preview').inputValue();
  for (const line of [
    'Travel dates or month: February 2027', 'Duration: 5 days', 'Preferred route or stops: Jaisalmer and two other stops',
    'Pickup: Jodhpur Railway Station', 'Drop-off: Jaipur Airport', 'Travellers: 2',
    'Requested inclusions: Vehicle and guide, with hotels priced separately', 'Budget or pricing questions: Quote in INR',
    'everything the quote includes or excludes, and the total price', 'does not reserve a tour',
  ]) {
    expect(draft).toContain(line);
  }
  const destination = new URL(await whatsapp.getAttribute('href'));
  expect(destination.hostname).toMatch(/^(?:wa\.me|api\.whatsapp\.com)$/);
  expect(destination.searchParams.get('text')).toBe(draft);
  await expect(page.getByRole('link', { name: 'Use the contact page instead' }))
    .toHaveAttribute('href', 'contact.php?topic=rajasthan-tours');
  expect(await page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth + 1)).toBe(true);
});

test('desert ideas open the existing enquiry builder with the selected route request', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'The PHP enquiry prefills are independent of viewport.');
  const ideas = {
    'quiet-dunes': 'Quieter dunes',
    'full-day-overnight': 'Full day and a desert night',
    'two-day-camel-safari': 'Two-day camel safari',
    'multi-day-expedition': 'Extended desert expedition',
    'desert-village-tour': 'Desert villages and heritage',
    'private-desert-safari': 'Private desert journey',
  };
  await page.goto('/pack.php', { waitUntil: 'domcontentloaded' });
  await page.getByRole('link', { name: 'Private and longer safaris' }).click();
  await expect(page).toHaveURL(/\/desert-safari\.php#custom-desert-ideas$/);
  const choices = page.locator('#custom-desert-ideas');
  await expect(choices.getByRole('link')).toHaveCount(Object.keys(ideas).length);
  for (const [slug, title] of Object.entries(ideas)) {
    const destination = 'custom-itinerary.php?idea=' + slug;
    await expect(choices.getByRole('link', { name: title, exact: true })).toHaveAttribute('href', destination);
    const builder = await page.context().newPage();
    try {
      const response = await builder.goto('/' + destination, { waitUntil: 'domcontentloaded' });
      expect(response.status()).toBe(200);
      await expect(builder.locator('#custom-places')).toHaveValue(new RegExp('^' + title + ': '));
    } finally {
      await builder.close();
    }
  }
});

test('Fort and desert packages carry the correct night split into the enquiry', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Package handoffs share one server renderer.');
  await page.goto('/pack.php', { waitUntil: 'domcontentloaded' });
  const packages = page.locator('#stay-safari-packages');
  await expect(packages.locator('article')).toHaveCount(4);
  await expect(packages).toContainText('2 nights / 3 days');
  await expect(packages).toContainText('3 nights / 4 days');
  await packages.getByRole('link', { name: 'Request a package quote for Two Fort nights and a desert night' }).click();
  await expect(page.locator('#custom-places')).toHaveValue(/2 nights at the haveli.*1 night in the desert/);
});
