<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Plugin\Catalog\Model\ResourceModel\Product\Option\Value;

use Infrangible\CatalogProductOptionValueLabel\Helper\Data;
use Infrangible\Core\Helper\Stores;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value\Collection as Subject;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Loads option values with the texts of the store view.
 */
class Collection
{
    /**
     * @param Data $helper
     * @param Stores $storeHelper
     */
    public function __construct(protected Data $helper, protected Stores $storeHelper)
    {
    }

    /**
     * Adds the prefix and the suffix together with the titles.
     *
     * @param Subject $subject
     * @param int|string|null $storeId
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function beforeAddTitleToResult(Subject $subject, $storeId): void
    {
        $this->helper->addValueLabelToResult($subject, $storeId ?? $this->storeHelper->getStore()->getId());
    }
}
