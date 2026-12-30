import { defineConfig } from '@playwright/test';
// Needs the shop running first: node start.mjs
// WordPress in the sandbox takes about 10 seconds a page, so the time limits are long.
// Run the parts side by side: npm run test:shop, test:widths and test:owner.
export default defineConfig({
  testDir: 'tests', workers: 1, timeout: 180_000, expect: { timeout: 30_000 },
  use: { baseURL: process.env.SHOP_URL ?? 'http://127.0.0.1:9470', channel: 'chrome' },
  projects: [{ name: 'shopper', testMatch: 'shopper.spec.mjs' }, { name: 'owner', testMatch: 'owner.spec.mjs' }],
});
