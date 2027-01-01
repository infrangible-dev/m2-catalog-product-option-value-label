# Infrangible Catalog Product Option Value Label

Adds a prefix and a suffix to the values of customizable options, for example "New" or "2 weeks delivery time". They are
shown before and after the title on the product page.

## Features

- Works for drop-downs, multiple selects, radio buttons and checkboxes.
- The texts can be different for each store view.
- Duplicated products keep the texts.
- The titles in the cart, in orders and in emails stay unchanged.

## Configuration

Open a product in the admin and enter **Value Prefix** and **Value Suffix** for the values in the section "Customizable
Options".

A store view uses the default texts, unless you enter different ones there. If you empty a field in a store view, no
text is shown there.

## Good to know

- In drop-downs, the texts are part of the entry. Radio buttons and checkboxes show them in the elements `span.prefix`
  and `span.suffix`, which the theme can style.
- HTML in the texts is shown as text.
- The module is made for Luma and themes that are based on it.

## Hyvä

For stores with a Hyvä theme, install
[Infrangible Catalog Product Option Value Label Hyvä](https://www.infrangible.dev/modules/catalog-product-option-value-label-hyva)
(`infrangible/m2-catalog-product-option-value-label-hyva`) as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-value-label
bin/magento module:enable Infrangible_CatalogProductOptionValueLabel
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Value Label is licensed under the MIT License - see the LICENSE file for details.
