const { test, expect } = require('@playwright/test');

test('catalogue renders the reviewed product choices without unapproved prices', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Catalogue content contract is checked once.');

  const response = await page.goto('/catalogue.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  await expect(page).toHaveTitle('Jaisalmer Trip Planner | Tours, Stays & Transport');
  await expect(page.locator('main h1')).toHaveText('Build a Jaisalmer trip around your stay.');

  const canonical = await page.locator('head link[rel="canonical"]').getAttribute('href');
  expect(canonical).toBe('https://www.hotelgarhjaisal.com/catalogue.php');

  const cards = page.locator('[data-product-card]');
  await expect(cards).toHaveCount(10);
  for (const retired of ['half-day-jaisalmer-tour', 'full-day-jaisalmer-tour']) {
    await expect(cards.locator(`a[href="${retired}.php"]`)).toHaveCount(0);
  }
  for (const id of ['explore-the-desert', 'longewala-tour', 'rajasthan-tours']) {
    await expect(cards.filter({ has: page.locator(`a[href="${id}.php"]`) })).toHaveCount(1);
  }
  for (const image of await cards.locator('img').all()) {
    await expect(image).toHaveAttribute('alt', /\S+/);
  }
  await expect(cards.locator('[data-trip-add]')).toHaveCount(10);
  for (const card of await cards.all()) {
    await expect(card).toContainText('Current price on request');
  }
  await expect(page.locator('#camp-compare-title')).toHaveText('Open sky or a Swiss tent?');
  const campComparisons = page.locator('.catalogue-compare-card');
  await expect(campComparisons).toHaveCount(2);
  await expect(campComparisons.nth(0).locator('.catalogue-compare-fact[data-comparison-field="Duration"] dd')).toHaveText('1 night');
  await expect(campComparisons.nth(0).locator('.catalogue-compare-fact[data-comparison-field="Sleep setup"] dd')).toHaveText('Open-air, with a mattress and blankets.');
  await expect(campComparisons.nth(0).locator('.catalogue-compare-fact[data-comparison-field="Bathroom"] dd')).toContainText('Not the same setup as a Swiss Deluxe Tent');
  await expect(campComparisons.nth(1).locator('.catalogue-compare-fact[data-comparison-field="Sleep setup"] dd')).toHaveText('Swiss Deluxe Tent accommodation.');
  await expect(campComparisons.nth(1).locator('.catalogue-compare-fact[data-comparison-field="Bathroom"] dd')).toHaveText('Attached bathroom with hot and cold shower.');
  await expect(page.locator('#transport-compare-title')).toHaveText('Choose the journey you need.');
  await expect(page.locator('main')).not.toContainText('₹');
  await expect(page.locator('.product-card-planning-note')).toHaveCount(10);
});

test('Trip tray combines a selected room and experience, then prepares travel context without server storage', async ({ page }, testInfo) => {
  test.skip(!['desktop-1280', 'mobile-390'].includes(testInfo.project.name), 'Trip flow runs at desktop and mobile widths.');
  test.setTimeout(60_000);

  await page.goto('/catalogue.php', { waitUntil: 'domcontentloaded' });
  await page.locator('[data-product-id="heritage-room-stay"] [data-trip-add]').click();
  await expect(page.locator('[data-trip-toggle]')).toBeVisible();
  await expect(page.locator('[data-trip-count]')).toHaveText('1');

  await page.locator('[data-product-id="swiss-tent-safari"] [data-trip-add]').first().click();
  await expect(page.locator('[data-trip-count]')).toHaveText('2');
  await page.locator('[data-trip-toggle]').click();
  await expect(page.locator('[data-trip-panel]')).toBeVisible();
  await page.keyboard.press('Escape');
  await expect(page.locator('[data-trip-panel]')).toBeHidden();
  await expect(page.locator('[data-trip-toggle]')).toHaveAttribute('aria-expanded', 'false');
  await expect(page.locator('[data-trip-toggle]')).toBeFocused();
  await page.locator('[data-trip-toggle]').click();
  await expect(page.locator('[data-trip-panel]')).toBeVisible();
  await expect(page.locator('[data-trip-items]')).toContainText('Heritage room stay');
  await expect(page.locator('[data-trip-items]')).toContainText('Overnight Safari in a Swiss Tent');

  await page.locator('[data-trip-start-date]').fill('2026-11-10');
  await page.locator('[data-trip-end-date]').fill('2026-11-14');
  await page.locator('[data-trip-travellers]').fill('3');

  await page.evaluate(() => { window.open = url => { window.testWhatsAppDraft = url; }; });
  await page.locator('[data-trip-send]').click();
  const messageHref = await page.evaluate(() => window.testWhatsAppDraft);
  const message = new URL(messageHref).searchParams.get('text');
  expect(message).toContain('Heritage room stay');
  expect(message).toContain('Overnight Safari in a Swiss Tent');
  expect(message).toContain('Travel dates: 2026-11-10 to 2026-11-14.');
  expect(message).toContain('Number of travellers: 3.');
  expect(message).not.toContain('[add dates]');
  expect(message).not.toMatch(/@example\.com|\b\d{10}\b/i);

  const stored = await page.evaluate(() => sessionStorage.getItem('gj-trip-items-v1'));
  expect(stored).toContain('swiss-tent-safari');
  expect(stored).toContain('heritage-room-stay');
  expect(stored).not.toContain('2026-11-10');
  expect(stored).not.toContain('2026-11-14');
  expect(stored).not.toContain('"travellers"');
  expect(stored).not.toMatch(/email|mobile|phone|contactName/i);

  await page.locator('[data-trip-clear]').click();
  await expect(page.locator('[data-trip-toggle]')).toBeHidden();
  await expect(page.locator('[data-trip-panel]')).toBeHidden();
});



test('Trip tray travel details validate date order and remain optional, tab-only draft data', async ({ page }, testInfo) => {
  test.skip(!['desktop-1280', 'mobile-390'].includes(testInfo.project.name), 'Trip draft validation runs at desktop and mobile widths.');
  test.setTimeout(60_000);

  await page.goto('/catalogue.php', { waitUntil: 'domcontentloaded' });
  await page.locator('[data-product-id="heritage-room-stay"] [data-trip-add]').click();
  await page.locator('[data-trip-toggle]').click();

  const startDate = page.locator('[data-trip-start-date]');
  const endDate = page.locator('[data-trip-end-date]');
  const travellers = page.locator('[data-trip-travellers]');
  const error = page.locator('[data-trip-details-error]');
  const send = page.locator('[data-trip-send]');

  await expect(startDate).toHaveValue('');
  await expect(endDate).toHaveValue('');
  await expect(travellers).toHaveValue('');
  await page.evaluate(() => { window.open = url => { window.testWhatsAppDraft = url; }; });
  await send.click();
  let draft = new URL(await page.evaluate(() => window.testWhatsAppDraft)).searchParams.get('text');
  expect(draft).toContain('Travel dates: to be confirmed.');
  expect(draft).toContain('Number of travellers: to be confirmed.');

  await startDate.fill('2026-11-14');
  await endDate.fill('2026-11-12');
  await expect(endDate).toHaveAttribute('aria-invalid', 'true');
  await expect(error).toBeVisible();
  await expect(error).toContainText('Travel end date must be on or after the start date.');

  await page.evaluate(() => { window.testWhatsAppDraft = null; });
  await send.click();
  expect(await page.evaluate(() => window.testWhatsAppDraft), 'Invalid travel dates must not open a draft').toBeNull();
  await expect(endDate).toBeFocused();

  await endDate.fill('2026-11-18');
  await expect(endDate).not.toHaveAttribute('aria-invalid', 'true');
  await travellers.fill('0');
  await expect(travellers).toHaveAttribute('aria-invalid', 'true');
  await expect(error).toContainText('Enter a whole number of travellers greater than zero');

  await send.click();
  expect(await page.evaluate(() => window.testWhatsAppDraft), 'Invalid traveller count must not open a draft').toBeNull();
  await expect(travellers).toBeFocused();

  await travellers.fill('2');
  await expect(error).toBeHidden();
  await send.click();
  draft = new URL(await page.evaluate(() => window.testWhatsAppDraft)).searchParams.get('text');
  expect(draft).toContain('Travel dates: 2026-11-14 to 2026-11-18.');
  expect(draft).toContain('Number of travellers: 2.');

  const stored = await page.evaluate(() => window.sessionStorage.getItem('gj-trip-items-v1'));
  expect(stored).not.toContain('2026-11-14');
  expect(stored).not.toContain('2026-11-18');
  expect(stored).not.toContain('"travellers"');

  await page.reload({ waitUntil: 'domcontentloaded' });
  await page.locator('[data-trip-toggle]').click();
  await expect(page.locator('[data-trip-start-date]')).toHaveValue('');
  await expect(page.locator('[data-trip-end-date]')).toHaveValue('');
  await expect(page.locator('[data-trip-travellers]')).toHaveValue('');
  await expect(page.locator('[data-trip-count]')).toHaveText('1');

  await page.locator('[data-trip-clear]').click();
  await expect(page.locator('[data-trip-toggle]')).toBeHidden();
});

test('experience hubs link to tour details without an extra shortlist step', async ({ page }) => {
  for (const [route, details] of [['/desert-safari.php', 'sunset-camel-safari.php'], ['/car-tours.php', 'guided-jaisalmer-tour.php']]) {
    await page.goto(route, { waitUntil: 'domcontentloaded' });
    await expect(page.locator('main a[href="' + details + '"]').first()).toBeVisible();
    await expect(page.locator('[data-trip-add], [data-trip-tray]')).toHaveCount(0);
    await expect(page.locator('main')).not.toContainText('Book instantly');
  }
});
