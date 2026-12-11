const { test, expect } = require('@playwright/test');

test('site search returns practical links and works without JavaScript', async ({ browser, baseURL }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Search is rendered by PHP at every viewport.');
  const context = await browser.newContext({ baseURL, javaScriptEnabled: false });
  try {
    const page = await context.newPage();
    await page.goto('/');
    const nav = page.getByRole('navigation', { name: 'Primary navigation' });
    expect(await nav.locator('.nav-link-group--main a').allTextContents()).toEqual([
      'Rooms', 'The Haveli', 'Dining', 'Experiences', 'Private Transfers', 'Journal',
    ]);
    const header = page.getByRole('search', { name: 'Search the hotel website' });
    await header.getByRole('searchbox', { name: 'Search the site' }).fill('airport pickup');
    await header.getByRole('button', { name: 'Submit site search' }).click();
    await expect(page).toHaveURL(/site-search\.php\?q=airport\+pickup$/);
    await expect(page.locator('.site-search-results li').first()).toContainText('Private transfers');
    const input = page.locator('#site-query');
    for (const [term, expected] of [['breakfast', 'Rooftop menu'], ['wheelchair access', 'Getting Here'], ['parking', 'Getting Here'], ['refund', 'Booking terms and cancellations'], ['red room', 'Red Maharani Room'], ['blue sky', 'BlueSky Room'], ['camel', 'Sunset camel safari']]) {
      await input.fill(term);
      await page.getByRole('button', { name: 'Search', exact: true }).click();
      await expect(page.locator('.site-search-results').getByRole('link', { name: expected, exact: true })).toBeVisible();
      expect(await page.locator('.site-search-results li').count()).toBeLessThanOrEqual(7);
    }
    for (const term of ['ジャイサルメールへの行き方', 'ジャイサルメール 空港', 'Japanese']) {
      await input.fill(term);
      await page.getByRole('button', { name: 'Search', exact: true }).click();
      await expect(page.locator('.site-search-results li[lang="ja"] a[href="how-to-reach-jaisalmer-ja.php"][hreflang="ja"]')).toBeVisible();
    }
    for (const [term, href] of [
      ['ジャイサルメール 客室', 'room.php'],
      ['デザートサファリ', 'desert-safari.php'],
      ['市内観光', 'guided-jaisalmer-tour.php'],
      ['ラジャスタン', 'rajasthan-tours.php'],
    ]) {
      await input.fill(term);
      await page.getByRole('button', { name: 'Search', exact: true }).click();
      await expect(page.locator(`.site-search-results a[href="${href}"]`)).toBeVisible();
    }
    await expect(page.locator('meta[name=robots]')).toHaveAttribute('content', /noindex/);
    await expect(page.locator('script[src*="googletagmanager"]')).toHaveCount(0);
    await input.fill('zzunmatched');
    await page.getByRole('button', { name: 'Search', exact: true }).click();
    await expect(page.getByText(/No results for/)).toBeVisible();
    await expect(page.getByRole('navigation', { name: 'Popular pages' })).toBeVisible();
  } finally {
    await context.close();
  }
});


test('header searches inline, supports keyboard selection and leaves the current page until selection', async ({ page }) => {
  await page.goto('/');
  const search = page.getByRole('search', { name: 'Search the hotel website' });
  const input = search.getByRole('searchbox');
  await input.click();
  await expect(search.getByRole('list', { name: 'Popular destinations' })).toBeVisible();
  await input.fill('airport pickup');
  await expect(search.getByRole('link', { name: /Private transfers/ })).toBeVisible();
  expect(new URL(page.url()).pathname).toBe('/');
  await input.press('Escape');
  await expect(search.locator('#header-search-panel')).toBeHidden();
  await expect(input).toBeFocused();
  await input.click();
  await input.fill('room');
  const first = search.getByRole('list', { name: 'Search results' }).getByRole('link').first();
  await expect(first).toHaveAttribute('href', 'room.php');
  await input.press('ArrowDown');
  await expect(first).toBeFocused();
  await first.press('Enter');
  await expect(page).toHaveURL(/room\.php$/);
});

test('header search waits for Japanese composition and handles a missed query', async ({ page }) => {
  await page.goto('/direction.php');
  const search = page.getByRole('search', { name: 'Search the hotel website' });
  const input = search.getByRole('searchbox');
  await input.fill('zzzunmatched');
  await expect(search.getByRole('status')).toContainText('No matches');
  await expect(search.getByRole('list', { name: 'Popular destinations' })).toBeVisible();
  await input.dispatchEvent('compositionstart');
  await input.fill('ジャイサルメール空港');
  await expect(search.locator('#header-search-panel')).toBeHidden();
  await input.dispatchEvent('compositionend');
  await expect(search.locator('[hreflang=ja]')).toHaveAttribute('href', 'how-to-reach-jaisalmer-ja.php');
  expect(new URL(page.url()).pathname).toBe('/direction.php');
});

test('inline search closes alongside navigation, Trip tray, and Quick Enquiry', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'mobile-320', 'Smallest viewport verifies interaction and fit.');
  await page.goto('/catalogue.php');
  const search = page.getByRole('search', { name: 'Search the hotel website' });
  const input = search.getByRole('searchbox');
  const panel = search.locator('#header-search-panel');
  const navButton = page.locator('.nav-toggle');
  await navButton.click();
  await expect(navButton).toHaveAttribute('aria-expanded', 'true');
  await input.click();
  await expect(navButton).toHaveAttribute('aria-expanded', 'false');
  await expect(panel).toBeVisible();
  expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBe(320);

  const enquiry = page.locator('.mobile-cta [data-quick-enquiry-trigger]');
  await enquiry.click();
  await expect(panel).toBeHidden();
  await expect(page.locator('#quick-enquiry-dialog')).toBeVisible();
  await page.locator('#quick-enquiry-dialog').getByRole('button', { name: 'Close enquiry' }).click();

  await page.locator('[data-product-id="heritage-room-stay"] [data-trip-add]').click();
  await page.locator('[data-trip-toggle]').click();
  await expect(page.locator('[data-trip-panel]')).toBeVisible();
  await input.click();
  await expect(page.locator('[data-trip-panel]')).toBeHidden();
  await expect(panel).toBeVisible();
});

test('inline endpoint isolates queries from the URL and returns uncached, non-indexable results', async ({ page, request }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Shared endpoint checked once.');
  const endpoint = '/site-search.php?format=json';
  const rejected = await request.get(endpoint);
  expect(rejected.status()).toBe(405);
  const response = await request.post(endpoint, { form: { q: 'airport pickup' } });
  expect(response.ok()).toBeTruthy();
  expect(response.headers()['cache-control']).toBe('no-store');
  expect(response.headers()['x-robots-tag']).toContain('noindex');
  expect((await response.json()).results[0].href).toBe('car-rental.php');

  for (const q of ['uphill', 'uneven cobbles', 'stairs', 'wheelchair access', 'steps', 'walking route']) {
    const arrival = await request.post(endpoint, { form: { q } });
    expect(arrival.ok()).toBeTruthy();
    expect((await arrival.json()).results[0]).toMatchObject({
      href: 'direction.php',
      description: expect.stringContaining('Steep, uneven cobbles'),
    });
  }

  await page.goto('/');
  await page.route('**/site-search.php?format=json', async route => {
    if (route.request().postData()?.includes('camel')) {
      await new Promise(resolve => setTimeout(resolve, 700));
    }
    try { await route.continue(); } catch { /* The old request can be aborted. */ }
  });
  const input = page.locator('#header-search-query');
  const old = page.waitForRequest(req => req.url().endsWith(endpoint) && req.postData()?.includes('camel'));
  await input.fill('camel');
  await old;
  await input.fill('airport pickup');
  await expect(page.locator('[data-search-results] a').first()).toHaveAttribute('href', 'car-rental.php');
  await page.waitForTimeout(750);
  await expect(page.locator('[data-search-results] a').first()).toHaveAttribute('href', 'car-rental.php');
  expect(new URL(page.url()).search).toBe('');
});
