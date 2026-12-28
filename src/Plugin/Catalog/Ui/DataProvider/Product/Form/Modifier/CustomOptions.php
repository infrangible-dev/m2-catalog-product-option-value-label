<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Framework\Phrase;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Input;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the fields for the texts to the option values in the product form.
 */
class CustomOptions
{
    public const FIELD_PREFIX_NAME = 'prefix';
    public const FIELD_SUFFIX_NAME = 'suffix';

    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds both fields to the columns of the values.
     *
     * @param CustomOptionsModifier $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $meta): array
    {
        return $this->arrays->addDeepValue(
            $this->arrays->addDeepValue(
                $meta,
                $this->getFieldPath(static::FIELD_PREFIX_NAME),
                $this->getFieldConfig(static::FIELD_PREFIX_NAME, __('Value Prefix'), 150)
            ),
            $this->getFieldPath(static::FIELD_SUFFIX_NAME),
            $this->getFieldConfig(static::FIELD_SUFFIX_NAME, __('Value Suffix'), 151)
        );
    }

    /**
     * Returns the path of a field in the form.
     *
     * @param string $name
     *
     * @return string[]
     */
    private function getFieldPath(string $name): array
    {
        return [
            CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
            'children',
            CustomOptionsModifier::GRID_OPTIONS_NAME,
            'children',
            'record',
            'children',
            CustomOptionsModifier::CONTAINER_OPTION,
            'children',
            CustomOptionsModifier::GRID_TYPE_SELECT_NAME,
            'children',
            'record',
            'children',
            $name
        ];
    }

    /**
     * Returns the configuration of a text field.
     *
     * @param string $name
     * @param Phrase $label
     * @param int $sortOrder
     *
     * @return array<string, mixed>
     */
    protected function getFieldConfig(string $name, Phrase $label, int $sortOrder): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'         => $label,
                        'componentType' => Field::NAME,
                        'formElement'   => Input::NAME,
                        'dataScope'     => $name,
                        'dataType'      => Text::NAME,
                        'sortOrder'     => $sortOrder
                    ]
                ]
            ]
        ];
    }
}
