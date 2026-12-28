<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionValueLabel\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionValueLabel\Model\ValueLabel;
use Infrangible\Core\Helper\Database;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

/**
 * Tests which texts are stored for the store views.
 */
class ValueLabelTest extends TestCase
{
    /** @var AdapterInterface&MockObject */
    private $connection;

    /** @var Database&Stub */
    private $databaseHelper;

    /** @var ValueLabel */
    private ValueLabel $valueLabel;

    /**
     * Creates the model with a database that does not contain anything.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $this->connection = $this->createMock(AdapterInterface::class);

        $this->databaseHelper = $this->createStub(Database::class);
        $this->databaseHelper->method('getDefaultConnection')->willReturn($this->connection);
        $this->databaseHelper->method('getTableName')->willReturnArgument(0);
        $this->databaseHelper->method('select')->willReturn($this->createStub(Select::class));

        $this->valueLabel = new ValueLabel($this->databaseHelper, new Variables());
    }

    /**
     * Empty default texts are stored as null.
     *
     * @return void
     */
    public function testDefaultTexts(): void
    {
        $this->databaseHelper->method('fetchRow')->willReturn(null);
        $this->expectRow(['option_type_id' => 5, 'store_id' => 0, 'prefix' => 'New', 'suffix' => null]);

        $this->valueLabel->save(5, 0, ['prefix' => 'New', 'suffix' => '']);
    }

    /**
     * A store view only stores the text that differs from the default one.
     *
     * @return void
     */
    public function testDifferentTextOfStoreView(): void
    {
        $this->databaseHelper->method('fetchRow')->willReturn(['prefix' => 'New', 'suffix' => '2 weeks'], null);
        $this->expectRow(['option_type_id' => 5, 'store_id' => 2, 'prefix' => 'Neu', 'suffix' => null]);

        $this->valueLabel->save(5, 2, ['prefix' => 'Neu', 'suffix' => '2 weeks']);
    }

    /**
     * An empty text of a store view is stored, because it hides the default one.
     *
     * @return void
     */
    public function testEmptyTextOfStoreView(): void
    {
        $this->databaseHelper->method('fetchRow')->willReturn(['prefix' => 'New', 'suffix' => null], null);
        $this->expectRow(['option_type_id' => 5, 'store_id' => 2, 'prefix' => '', 'suffix' => null]);

        $this->valueLabel->save(5, 2, ['prefix' => '', 'suffix' => '']);
    }

    /**
     * A store view with the default texts does not store anything.
     *
     * @return void
     */
    public function testSameTextsOfStoreView(): void
    {
        $this->databaseHelper->method('fetchRow')->willReturn(
            ['prefix' => 'New', 'suffix' => null],
            ['prefix' => 'Neu', 'suffix' => null]
        );
        $this->connection->expects($this->never())->method('insertOnDuplicate');
        $this->connection->expects($this->once())->method('delete')->with(
            ValueLabel::TABLE_NAME,
            ['option_type_id = ?' => 5, 'store_id = ?' => 2]
        );

        $this->valueLabel->save(5, 2, ['prefix' => 'New', 'suffix' => '']);
    }

    /**
     * A text that is not changed stays as it is.
     *
     * @return void
     */
    public function testUnchangedText(): void
    {
        $this->databaseHelper->method('fetchRow')->willReturn(['prefix' => 'New', 'suffix' => '2 weeks']);
        $this->expectRow(['option_type_id' => 5, 'store_id' => 0, 'prefix' => 'Newer', 'suffix' => '2 weeks']);

        $this->valueLabel->save(5, 0, ['prefix' => 'Newer']);
    }

    /**
     * The texts are copied to the value at the same position.
     *
     * @return void
     */
    public function testDuplicate(): void
    {
        $this->databaseHelper->method('fetchAll')->willReturn(
            [['option_type_id' => '5'], ['option_type_id' => '6']],
            [['option_type_id' => '15'], ['option_type_id' => '16']],
            [],
            [['store_id' => '2', 'prefix' => 'Neu', 'suffix' => null]]
        );
        $this->expectRow(['option_type_id' => 16, 'store_id' => '2', 'prefix' => 'Neu', 'suffix' => null]);

        $this->valueLabel->duplicate(3, 13);
    }

    /**
     * Nothing is copied if the options have different values.
     *
     * @return void
     */
    public function testDuplicateDifferentValues(): void
    {
        $this->databaseHelper->method('fetchAll')->willReturn([['option_type_id' => '5']], []);
        $this->connection->expects($this->never())->method('insertOnDuplicate');

        $this->valueLabel->duplicate(3, 13);
    }

    /**
     * Expects that one row is stored.
     *
     * @param array $row
     * @phpstan-param array<string, int|string|null> $row
     *
     * @return void
     */
    private function expectRow(array $row): void
    {
        $this->connection->expects($this->never())->method('delete');
        $this->connection->expects($this->once())->method('insertOnDuplicate')->with(
            ValueLabel::TABLE_NAME,
            $row,
            ['prefix', 'suffix']
        );
    }
}
