const { test, expect } = require('@playwright/test');

test('Fort at Dusk tokens, CTA contrast and responsive navigation remain usable', async ({ page }) => {
  await page.goto('/', { waitUntil: 'domcontentloaded' });

  const tokens = await page.evaluate(() => {
    const root = getComputedStyle(document.documentElement);
    return {
      night: root.getPropertyValue('--night').trim().toLowerCase(),
      brass: root.getPropertyValue('--gold').trim().toLowerCase(),
      parchment: root.getPropertyValue('--parchment').trim().toLowerCase(),
      peacock: root.getPropertyValue('--peacock').trim().toLowerCase()
    };
  });
  expect(tokens).toEqual({
    night: '#152636',
    brass: '#eed29d',
    parchment: '#fbf4e5',
    peacock: '#1d7472'
  });

  const eyebrow = page.locator('main.thar-sunset-story--home .hero-content > .eyebrow');
  await expect(eyebrow).toBeVisible();
  const eyebrowSize = await eyebrow.evaluate(element => parseFloat(getComputedStyle(element).fontSize));
  expect(eyebrowSize, 'The primary homepage hero eyebrow must remain readable at the current viewport').toBeGreaterThanOrEqual(13);

  const primaryAction = page.locator('.button-primary').first();
  const primaryBox = await primaryAction.boundingBox();
  expect(primaryBox).not.toBeNull();
  expect(primaryBox.height).toBeGreaterThanOrEqual(44);
  const primaryRadius = await primaryAction.evaluate(element => getComputedStyle(element).borderTopLeftRadius);
  expect(primaryRadius).toBe('2px');

  const motifContent = await page.locator('main.thar-sunset-story .section-head .eyebrow').first().evaluate(element => getComputedStyle(element, '::before').content);
  expect(motifContent).toBe('none');

  const width = page.viewportSize().width;
  const navToggle = page.locator('.nav-toggle');
  const nav = page.locator('#main-nav');
  if (width <= 1080) {
    await expect(navToggle).toBeVisible();
    const toggleBox = await navToggle.boundingBox();
    expect(toggleBox).not.toBeNull();
    expect(toggleBox.width).toBeGreaterThanOrEqual(44);
    expect(toggleBox.height).toBeGreaterThanOrEqual(44);

    await navToggle.click();
    await expect(nav).toBeVisible();
    await expect(nav.getByRole('link', { name: 'Rooms', exact: true })).toHaveAttribute('href', 'room.php');
    await expect(nav.getByRole('link', { name: 'Experiences', exact: true })).toHaveAttribute('href', 'pack.php');
    const experiencesSubmenu = nav.getByRole('button', { name: 'Experiences submenu' });
    await expect(experiencesSubmenu).toHaveAttribute('aria-expanded', 'false');
    await experiencesSubmenu.click();
    await expect(experiencesSubmenu).toHaveAttribute('aria-expanded', 'true');
    await expect(nav.getByRole('link', { name: 'Private transport', exact: true })).toHaveAttribute('href', 'car-rental.php');
    await expect(nav.getByRole('link', { name: 'Journal', exact: true })).toHaveAttribute('href', 'blog.php');
  } else {
    await expect(navToggle).toBeHidden();
    await expect(nav).toBeVisible();
  }

  const noOverflow = await page.evaluate(() => document.documentElement.scrollWidth <= document.documentElement.clientWidth);
  expect(noOverflow, 'foundation must not introduce horizontal overflow').toBe(true);

  await page.emulateMedia({ reducedMotion: 'reduce' });
  const reducedMotionState = await page.locator('main.thar-sunset-story--home .home-room-card').first().evaluate((card) => ({
    transitionDuration: getComputedStyle(card).transitionDuration,
    hoverTransform: (() => {
      card.dispatchEvent(new MouseEvent('mouseenter', { bubbles: true }));
      return getComputedStyle(card).transform;
    })(),
  }));
  expect(reducedMotionState.transitionDuration.split(',').every(value => parseFloat(value) === 0),
    'Homepage room cards must not animate when reduced motion is requested').toBe(true);
  expect(reducedMotionState.hoverTransform, 'Reduced-motion hover must not translate the card').toBe('none');
});
