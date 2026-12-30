// Retakes the README pictures from the running shop: node docs/shots.mjs
import { chromium } from '@playwright/test';
const at = (n) => new URL(`./${n}`, import.meta.url).pathname.slice(process.platform === 'win32' ? 1 : 0);
const b = await chromium.launch({ channel: 'chrome' });
const p = await b.newPage({ viewport: { width: 1366, height: 860 }, baseURL: 'http://127.0.0.1:9470' });
p.setDefaultTimeout(60_000);
await p.goto('/product/harmattan/');
const id = await p.evaluate(() => document.body.className.match(/postid-(\d+)/)[1]);
await p.addStyleTag({ content: '#wpadminbar{display:none}html{margin-top:0!important}' });
await p.locator('.woocommerce-variation-price').waitFor();
await p.waitForTimeout(1000); // the price fades in
await p.screenshot({ path: at('product.png') });
await p.goto(`/wp-admin/post.php?post=${id}&action=edit`);
await p.locator('#_scent_first').scrollIntoViewIfNeeded();
await p.locator('#woocommerce-product-data').screenshot({ path: at('fields.png') });
await b.close();
