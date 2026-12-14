const { test, expect } = require('@playwright/test');

test.describe('Contact layout and anti-spam regressions', () => {
  test('keeps the honeypot out of sight and avoids overlaying contact content', async ({ page }) => {
    const response = await page.goto('/contact.php', { waitUntil: 'domcontentloaded' });
    expect(response, 'Contact page must return an HTTP response').not.toBeNull();
    expect(response.status(), 'Contact page must be available').toBeLessThan(400);

    await expect(page.locator('.contact-dock')).toHaveCount(0);
    await expect(page.locator('.mobile-cta')).toHaveCount(0);

    const form = page.locator('form.contact-form');
    const honeypot = form.locator('.hp-field');
    await expect(honeypot).toHaveAttribute('aria-hidden', 'true');
    await expect(honeypot.locator('[name="website"]')).toHaveAttribute('tabindex', '-1');

    const honeypotBox = await honeypot.boundingBox();
    expect(honeypotBox, 'Honeypot remains in the form DOM for server-side detection').not.toBeNull();
    expect(honeypotBox.x, 'Honeypot is positioned outside the visible page').toBeLessThan(-1000);
    expect(honeypotBox.width).toBeLessThanOrEqual(1);
    expect(honeypotBox.height).toBeLessThanOrEqual(1);

    const whatsapp = page.locator('.contact-whatsapp-button');
    const configuredWhatsAppLink = page.locator('a[data-cta-id="whatsapp-footer"]').first();
    await expect(whatsapp).toHaveCount(1);
    await expect(whatsapp).toHaveAttribute('href', await configuredWhatsAppLink.getAttribute('href'));
    await expect(whatsapp).toHaveAttribute('target', '_blank');
    await expect(whatsapp).toHaveAttribute('rel', /noopener/);

    // The Contact page has inline Call, WhatsApp and booking paths; other pages retain persistent quick actions.
    await page.goto('/', { waitUntil: 'domcontentloaded' });
    await expect(page.locator('.contact-dock')).toHaveCount(1);
    await expect(page.locator('.mobile-cta')).toHaveCount(1);
  });

  test('keeps Contact facts and the enquiry form aligned at the current viewport', async ({ page }) => {
    const response = await page.goto('/contact.php', { waitUntil: 'domcontentloaded' });
    expect(response, 'Contact page must return an HTTP response').not.toBeNull();
    expect(response.status(), 'Contact page must be available').toBeLessThan(400);

    const layout = await page.locator('.contact-layout').evaluate((root) => {
      const facts = root.querySelector('.contact-facts').getBoundingClientRect();
      const form = root.querySelector('.contact-form').getBoundingClientRect();
      return {
        viewportWidth: window.innerWidth,
        documentWidth: document.documentElement.scrollWidth,
        facts: {
          left: facts.left,
          right: facts.right,
          top: facts.top,
          bottom: facts.bottom,
          width: facts.width,
        },
        form: {
          left: form.left,
          right: form.right,
          top: form.top,
          bottom: form.bottom,
          width: form.width,
        },
      };
    });

    expect(layout.documentWidth, 'Contact page must not overflow horizontally').toBeLessThanOrEqual(layout.viewportWidth + 1);
    expect(layout.form.left, 'Form stays inside the visible viewport').toBeGreaterThanOrEqual(0);
    expect(layout.form.right, 'Form stays inside the visible viewport').toBeLessThanOrEqual(layout.viewportWidth + 1);
    expect(layout.facts.width, 'Contact information must have a measurable column').toBeGreaterThan(0);
    expect(layout.form.width, 'Enquiry form must have a measurable column').toBeGreaterThan(0);

    if (layout.viewportWidth > 800) {
      expect(layout.form.left, 'Desktop columns have clear separation').toBeGreaterThanOrEqual(layout.facts.right + 20);
      expect(Math.abs(layout.form.top - layout.facts.top), 'Desktop columns align at the top').toBeLessThanOrEqual(2);
    } else {
      expect(layout.form.top, 'Mobile stacks the form below contact information').toBeGreaterThan(layout.facts.bottom);
    }
  });
});

test('quick enquiry opens on the current page and preserves a draft after a CAPTCHA error', async ({ page }, testInfo) => {
  test.skip(!['mobile-320', 'desktop-1280'].includes(testInfo.project.name), 'Check the contact dock on narrow mobile and desktop.');
  await page.route('https://www.google.com/recaptcha/**', route => route.abort());
  await page.route(/\/js\/quick-enquiry\.js(?:\?|$)/, async route => {
    if (route.request().frame() !== page.mainFrame()) {
      // A delayed iframe script previously left the form interactive before Escape worked.
      await new Promise(resolve => setTimeout(resolve, 900));
    }
    await route.continue();
  });
  await page.goto('/', { waitUntil: 'domcontentloaded' });
  const trigger = page.getByRole('link', { name: 'Enquire', exact: true });
  const dialog = page.getByRole('dialog', { name: 'Send a quick enquiry' });
  await expect(page.locator('#quick-enquiry-dialog iframe')).not.toHaveAttribute('src', /./);
  await trigger.click();
  await expect(dialog).toBeVisible();
  await expect(page).toHaveURL(/\/$/);

  const frame = page.frameLocator('iframe[title="Quick enquiry form"]');
  const topics = frame.getByLabel('What can we help with?');
  await expect(topics.locator('option')).toHaveText(['Choose a topic', 'Room', 'Desert tour', 'Transport service', 'Pickup']);
  await frame.getByLabel('Name', { exact: true }).fill('Synthetic guest');
  await frame.getByLabel('Email', { exact: true }).fill('guest@example.invalid');
  await topics.selectOption('pickup');
  await frame.getByLabel('Message', { exact: true }).fill('Synthetic pickup enquiry');
  await frame.getByRole('checkbox').check();
  await frame.getByRole('button', { name: 'Send enquiry' }).click();
  await expect(frame.getByRole('alert')).toContainText('The security check did not pass');
  await expect(topics).toHaveValue('pickup');
  await expect(frame.getByLabel('Message', { exact: true })).toHaveValue('Synthetic pickup enquiry');
  await frame.getByLabel('Message', { exact: true }).press('Escape');
  await expect(dialog).toBeHidden();
  await expect(trigger).toBeFocused();
});

test('full contact retries preserve a session-bound enquiry draft once', async ({ page, browser }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'The retry storage path is shared across viewport sizes.');
  await page.route('https://www.google.com/recaptcha/**', route => route.abort());
  await page.goto('/contact.php?topic=arrival', { waitUntil: 'domcontentloaded' });

  const form = page.locator('#contact-form');
  const message = 'Our train arrives at 8 pm. <Please confirm the route & meeting point.>';
  const response = await page.request.post('/mail.php', {
    maxRedirects: 0,
    form: {
      csrf_token: await form.locator('[name="csrf_token"]').inputValue(),
      enquiry_context_token: await form.locator('[name="enquiry_context_token"]').inputValue(),
      name: 'Synthetic Guest',
      email: 'guest@example.invalid',
      phone: '+1 202 555 0127',
      message,
      consent: '1',
    },
  });

  expect(response.status()).toBe(302);
  const retry = new URL(response.headers().location, page.url());
  expect(retry.search).toMatch(/^\?topic=arrival&error=captcha&retry=[a-f0-9]{32}$/);
  expect(retry.hash).toBe('#contact-error');

  const otherSession = await browser.newContext({ baseURL: new URL(page.url()).origin });
  try {
    await otherSession.route('https://www.google.com/recaptcha/**', route => route.abort());
    const other = await otherSession.newPage();
    await other.goto(retry.href, { waitUntil: 'domcontentloaded' });
    await expect(other.locator('#name')).toHaveValue('');
  } finally {
    await otherSession.close();
  }

  await page.goto(retry.href.replace('topic=arrival', 'topic=dining'), { waitUntil: 'domcontentloaded' });
  await expect(page.locator('#name')).toHaveValue('');

  const result = await page.goto(retry.href, { waitUntil: 'domcontentloaded' });
  expect(result.headers()['cache-control']).toContain('no-store');
  await expect(page.locator('meta[name=referrer]')).toHaveAttribute('content', 'no-referrer');
  await expect(page.locator('#contact-error')).toBeFocused();
  await expect(page.locator('#name')).toHaveValue('Synthetic Guest');
  await expect(page.locator('#email')).toHaveValue('guest@example.invalid');
  await expect(page.locator('#phone')).toHaveValue('+1 202 555 0127');
  await expect(page.locator('#message')).toHaveValue(message);
  await expect(page.locator('#consent')).toBeChecked();

  await page.reload({ waitUntil: 'domcontentloaded' });
  await expect(page.locator('#name')).toHaveValue('');
  await expect(page.locator('#message')).not.toHaveValue(message);
});

test('quick retry drafts require the matching session and token, and honeypot submissions retain no draft', async ({ page, browser }, testInfo) => {
  test.skip(testInfo.project.name !== 'desktop-1280', 'Quick retry storage is shared across viewport sizes.');
  await page.route('https://www.google.com/recaptcha/**', route => route.abort());
  await page.goto('/contact.php?view=quick', { waitUntil: 'domcontentloaded' });
  const fields = {
    csrf_token: await page.locator('[name="csrf_token"]').inputValue(),
    form_variant: 'quick',
    name: 'Synthetic Guest',
    email: 'guest@example.invalid',
    quick_topic: 'pickup',
    message: 'Synthetic arrival details',
    consent: '1',
  };
  const response = await page.request.post('/mail.php', { form: fields, maxRedirects: 0 });
  expect(response.status()).toBe(302);
  const retry = new URL(response.headers().location, page.url());
  expect(retry.search).toMatch(/^\?view=quick&error=captcha&retry=[a-f0-9]{32}$/);
  await page.goto('/contact.php?view=quick&error=captcha', { waitUntil: 'domcontentloaded' });
  await expect(page.locator('#quick-name')).toHaveValue('');

  const other = await browser.newContext();
  try {
    await other.route('https://www.google.com/recaptcha/**', route => route.abort());
    const otherPage = await other.newPage();
    await otherPage.goto(retry.href, { waitUntil: 'domcontentloaded' });
    await expect(otherPage.locator('#quick-name')).toHaveValue('');
  } finally {
    await other.close();
  }
  const restored = await page.goto(retry.href, { waitUntil: 'domcontentloaded' });
  expect(restored.headers()['cache-control']).toContain('no-store');
  expect(restored.headers()['referrer-policy']).toBe('no-referrer');
  await expect(page.locator('#quick-name')).toHaveValue(fields.name);
  await expect(page.locator('#quick-message')).toHaveValue(fields.message);
  await page.reload({ waitUntil: 'domcontentloaded' });
  await expect(page.locator('#quick-name')).toHaveValue('');

  const spam = await page.request.post('/mail.php', { form: { ...fields, website: 'spam' }, maxRedirects: 0 });
  expect(spam.headers().location).toBe('contact.php?view=quick&error=send');
  await page.goto(new URL(spam.headers().location, page.url()).href, { waitUntil: 'domcontentloaded' });
  await expect(page.locator('#quick-name')).toHaveValue('');
  await expect(page.locator('#quick-message')).toHaveValue('');
});


test('stay requests validate dates and preserve the room count on retry', async ({ page }, testInfo) => {
  test.skip(!['mobile-320', 'desktop-1280'].includes(testInfo.project.name), 'Check the shared validation and form at two viewport sizes.');
  await page.route('https://www.google.com/recaptcha/**', route => route.abort());
  await page.goto('/contact.php?topic=stay', { waitUntil: 'domcontentloaded' });
  const form = page.locator('#contact-form');
  const checkIn = new Date(Date.now() + 3 * 86400000).toISOString().slice(0, 10);
  const checkOut = new Date(Date.now() + 7 * 86400000).toISOString().slice(0, 10);
  const payload = {
    csrf_token: await form.locator('[name=csrf_token]').inputValue(),
    enquiry_context_token: await form.locator('[name=enquiry_context_token]').inputValue(),
    name: 'Synthetic Guest',
    email: 'guest@example.invalid',
    phone: '+1 202 555 0127',
    stay_check_in: checkIn,
    stay_check_out: checkOut,
    stay_room_count: '2',
    message: 'Validation only.',
    consent: '1',
  };
  const invalid = await page.request.post('/mail.php', {
    maxRedirects: 0,
    form: { ...payload, stay_check_out: checkIn, 'g-recaptcha-response': 'validation-only' },
  });
  expect(invalid.headers().location).toContain('error=stay-details');
  const noCaptcha = await page.request.post('/mail.php', { maxRedirects: 0, form: payload });
  expect(noCaptcha.headers().location).toContain('error=captcha');
  await page.goto('/' + noCaptcha.headers().location, { waitUntil: 'domcontentloaded' });
  await expect(form.getByLabel('Check-in', { exact: true })).toHaveValue(checkIn);
  await expect(form.getByLabel('Check-out', { exact: true })).toHaveValue(checkOut);
  await expect(form.getByLabel('Number of rooms', { exact: true })).toHaveValue('2');
  expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(page.viewportSize().width + 1);
});
