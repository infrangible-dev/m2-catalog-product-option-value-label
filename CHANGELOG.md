# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-catalog-product-option` 2.0, `infrangible/m2-foundation` 3.0 and `infrangible/m2-core` 5.0.
- A store view only keeps its own texts if they differ from the default ones; otherwise, it follows later changes of the
  default. Version 1 stored a copy of all texts when a product was saved in a store view. These copies stay until the
  product is saved in the store view again.
- An empty text in a store view hides the default text there. Version 1 showed the default text.
- The class `Infrangible\CatalogProductOptionValueLabel\Plugin\Framework\View\Element\Html\Select` is removed.

### Fixed

- Duplicated products lost the texts of their option values.
- The texts were deleted if other code saved option values without them.
- In shops with a table prefix, the module used the names of the tables without the prefix.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core` and the used Magento modules.

### Changed

- The fields in the product form are called "Value Prefix" and "Value Suffix". Their translations do not change the
  labels of Magento's own fields "Prefix" and "Suffix".
- The table is declared in `db_schema.xml` and allows one entry per option value and store view. The texts are kept.
- Only the drop-downs of product options are processed, not every drop-down of the shop.

### Added

- Translations into 24 languages and regions.
- Unit tests.
