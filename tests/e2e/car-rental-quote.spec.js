const { test, expect } = require('@playwright/test');

test('private transfers are easy to find and fit the desktop and mobile navigation', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Exercise the navigation breakpoints in one test.');

  for (const width of [320, 1081, 1241, 1280]) {
    await page.setViewportSize({ width, height: 840 });
    await page.mouse.move(3, 110);
    await page.goto('/', { waitUntil: 'domcontentloaded' });
    const menu = page.getByRole('button', { name: 'Open navigation' });
    if (width === 320) {
      await menu.click();
    } else {
      const bounds = await page.locator('.nav-inner').evaluate(header => [
        '.brand', '.nav-link-group--main', '.nav-link-group--utilities', '.header-search', '.nav-book',
      ].map(selector => {
        const { left, right } = header.querySelector(selector).getBoundingClientRect();
        return { left, right };
      }));
      for (let index = 1; index < bounds.length; index++) {
        expect(bounds[index].left, 'Adjacent header controls fit at ' + width + 'px')
          .toBeGreaterThanOrEqual(bounds[index - 1].right - 1);
      }
    }
    const nav = page.getByRole('navigation', { name: 'Primary navigation' });
    const experiences = nav.getByRole('link', { name: 'Experiences', exact: true });
    const submenu = nav.getByRole('button', { name: 'Experiences submenu' });
    await expect(experiences).toBeVisible();
    if (width === 320) {
      await submenu.click();
    } else {
      await experiences.hover();
    }
    await expect(submenu).toHaveAttribute('aria-expanded', 'true');
    await expect(nav.getByRole('link', { name: 'Private transport', exact: true })).toHaveAttribute('href', 'car-rental.php');
    await expect(nav.getByRole('link', { name: 'Journal', exact: true })).toHaveAttribute('href', 'blog.php');
    await page.keyboard.press('Escape');
    await expect(submenu).toHaveAttribute('aria-expanded', 'false');
    const homeTransfer = page.getByRole('complementary', { name: 'Private transfers' });
    await expect(homeTransfer).toContainText('Airport & station pickups');
    await expect(homeTransfer).toContainText('Private cars across Rajasthan');
    await expect(homeTransfer.getByRole('link', { name: 'Request a transfer quote' }))
      .toHaveAttribute('href', 'car-rental.php#car-travel-quote');
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(width + 1);
  }

  const transferLink = page.getByRole('navigation', { name: 'Primary navigation' })
    .getByRole('link', { name: 'Experiences', exact: true });
  await transferLink.click();
  const categories = page.getByRole('navigation', { name: 'Tour categories' });
  await expect(categories.getByRole('link', { name: 'Travel journal' })).toHaveAttribute('href', 'blog.php');
  await categories.getByRole('link', { name: 'Private transfers' }).click();
  await expect(page).toHaveURL(/\/car-rental\.php$/);
  await expect(page.getByRole('link', { name: 'Request a transfer quote' }))
    .toHaveAttribute('href', '#car-travel-quote');
});

test('prepares a Delhi Airport return quote with the selected package', async ({ page, context, baseURL }, testInfo) => {
  test.skip(!['mobile-320', 'desktop-1280'].includes(testInfo.project.name), 'Check the quote on narrow mobile and desktop.');
  const origin = new URL(baseURL).origin;
  await context.route(url => url.origin !== origin, route => route.abort());
  let quoteIntent;
  await page.exposeFunction('recordQuoteIntent', event => { quoteIntent = event; });
  await page.addInitScript(() => {
    window.addEventListener('garh:car-quote-ready', () => {
      const event = window.dataLayer.find(entry => entry[0] === 'event' && entry[1] === 'click_whatsapp');
      if (event) window.recordQuoteIntent(event[2]);
    });
  });
  await page.goto('/car-rental.php', { waitUntil: 'domcontentloaded' });
  await page.getByRole('link', { name: 'Enquire about hotels and a car' }).click();

  const form = page.locator('[data-car-quote-form]');
  await expect(form.getByLabel('What would you like?')).toHaveValue('Car with hotels');
  await form.getByLabel('Stops or other details (optional)').fill('Jaipur and Jaisalmer');
  await page.getByRole('link', { name: 'Delhi Airport → Jaipur → Jodhpur → Jaisalmer → Delhi Airport' }).click();
  await expect(form.getByLabel('Sample route (optional)')).toHaveValue('Jaipur → Jodhpur → Jaisalmer');
  await expect(form.getByLabel('Pickup location')).toHaveValue('Delhi Airport');
  await expect(form.getByLabel('Drop-off location')).toHaveValue('Delhi Airport');
  await expect(form.getByLabel('Stops or other details (optional)')).toHaveValue('Jaipur and Jaisalmer');
  await form.getByLabel('Pickup date').fill('2099-01-10');
  await form.getByLabel('Drop-off date').fill('2099-01-09');
  await form.getByLabel('Passengers').fill('3');
  const dock = page.locator('.mobile-cta');
  if (testInfo.project.name === 'mobile-320') {
    await form.getByLabel('Passengers').blur();
    await expect(dock).toBeVisible();
  }
  await form.getByLabel('Luggage (optional)').fill('2 suitcases');
  if (testInfo.project.name === 'mobile-320') {
    await expect(dock).toBeHidden();
  }
  const submit = form.getByRole('button', { name: 'Continue to WhatsApp' });
  await submit.click();
  expect(await form.getByLabel('Drop-off date').evaluate(input => input.validity.rangeUnderflow)).toBe(true);
  await form.getByLabel('Drop-off date').fill('2099-01-16');

  await form.getByLabel('Pickup time').fill('14:00');
  await form.getByLabel('Vehicle preference').selectOption('SUV');

  const target = new URL(await form.getAttribute('data-whatsapp-url'));
  let draftUrl;
  await page.route(url => url.origin === target.origin, async route => {
    draftUrl = new URL(route.request().url());
    await route.fulfill({ body: 'Synthetic WhatsApp draft' });
  });
  await submit.click();
  await expect.poll(() => draftUrl?.pathname).toBe(target.pathname);
  await expect.poll(() => quoteIntent).toMatchObject({
    cta_id: 'whatsapp-car-quote',
    page_context: 'experiences',
    send_to: ['G-0C646S1FQ0', 'G-6S5PCEVXH4']
  });
  expect(JSON.stringify(quoteIntent)).not.toMatch(/suitcases|jaipur|2099-01-10|14:00|luggage space/i);
  for (const line of ['Package: Car with hotels', 'Pickup: Delhi Airport on 2099-01-10',
    'Drop-off: Delhi Airport on 2099-01-16', 'Passengers: 3', 'Luggage: 2 suitcases', 'Pickup time (India time): 14:00', 'Vehicle preference: SUV',
    'Sample route: Jaipur → Jodhpur → Jaisalmer', 'Stops or other details: Jaipur and Jaisalmer', 'the total price']) {
    expect(draftUrl.searchParams.get('text')).toContain(line);
  }
});

test('a same-day vehicle quote needs one date and direct WhatsApp works without JavaScript', async ({ page, browser, baseURL }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Check the alternate choice and no-script fallback once.');
  const origin = new URL(baseURL).origin;
  await page.route(url => url.origin !== origin, route => route.abort());
  await page.goto('/car-rental.php', { waitUntil: 'domcontentloaded' });
  await page.getByRole('link', { name: 'Enquire about a vehicle' }).click();
  await expect(page.getByLabel('What would you like?')).toHaveValue('Vehicle only');
  await page.getByLabel('Pickup location').fill('Jaisalmer Airport');
  await page.getByLabel('Drop-off location').fill('Fort Parking');
  await page.getByLabel('Pickup date').fill('2099-01-10');
  await page.getByLabel('Passengers').fill('2');
  let draft;
  await page.route('https://wa.me/**', async route => {
    draft = new URL(route.request().url()).searchParams.get('text');
    await route.fulfill({ body: 'Synthetic transfer enquiry' });
  });
  await page.getByRole('button', { name: 'Continue to WhatsApp' }).click();
  await expect.poll(() => draft).toContain('Drop-off: Fort Parking on 2099-01-10');

  const context = await browser.newContext({ baseURL, javaScriptEnabled: false });
  try {
    const page = await context.newPage();
    await context.route(url => url.origin !== origin, route => route.abort());
    await page.goto('/car-rental.php', { waitUntil: 'domcontentloaded' });
    await expect(page.locator('[data-car-quote-form]')).toBeHidden();
    const fallback = page.getByRole('link', { name: 'Request a car quote on WhatsApp' });
    await expect(fallback).toBeVisible();
    const target = new URL(await fallback.getAttribute('href'));
    expect(target.searchParams.get('text')).toContain('car with hotels or vehicle only');
  } finally {
    await context.close();
  }
});

test('route estimate and vehicle choice prefill a transfer quote', async ({ page }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'The same route estimator runs at all widths.');
  await page.setViewportSize({ width: 390, height: 844 });
  await page.goto('/car-rental.php', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('.transfer-table')).toContainText('₹1,100 per sedan');
  for (const [city, distance, sedan, suv] of [
    ['Jodhpur', 285, '5,000', '6,800'], ['Jaipur', 560, '9,000', '11,000'], ['Udaipur', 490, '9,000', '11,000'],
  ]) {
    await page.getByRole('combobox', { name: 'City', exact: true }).selectOption(city);
    const result = page.locator('[data-transfer-result]');
    await expect(result).toContainText('About ' + distance + ' km');
    await expect(result).toContainText('Sedan ₹' + sedan + ' · SUV ₹' + suv);
  }
  await page.getByRole('combobox', { name: 'Direction', exact: true }).selectOption('to');
  await expect(page.locator('[data-transfer-result]')).toContainText('Udaipur → Jaisalmer');
  await page.getByRole('link', { name: 'Request this route' }).click();
  await expect(page.getByLabel('Pickup location')).toHaveValue('Udaipur');
  await expect(page.getByLabel('Drop-off location')).toHaveValue('Jaisalmer');
  await page.getByRole('link', { name: 'Request a group vehicle' }).click();
  await expect(page.getByLabel('Vehicle preference')).toHaveValue('Minivan, Tempo Traveller or Urbania');
});
