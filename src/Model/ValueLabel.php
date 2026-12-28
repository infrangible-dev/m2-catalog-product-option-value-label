<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Database;
use Magento\Store\Model\Store;

/**
 * Stores the texts before and after the titles of option values.
 */
class ValueLabel
{
    /** @var string */
    public const TABLE_NAME = 'catalog_product_option_type_label';

    /** @var string[] */
    public const FIELDS = ['prefix', 'suffix'];

    /**
     * @param Database $databaseHelper
     * @param Variables $variables
     */
    public function __construct(protected Database $databaseHelper, protected Variables $variables)
    {
    }

    /**
     * Saves the texts of a value.
     *
     * Store views only keep texts that differ from the default ones, so that they follow their later changes. An empty
     * text of a store view hides the default one.
     *
     * @param int $valueId
     * @param int $storeId
     * @param string[] $texts the changed texts by field name
     * @phpstan-param array<string, string> $texts
     *
     * @return void
     */
    public function save(int $valueId, int $storeId, array $texts): void
    {
        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName(self::TABLE_NAME);

        $isDefault = $storeId === Store::DEFAULT_STORE_ID;
        $defaultTexts = $isDefault ? [] : $this->getTexts($valueId, Store::DEFAULT_STORE_ID);
        $row = $this->getTexts($valueId, $storeId);

        foreach ($texts as $field => $text) {
            $defaultText = $this->variables->stringValueOrDefault($defaultTexts[$field] ?? null);

            $row[$field] = $text === $defaultText ? null : $text;
        }

        if (array_filter($row, static fn(?string $text): bool => $text !== null) === []) {
            $connection->delete($tableName, ['option_type_id = ?' => $valueId, 'store_id = ?' => $storeId]);

            return;
        }

        $connection->insertOnDuplicate(
            $tableName,
            ['option_type_id' => $valueId, 'store_id' => $storeId] + $row,
            self::FIELDS
        );
    }

    /**
     * Copies the texts of the values of an option to the values of its copy in a duplicated product.
     *
     * @param int $optionId
     * @param int $newOptionId
     *
     * @return void
     */
    public function duplicate(int $optionId, int $newOptionId): void
    {
        $valueIds = $this->getValueIds($optionId);
        $newValueIds = $this->getValueIds($newOptionId);

        // Magento copies the values one after another
        if (count($valueIds) !== count($newValueIds)) {
            return;
        }

        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName(self::TABLE_NAME);

        foreach ($valueIds as $key => $valueId) {
            $select = $this->databaseHelper->select($tableName, ['store_id', 'prefix', 'suffix']);
            $select->where('option_type_id = ?', $valueId);

            foreach ($this->databaseHelper->fetchAll($select) as $row) {
                $connection->insertOnDuplicate(
                    $tableName,
                    ['option_type_id' => $newValueIds[$key]] + $row,
                    self::FIELDS
                );
            }
        }
    }

    /**
     * Returns the IDs of the values of an option in the order in which they were created.
     *
     * @param int $optionId
     *
     * @return int[]
     */
    private function getValueIds(int $optionId): array
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName('catalog_product_option_type_value'),
            ['option_type_id']
        );
        $select->where('option_id = ?', $optionId);
        $select->order('option_type_id');

        return array_map(
            fn(array $row): int => $this->variables->intValue($row['option_type_id']),
            array_values($this->databaseHelper->fetchAll($select))
        );
    }

    /**
     * Returns the texts that are stored for the store view, null if there is none.
     *
     * @param int $valueId
     * @param int $storeId
     *
     * @return array<string, string|null>
     */
    private function getTexts(int $valueId, int $storeId): array
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName(self::TABLE_NAME),
            self::FIELDS
        );
        $select->where('option_type_id = ?', $valueId);
        $select->where('store_id = ?', $storeId);

        $row = $this->databaseHelper->fetchRow($select) ?? [];
        $texts = [];

        foreach (self::FIELDS as $field) {
            $texts[$field] = isset($row[$field]) ? $this->variables->stringValue($row[$field]) : null;
        }

        return $texts;
    }
}
