// The shop owner's side: edits a product in wp-admin, checks the product page, then puts it back.
import { test, expect } from '@playwright/test';
const steps = '.scent-timeline__notes';

async function save(page, id, values) {
  await page.goto(`/wp-admin/post.php?post=${id}&action=edit`);
  for (const [key, value] of Object.entries(values)) {
    const field = page.locator(`#${key}`);
    if (key === '_scent_wear') await field.selectOption(value); else await field.fill(value);
  }
  await page.locator('#publish').click();
  await expect(page.locator('#message.updated')).toContainText('Product updated');
}

test('scent fields save, clean up unsafe text, and hide when empty', async ({ page }) => {
  test.setTimeout(480_000);
  await page.goto('/product/zobo-evening/');
  const id = await page.evaluate(() => document.body.className.match(/postid-(\d+)/)[1]);
  const original = { _scent_wear: 'spray', _scent_first: 'Hibiscus', _scent_next: 'Clove', _scent_last: 'Orange peel' };
  try {
    // Filled in, with quotes, an accent and a script someone pasted.
    await save(page, id, { _scent_wear: 'perfume', _scent_first: `Mum's "zobo" & orò`, _scent_next: '<script>window.hacked = 1</script>Clove <b>bud</b>' });
    await expect(page.locator('#_scent_first')).toHaveValue(`Mum's "zobo" & orò`);
    await page.goto('/product/zobo-evening/');
    await expect(page.locator(steps)).toHaveText([`Mum's "zobo" & orò`, 'Clove bud', 'Orange peel']);
    await expect(page.locator('.scent-timeline__time').last()).toHaveText('Up to 8 hours');
    expect(await page.evaluate(() => window.hacked)).toBeUndefined();

    // One step empty: only that step goes.
    await save(page, id, { _scent_next: '' });
    await page.goto('/product/zobo-evening/');
    await expect(page.locator(steps)).toHaveCount(2);

    // All empty: no heading left on its own.
    await save(page, id, { _scent_first: '', _scent_last: '' });
    await page.goto('/product/zobo-evening/');
    await expect(page.locator('h1')).toHaveText('Zobo Evening');
    await expect(page.locator('.scent-timeline')).toHaveCount(0);
  } finally {
    await save(page, id, original);
  }
});
