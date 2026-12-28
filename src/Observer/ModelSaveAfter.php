<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionValueLabel\Model\ValueLabel;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\Store;

/**
 * Saves the prefix and the suffix with the option value of a product.
 */
class ModelSaveAfter implements ObserverInterface
{
    /**
     * @param ValueLabel $valueLabel
     * @param Variables $variables
     */
    public function __construct(protected ValueLabel $valueLabel, protected Variables $variables)
    {
    }

    /**
     * Saves the texts for the store view, if the value has them: other code can save values without them.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $value = $observer->getData('object');

        if (! $value instanceof Value) {
            return;
        }

        $texts = [];

        foreach (ValueLabel::FIELDS as $field) {
            if ($value->hasData($field)) {
                $texts[$field] = $this->variables->stringValueOrDefault($value->getData($field));
            }
        }

        if ($texts !== []) {
            $this->valueLabel->save(
                $this->variables->intValue($value->getId()),
                $this->variables->intValue($value->getData('store_id') ?? Store::DEFAULT_STORE_ID),
                $texts
            );
        }
    }
}
