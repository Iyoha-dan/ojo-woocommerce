// Turns Òjò's product list (../ojo-perfume/src/data/shop.ts) into products.json for the shop.
import { writeFileSync } from 'node:fs';
import { PRODUCTS, ITEMS } from '../../ojo-perfume/src/data/shop.ts';
const out = PRODUCTS.map((p) => ({
  slug: p.slug, name: p.name, line: p.line, description: p.long, image: p.card,
  alt: p.slug === 'perfume' ? 'Òjò perfume, a round glass bottle with a clay ball for a cap, on dry red ground' : p.alt,
  wear: p.sizes.length > 1 ? 'perfume' : 'spray',
  scent: p.time.map(([, notes]) => notes),
  care: Object.fromEntries(p.facts)['Take care'],
  sizes: p.sizes.map((s) => ({ label: s.label, price: ITEMS[s.item].price })),
}));
writeFileSync(new URL('./products.json', import.meta.url), JSON.stringify(out, null, 2) + '\n');
console.log(out.length, 'products');
