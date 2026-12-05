const { test, expect } = require('@playwright/test');

test('one Heritage Room booking path and seven optional preferences remain accessible without JavaScript', async ({ browser, baseURL }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Exercise both desktop and mobile widths in one project.');
  const context = await browser.newContext({ baseURL, javaScriptEnabled: false });
  try {
    const page = await context.newPage();
    await page.goto('/room.php', { waitUntil: 'domcontentloaded' });
    const hero = page.locator('.rooms-hero-actions .button-primary');
    await expect(hero).toHaveAttribute('href', /https:\/\/asiatech\.in\/booking_engine\/index3/);
    await expect(hero).toHaveAttribute('rel', /noopener/);
    const cards = page.locator('.room-card');
    await expect(cards).toHaveCount(7);
    const names = await cards.locator('h3').allTextContents();
    expect(new Set(names).size).toBe(7);
    await expect(cards.locator('.room-book, [data-room-compare-toggle]')).toHaveCount(0);
    await expect(page.locator('[data-room-finder]')).toHaveCount(0);
    for (const card of await cards.all()) {
      const id = await card.getAttribute('id');
      await expect(card.locator('.room-enquiry-link')).toHaveText(/room preference/i);
      await expect(card.locator('.room-enquiry-link')).toHaveAttribute('href', 'contact.php?room=' + id.replace(/^room-/, ''));
      expect(await card.locator('img[alt]').count()).toBeGreaterThan(1);
    }
    await page.setViewportSize({ width: 320, height: 700 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(321);
  } finally {
    await context.close();
  }
});
