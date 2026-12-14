const { test, expect } = require('@playwright/test');

async function expectWhatsAppLink(link, dateLabel = /Travel date|Preferred date/) {
  await expect(link).toHaveAttribute('href', /^https:\/\/wa\.me\//);
  await expect(link).toHaveAttribute('target', '_blank');
  await expect(link).toHaveAttribute('rel', /noopener/);
  const target = new URL(await link.getAttribute('href'));
  const message = target.searchParams.get('text') || '';
  expect(message).toMatch(dateLabel);
  expect(message).toMatch(/current price|current quote|total price/i);
}

test('Fort walk describes its intended stops and sends price enquiries to WhatsApp', async ({ page }) => {
  const response = await page.goto('/city-tour.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  await expect(page.getByRole('heading', { level: 1, name: 'Guided walk inside Jaisalmer Fort' })).toBeVisible();
  await expect(page.getByRole('heading', { name: 'Jain temples inside Jaisalmer Fort' })).toBeVisible();
  await expect(page.getByRole('heading', { name: 'Palace Museum' })).toBeVisible();
  await expect(page.getByRole('heading', { name: 'Heritage street walk' })).toBeVisible();

  const languages = page.locator('.tour-language-list');
  for (const language of ['English', 'Hindi', 'Bengali', 'Italian', 'French', 'Spanish', 'German']) {
    await expect(languages).toContainText(language);
  }
  await expectWhatsAppLink(page.getByRole('link', { name: 'Ask about route, guide & price on WhatsApp' }));
  await expect(page.locator('main')).not.toContainText(/₹\s*[\d,]+|\bINR\s*[\d,]+/i);
});

test('car service page shows confirmed vehicles, routes, driver languages and fares', async ({ page }) => {
  const response = await page.goto('/car-rental.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  await expect(page.getByRole('heading', { level: 1, name: 'Private airport transfers and intercity cars' })).toBeVisible();
  await expect(page.getByRole('heading', { name: 'Car with hotel stays' })).toBeVisible();
  await expect(page.getByRole('heading', { name: 'Vehicle only' })).toBeVisible();
  await expect(page.locator('main')).toContainText('SUV');
  const vehicles = page.getByRole('region', { name: 'Choose a vehicle' });
  for (const model of ['Toyota Etios sedan', 'Toyota Innova Crysta', 'Force Tempo Traveller minibus']) {
    const photo = vehicles.getByRole('img', { name: model, exact: true });
    await photo.scrollIntoViewIfNeeded();
    expect(await photo.evaluate(image => image.decode().then(() => image.naturalWidth))).toBeGreaterThan(0);
  }
  await expect(page.locator('main')).toContainText('sedan');
  await expect(page.locator('main')).toContainText('Hindi and English');
  await expect(page.locator('.car-route-ideas')).toContainText('These are sample city combinations.');
  await expectWhatsAppLink(page.getByRole('link', { name: 'Request a car quote on WhatsApp' }), /Pickup date and location.*Drop-off date and location/);
  const fares = page.locator('.transfer-table');
  await expect(fares.getByRole('row', { name: /Jaisalmer Airport/ })).toContainText('₹1,100 per sedan');
  await expect(fares.getByRole('row', { name: /Jodhpur/ })).toContainText('₹6,800');
  for (const city of ['Jaipur', 'Udaipur']) {
    await expect(fares.getByRole('row', { name: new RegExp(city) })).toContainText('₹11,000');
  }
});

test('legacy tours redirect to the free daily guided walk', async ({ page }) => {
  for (const route of ['/half-day-jaisalmer-tour.php', '/full-day-jaisalmer-tour.php']) {
    const response = await page.request.get(route, { maxRedirects: 0 });
    expect(response.status()).toBe(301);
    expect(response.headers().location).toBe('guided-jaisalmer-tour.php');
  }

  await page.goto('/guided-jaisalmer-tour.php');
  await expect(page.getByRole('heading', { level: 1, name: 'Free guided walk in Jaisalmer' })).toBeVisible();
  await expect(page.locator('main')).toContainText('9 am every day');
  await expect(page.locator('main')).toContainText('2.5 hours');
  await expect(page.locator('main')).toContainText('English only');
  await expect(page.locator('#guided-options .heritage-trail h3')).toHaveText([
    'Garh Jaisal Haveli', 'Jain temples', 'Fort lanes', 'Old-city streets',
    'Historic havelis', 'Fort Square or Fort Gate',
  ]);
  await page.getByRole('link', { name: 'How to join' }).click();
  await expect(page.locator('#guided-registration')).toContainText('Sign up in person at Garh Jaisal Haveli');

  await page.goto('/pack.php');
  await expect(page.locator('#city-options a[href="guided-jaisalmer-tour.php"]')).toHaveCount(1);
});

test('Directions has a responsive map and preserves the exact hotel Google Maps target', async ({ page }) => {
  const response = await page.goto('/direction.php', { waitUntil: 'domcontentloaded' });
  expect(response).not.toBeNull();
  expect(response.status()).toBeLessThan(400);
  const map = page.locator('.arrival-map');
  await expect(map.getByRole('heading', { name: 'Map & address' })).toBeVisible();
  await expect(map.locator('iframe')).toHaveAttribute('title', 'Map of Garh Jaisal Haveli near Fort Kotari Para inside Jaisalmer Fort');
  await expect(map.getByRole('link', { name: 'Open exact hotel pin in Google Maps' }))
    .toHaveAttribute('href', 'https://maps.app.goo.gl/nAbRiZhv78FSbju48');
});

test('Fort walk, car service and Directions pages fit all required responsive widths', async ({ page }) => {
  for (const route of ['/city-tour.php', '/car-rental.php', '/direction.php']) {
    for (const width of [320, 390, 1280, 1440]) {
      await page.setViewportSize({ width, height: 900 });
      const response = await page.goto(route, { waitUntil: 'domcontentloaded' });
      expect(response, route + ' should return a response').not.toBeNull();
      expect(response.status(), route + ' should load at ' + width + 'px').toBeLessThan(400);
      const size = await page.evaluate(() => ({
        viewport: window.innerWidth,
        document: document.documentElement.scrollWidth,
      }));
      expect(size.document, route + ' must not overflow at ' + width + 'px')
        .toBeLessThanOrEqual(size.viewport + 1);
    }
  }
});
