<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Plugin\Catalog\Block\Product\View\Options\Type;

use Infrangible\CatalogProductOptionValueLabel\Helper\Data;
use Magento\Catalog\Block\Product\View\Options\Type\Select as Subject;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Escaper;

/**
 * Adds the texts to the entries of drop-downs, so that they are already in the HTML of the page.
 */
class Select
{
    /**
     * @param Data $helper
     * @param Escaper $escaper
     */
    public function __construct(protected Data $helper, protected Escaper $escaper)
    {
    }

    /**
     * Adds the prefix and the suffix around the title and the price.
     *
     * Radio buttons and checkboxes have no entries, they get the texts in the browser.
     *
     * @param Subject $subject
     * @param string $result
     *
     * @return string
     */
    public function afterGetValuesHtml(Subject $subject, string $result): string
    {
        foreach ($subject->getOption()->getValues() ?? [] as $valueId => $value) {
            $texts = $value instanceof Value ? $this->helper->getValueLabels($value) : [];

            if ($texts === []) {
                continue;
            }

            $result = preg_replace_callback(
                sprintf('/(<option value="%d"[^>]*>)([^<]*)(?=<\/option>)/', $valueId),
                fn(array $match): string => $match[1] . implode(
                    ' ',
                    array_filter(
                        [$this->escape($texts['prefix'] ?? ''), trim($match[2]), $this->escape($texts['suffix'] ?? '')],
                        static fn(string $text): bool => $text !== ''
                    )
                ),
                $result
            ) ?? $result;
        }

        return $result;
    }

    /**
     * Escapes a text for HTML.
     *
     * @param string $text
     *
     * @return string
     */
    private function escape(string $text): string
    {
        return $this->escaper->escapeHtml($text);
    }
}
