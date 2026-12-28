<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionValueLabel\Model\ValueLabel;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value\Collection;
use Magento\Store\Model\Store;

/**
 * Adds the prefix and the suffix to option values and to their configuration.
 */
class Data
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Adds the texts for the store view as "prefix" and "suffix" to a collection of option values.
     *
     * @param Collection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addValueLabelToResult(Collection $collection, int|string $storeId): void
    {
        if ($collection->isLoaded() || $collection->hasFlag('label')) {
            return;
        }

        $select = $collection->getSelect();
        $tables = ['default' => Store::DEFAULT_STORE_ID, 'store' => $this->variables->intValue($storeId)];

        foreach ($tables as $prefix => $tableStoreId) {
            $alias = $prefix . '_option_value_label';

            $select->joinLeft(
                [$alias => $collection->getTable(ValueLabel::TABLE_NAME)],
                sprintf(
                    '%s.option_type_id = main_table.option_type_id AND %s.store_id = %d',
                    $alias,
                    $alias,
                    $tableStoreId
                ),
                [$prefix . '_prefix' => 'prefix', $prefix . '_suffix' => 'suffix']
            );
        }

        foreach (ValueLabel::FIELDS as $field) {
            $select->columns(
                [
                    $field => $collection->getConnection()->getIfNullSql(
                        'store_option_value_label.' . $field,
                        'default_option_value_label.' . $field
                    )
                ]
            );
        }

        $collection->setFlag('label', true);
    }

    /**
     * Adds the texts to the configuration of the options for the browser.
     *
     * @param array $config
     * @param Option[] $options
     *
     * @phpstan-param array<int|string, mixed> $config
     * @phpstan-param array<int|string, Option> $options
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     */
    public function addValueLabelsToConfig(array $config, array $options): array
    {
        foreach ($options as $option) {
            $optionConfig = $config[$option->getId()] ?? null;

            if (! is_array($optionConfig)) {
                continue;
            }

            foreach ($option->getValues() ?? [] as $valueId => $value) {
                $valueConfig = $optionConfig[$valueId] ?? null;

                if ($value instanceof Value && is_array($valueConfig)) {
                    $optionConfig[$valueId] = $valueConfig + $this->getValueLabels($value);
                }
            }

            $config[$option->getId()] = $optionConfig;
        }

        return $config;
    }

    /**
     * Returns the texts of a value that are not empty by field name.
     *
     * @param Value $value
     *
     * @return array<string, string>
     */
    public function getValueLabels(Value $value): array
    {
        $texts = [];

        foreach (ValueLabel::FIELDS as $field) {
            $text = trim($this->variables->stringValueOrDefault($value->getData($field)));

            if ($text !== '') {
                $texts[$field] = $text;
            }
        }

        return $texts;
    }
}
