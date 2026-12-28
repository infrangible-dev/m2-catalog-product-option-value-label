<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Plugin\Catalog\Block\Product\View;

use FeWeDev\Base\Json;
use Infrangible\CatalogProductOptionValueLabel\Helper\Data;
use Magento\Catalog\Block\Product\View\Options as Subject;

/**
 * Adds the texts to the configuration of the options on the product page.
 */
class Options
{
    /**
     * @param Json $json
     * @param Data $helper
     */
    public function __construct(protected Json $json, protected Data $helper)
    {
    }

    /**
     * Adds the prefix and the suffix to the values.
     *
     * @param Subject $subject
     * @param string $result
     *
     * @return string
     */
    public function afterGetJsonConfig(Subject $subject, string $result): string
    {
        $config = $this->json->decode($result);

        if (! is_array($config)) {
            return $result;
        }

        return $this->json->encode(
            $this->helper->addValueLabelsToConfig($config, $subject->getOptions() ?: [])
        ) ?? $result;
    }
}
