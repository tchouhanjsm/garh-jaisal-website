const { test, expect } = require('@playwright/test');

test('previously shared room preferences still open the same contact form', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Legacy contact route is the same at each size.');
  await page.goto('/contact.php?rooms[]=green-room&rooms[]=scarlet-room', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('.contact-rooms-context')).toContainText('Green Room');
  await expect(page.locator('.contact-rooms-context')).toContainText('Scarlet Room');
  await expect(page.locator('#message')).toHaveValue(/Green Room.*Scarlet Room|Scarlet Room.*Green Room/);
});
