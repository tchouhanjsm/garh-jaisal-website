const { test, expect } = require('@playwright/test');

test('site search returns practical links and works without JavaScript', async ({ browser, baseURL }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Search is rendered by PHP at every viewport.');
  const context = await browser.newContext({ baseURL, javaScriptEnabled: false });
  try {
    const page = await context.newPage();
    await page.goto('/');
    const nav = page.getByRole('navigation', { name: 'Primary navigation' });
    expect(await nav.locator('.nav-link-group--main a').allTextContents()).toEqual([
      'Rooms', 'The Haveli', 'Dining', 'Experiences', 'Journal',
    ]);
    await nav.getByRole('link', { name: 'Search', exact: true }).click();
    const input = page.getByRole('searchbox');
    for (const [term, expected] of [['breakfast', 'Rooftop menu'], ['parking', 'Getting Here'], ['refund', 'Booking terms and cancellations'], ['red room', 'Red Maharani Room'], ['blue sky', 'BlueSky Room'], ['camel', 'Sunset camel safari']]) {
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
