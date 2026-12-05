const { test, expect } = require('@playwright/test');

test('the homepage keeps the Fort at Dusk hero and the first booking action visible', async ({ page }) => {
  await page.goto('/', { waitUntil: 'domcontentloaded' });
  await expect(page.getByRole('heading', { level: 1, name: 'Wake up inside Jaisalmer Fort.' })).toBeVisible();
  const hero = page.locator('[data-cta-id="booking-home-hero"]');
  await expect(hero).toBeInViewport();
  await expect(hero).toHaveAttribute('href', /asiatech\.in\/booking_engine\/index3/);
  await expect(page.locator('head link[href*="fort-at-dusk.css"]')).toHaveCount(1);
  await expect(page.locator('main > section')).toHaveCount(5);
  expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(page.viewportSize().width + 1);
});
