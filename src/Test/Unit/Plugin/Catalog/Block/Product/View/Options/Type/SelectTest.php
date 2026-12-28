<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Test\Unit\Plugin\Catalog\Block\Product\View\Options\Type;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionValueLabel\Helper\Data;
use Infrangible\CatalogProductOptionValueLabel\Plugin\Catalog\Block\Product\View\Options\Type\Select;
use Magento\Catalog\Block\Product\View\Options\Type\Select as Subject;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Escaper;
use PHPUnit\Framework\TestCase;

/**
 * Tests the texts in the entries of drop-downs.
 */
class SelectTest extends TestCase
{
    /**
     * The texts are added around the title and the price. They are escaped and can contain special characters.
     *
     * @return void
     */
    public function testTexts(): void
    {
        $value = $this->createStub(Value::class);
        $value->method('getId')->willReturn('5');
        $value->method('getData')->willReturnMap([['prefix', null, 'a & b'], ['suffix', null, '$1 off']]);

        $option = $this->createStub(Option::class);
        $option->method('getValues')->willReturn([5 => $value]);

        $subject = $this->createStub(Subject::class);
        $subject->method('getOption')->willReturn($option);

        $escaper = $this->createStub(Escaper::class);
        $escaper->method('escapeHtml')->willReturnCallback(
            static fn(string $text): string => htmlspecialchars($text)
        );

        $plugin = new Select(new Data(new Variables()), $escaper);

        $this->assertSame(
            '<option value="5" data-price="3" >a &amp; b Red + $3 $1 off</option><option value="55" >Blue </option>',
            $plugin->afterGetValuesHtml(
                $subject,
                '<option value="5" data-price="3" >Red + $3</option><option value="55" >Blue </option>'
            )
        );
    }
}
