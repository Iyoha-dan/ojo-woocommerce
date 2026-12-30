import { test, expect } from '@playwright/test';
import { readFileSync } from 'node:fs';
const products = JSON.parse(readFileSync(new URL('../demo/products.json', import.meta.url)));

test('the shop lists all ten products with prices', async ({ page }) => {
  await page.goto('/shop/');
  const cards = page.locator('.ojo-shop .wc-block-product');
  await expect(cards).toHaveCount(10);
  for (const p of products) await expect(cards.filter({ has: page.getByRole('heading', { name: p.name, exact: true }) })).toContainText(p.sizes[0].price.toLocaleString('en-US'));
});

for (const [slug, first] of [['harmattan', 'First 15 minutes'], ['mango-rain', 'First 10 minutes']]) {
  test(`${slug} shows its three scent steps, once and in order`, async ({ page }) => {
    const p = products.find((x) => x.slug === slug);
    await page.goto(`/product/${slug}/`);
    await expect(page.locator('.scent-timeline')).toHaveCount(1);
    await expect(page.locator('.scent-timeline__notes')).toHaveText(p.scent);
    await expect(page.locator('.scent-timeline__time').first()).toHaveText(first);
    await expect(page.locator('h1')).toHaveCount(1);
  });
}

test('picking 100 ml changes the price, and it goes in the cart', async ({ page }) => {
  await page.goto('/product/harmattan/');
  await page.getByLabel('Size').selectOption('100 ml');
  await expect(page.locator('.woocommerce-variation-price')).toContainText('110,000');
  await page.getByRole('button', { name: 'Add to cart' }).click();
  await page.goto('/cart/');
  await expect(page.getByRole('main')).toContainText('Harmattan');
  await expect(page.getByRole('main')).toContainText('110,000');
});

for (const width of [320, 390, 768, 1440]) {
  test(`nothing scrolls sideways at ${width}px`, async ({ page }) => {
    await page.setViewportSize({ width, height: 800 });
    for (const path of ['/', '/shop/', '/product/harmattan/']) {
      await page.goto(path);
      expect(await page.evaluate(() => document.documentElement.scrollWidth - innerWidth), path).toBeLessThanOrEqual(0);
    }
  });
}
