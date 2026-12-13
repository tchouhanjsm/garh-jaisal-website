const { test, expect } = require('@playwright/test');

test('one Heritage Room booking path and seven optional preferences remain accessible without JavaScript', async ({ browser, baseURL }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Exercise both desktop and mobile widths in one project.');
  const context = await browser.newContext({ baseURL, javaScriptEnabled: false });
  try {
    const page = await context.newPage();
    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await page.locator('.hero-content').getByRole('link', { name: 'View room rates' }).click();
    await expect(page).toHaveURL(/room\.php#room-rates$/);
    await expect(page.locator('.rooms-hero-note')).toContainText('subject to availability');
    const hero = page.locator('.rooms-hero-actions .button-primary');
    await expect(hero).toHaveText('Check availability');
    await expect(hero).toHaveAttribute('href', /https:\/\/asiatech\.in\/booking_engine\/index3/);
    await expect(hero).toHaveAttribute('rel', /noopener/);
    const cards = page.locator('.room-card');
    await expect(cards).toHaveCount(7);
    const names = await cards.locator('h3').allTextContents();
    expect(new Set(names).size).toBe(7);
    await expect(cards.locator('.room-book, [data-room-compare-toggle]')).toHaveCount(0);
    await expect(page.locator('[data-room-finder]')).toHaveCount(0);
    await expect(page.getByRole('link', { name: 'View room rates' })).toHaveAttribute('href', '#room-rates');
    await expect(page.locator('#room-rates .guest-review')).toContainText('Sarah');
    await expect(page.locator('#room-rates .guest-review a[href*="booking.com"]')).toHaveCount(1);
    await expect(page.locator('#room-rates').getByRole('link', { name: 'Read guest reviews on Tripadvisor' }))
      .toHaveAttribute('href', /^https:\/\/www\.tripadvisor\.com\/Hotel_Review-g297667-d633869-/);
    const rates = page.getByRole('region', { name: 'Heritage Room rates' });
    await expect(rates).toContainText('including taxes');
    await expect(rates.locator('#before-you-book')).toHaveCount(0);
    await expect(page.getByRole('link', { name: 'Payment and cancellation', exact: true }))
      .toHaveAttribute('href', 'booking-policy.php#cancellation-policy');
    const periods = rates.locator('.room-rate-card');
    await expect(periods).toHaveCount(2);
    for (const [i, details] of [
      [0, ['1 October 2026 – 31 March 2027', '₹5,500', '₹4,700']],
      [1, ['21 December 2026 – 4 January 2027', '₹6,500', '₹5,700']],
    ]) {
      for (const detail of details) await expect(periods.nth(i)).toContainText(detail);
    }
    const extra = rates.locator('.room-rate-extra');
    await expect(extra).toContainText('For separate sleeping arrangements');
    await expect(extra).toContainText('2 guests in total, including children');
    await expect(extra).toContainText('₹1,800');
    await expect(extra).toContainText('₹1,500');
    const availability = rates.getByRole('link', { name: 'Check availability' });
    await expect(availability).toHaveAttribute('href', await hero.getAttribute('href'));
    expect(new URL(await availability.getAttribute('href')).searchParams.get('token')).toBe('NjA2Ng==');
    const taggedRooms = await cards.filter({ hasText: 'Extra bed on request' }).locator('h3').allTextContents();
    expect(taggedRooms.sort()).toEqual(['Green Room', 'Opium Room', 'Rising Sun Room', 'Sweet Purple Room']);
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
