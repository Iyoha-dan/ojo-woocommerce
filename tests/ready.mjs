// Waits until the shop is stocked. It answers requests before its setup has finished.
import { request } from '@playwright/test';
const shop = await request.newContext({ baseURL: process.env.SHOP_URL ?? 'http://127.0.0.1:9470' }); // keeps the login cookie
const end = Date.now() + 8 * 60_000;
for (;;) {
  const list = await shop.get('/wp-json/wc/store/v1/products?per_page=20', { timeout: 30_000 }).then((r) => r.json()).catch(() => []);
  if (list.length === 10) break;
  if (Date.now() > end) { console.error('The shop was not ready after 8 minutes.'); process.exit(1); }
  await new Promise((r) => setTimeout(r, 3000));
}
console.log('Shop is ready.');
await shop.dispose();
