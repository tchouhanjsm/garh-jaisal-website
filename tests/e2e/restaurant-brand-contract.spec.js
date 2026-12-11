const { test, expect } = require('@playwright/test');

test('restaurant keeps an emotional hero and light, legible information surfaces', async ({ page }) => {
  await page.goto('/restaurant.php');
  const hero = page.locator('.restaurant-hero');
  await expect(hero.getByRole('heading', { level: 1, name: 'Garh Jaisal’s Kitchen' })).toBeVisible();
  expect(await hero.evaluate(element => getComputedStyle(element).backgroundImage)).toContain('rgb(21, 38, 54)');

  await hero.getByRole('link', { name: 'Request a table', exact: true }).click();
  const formCard = page.locator('.restaurant-form-card').first();
  await expect(formCard).toBeVisible();
  const formStyles = await formCard.evaluate(element => ({
    background: getComputedStyle(element).backgroundColor,
    radius: getComputedStyle(element).borderRadius
  }));
  expect(formStyles.background).toBe('rgb(251, 244, 229)');
  expect(formStyles.radius).toBe('6px');
  await hero.getByRole('link', { name: /^(View menu|Ask about the menu)$/ }).click();
  if (await page.locator('[data-menu-booklet]').count() === 0) {
    // The owner-unconfirmed menu must not be replaced with placeholder dishes.
    const menu = page.locator('#menu');
    await expect(menu.getByRole('heading', { name: 'Ask about the current menu.' })).toBeVisible();
    await expect(menu.getByRole('link', { name: 'Ask about the current menu' })).toBeVisible();
    await expect(menu.getByRole('link', { name: 'Ask on WhatsApp ↗' })).toBeVisible();
  } else {
    expect(await page.locator('.restaurant-tabs a').first().evaluate(element => getComputedStyle(element).borderRadius)).toBe('6px');
    expect(await page.locator('#breakfast').evaluate(element => getComputedStyle(element).backgroundImage)).toContain('repeating-linear-gradient');
  }
  await expect(page.locator('.restaurant-hero .button-primary')).toBeVisible();
  await expect(page.locator('.restaurant-instagram-panel a.button')).toBeVisible();

  const widths = await page.evaluate(() => ({
    client: document.documentElement.clientWidth,
    scroll: document.documentElement.scrollWidth
  }));
  expect(widths.scroll).toBeLessThanOrEqual(widths.client);
});
