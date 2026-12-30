# Òjò: a WooCommerce demo shop

A small WordPress and WooCommerce shop with a custom field plugin and its own block theme. Òjò is an imaginary Lagos perfume brand, so nothing here is really for sale.

**[Try it live](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/Iyoha-dan/ojo-woocommerce/main/blueprint.json)**. It starts a full WordPress in your browser, which takes about a minute. You are logged in as the owner of your own private copy, so change anything you like.

![Harmattan product page, with the scent timeline under the Add to cart button](docs/product.png)

## The custom field

A perfume smells different after ten minutes than after three hours, and shoppers want to know how. The plugin, [Scent Timeline](plugin/scent-timeline/scent-timeline.php), adds that to every product.

The shop owner fills in four fields on the product's General tab:

![The four scent fields in the WooCommerce product editor](docs/fields.png)

- **Safe to type in.** Text is cleaned when it is saved and escaped when it is shown.
- **Empty fields disappear.** Leave out one step and only that step goes. Leave out all of them and the whole section goes.
- **Works with any theme.** Block themes get a "Scent timeline" block. Classic themes get it after the short description, through a WooCommerce hook.

To see it work: open the live shop, choose **Edit product** in the top bar, change a scent note under **General**, and press **Update**.

## The theme

[`theme/ojo`](theme/ojo) is a block theme written from scratch: colours, type and spacing in `theme.json`, and one short stylesheet. The grids fit as many columns as there is room for, from 320 px phones up.

## Run it on your computer

Needs Node.js 20 or newer. No PHP or database to install.

```bash
npm install
npm start        # http://127.0.0.1:9470
```

## Tests

With the shop running, these Playwright tests can run side by side:

```bash
npm run test:shop      # products, prices, scent steps, sizes, cart
npm run test:widths    # nothing scrolls sideways at 320, 390, 768 and 1440 px
npm run test:owner     # edits the fields in wp-admin: quotes, accents, pasted scripts, empty fields
```

## What's where

| Folder | What it holds |
|---|---|
| `plugin/scent-timeline` | The custom field plugin |
| `theme/ojo` | The block theme |
| `demo` | Products, pictures and the script that stocks the shop |
| `tests` | Playwright tests |
| `blueprint.json` | Setup for the live link |

Built by [Daniel Iyoha](https://daniel-iyoha.web.app) with Claude Code. Code is GPL-2.0-or-later. Proza Libre is under the SIL Open Font License.
