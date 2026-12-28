<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Plugin\CatalogProductOption\Helper;

use Infrangible\CatalogProductOption\Helper\Data as Subject;
use Infrangible\CatalogProductOptionValueLabel\Helper\Data as Helper;
use Magento\Catalog\Model\Product\Option;

/**
 * Adds the texts to the configuration of the options that other modules use.
 */
class Data
{
    /**
     * @param Helper $helper
     */
    public function __construct(protected Helper $helper)
    {
    }

    /**
     * Adds the prefix and the suffix to the values.
     *
     * @param Subject $subject
     * @param array $config
     * @param Option[] $options
     *
     * @phpstan-param array<int|string, mixed> $config
     * @phpstan-param array<int|string, Option> $options
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetOptionsJsonConfigData(Subject $subject, array $config, array $options): array
    {
        return $this->helper->addValueLabelsToConfig($config, $options);
    }
}
