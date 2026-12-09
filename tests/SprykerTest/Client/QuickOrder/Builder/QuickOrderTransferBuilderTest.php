<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Client\QuickOrder\Builder;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Generated\Shared\Transfer\QuickOrderItemTransfer;
use Generated\Shared\Transfer\QuickOrderTransfer;
use Spryker\Client\QuickOrder\Builder\QuickOrderTransferBuilder;
use Spryker\Client\QuickOrder\Expander\ProductConcreteExpander;
use Spryker\Client\QuickOrder\Product\ProductConcreteResolverInterface;
use Spryker\Client\QuickOrder\Validator\QuickOrderItemValidatorInterface;
use Spryker\Client\QuickOrderExtension\Dependency\Plugin\ProductConcreteExpanderPluginInterface;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group QuickOrder
 * @group Builder
 * @group QuickOrderTransferBuilderTest
 * Add your own group annotations below this line
 */
class QuickOrderTransferBuilderTest extends Unit
{
    protected const string SKU_FIRST = 'sku-1';

    protected const string SKU_SECOND = 'sku-2';

    protected const string SKU_UNKNOWN = 'unknown';

    protected const string EXPANDED_NAME_PREFIX = 'expanded-';

    public function testBuildExpandsTheProductsOfAllItemsWithOneExpanderCallInTheOrderOfTheItems(): void
    {
        // Arrange
        $productConcreteExpanderPluginMock = $this->createMock(ProductConcreteExpanderPluginInterface::class);
        $productConcreteExpanderPluginMock->expects($this->once())
            ->method('expand')
            ->willReturnCallback(static function (array $productConcreteTransfers): array {
                foreach ($productConcreteTransfers as $productConcreteTransfer) {
                    $productConcreteTransfer->setName(static::EXPANDED_NAME_PREFIX . $productConcreteTransfer->getSku());
                }

                return $productConcreteTransfers;
            });
        $quickOrderTransfer = (new QuickOrderTransfer())->setItems(new ArrayObject([
            (new QuickOrderItemTransfer())->setSku(static::SKU_FIRST),
            new QuickOrderItemTransfer(),
            (new QuickOrderItemTransfer())->setSku(static::SKU_UNKNOWN),
            (new QuickOrderItemTransfer())->setSku(static::SKU_SECOND),
        ]));

        // Act
        $quickOrderTransfer = $this->createQuickOrderTransferBuilder([$productConcreteExpanderPluginMock])->build($quickOrderTransfer);

        // Assert
        $quickOrderItemTransfers = $quickOrderTransfer->getItems();
        $this->assertCount(4, $quickOrderItemTransfers);
        $this->assertSame(static::EXPANDED_NAME_PREFIX . static::SKU_FIRST, $quickOrderItemTransfers->offsetGet(0)->getProductConcrete()->getName());
        $this->assertNull($quickOrderItemTransfers->offsetGet(1)->getProductConcrete());
        $this->assertNull($quickOrderItemTransfers->offsetGet(2)->getProductConcrete()->getName());
        $this->assertSame(static::EXPANDED_NAME_PREFIX . static::SKU_SECOND, $quickOrderItemTransfers->offsetGet(3)->getProductConcrete()->getName());
    }

    public function testBuildDoesNotCallTheExpandersWithoutAResolvedProduct(): void
    {
        // Arrange
        $productConcreteExpanderPluginMock = $this->createMock(ProductConcreteExpanderPluginInterface::class);
        $productConcreteExpanderPluginMock->expects($this->never())->method('expand');
        $quickOrderTransfer = (new QuickOrderTransfer())->setItems(new ArrayObject([(new QuickOrderItemTransfer())->setSku(static::SKU_UNKNOWN)]));

        // Act
        $quickOrderTransfer = $this->createQuickOrderTransferBuilder([$productConcreteExpanderPluginMock])->build($quickOrderTransfer);

        // Assert
        $this->assertCount(1, $quickOrderTransfer->getItems()->offsetGet(0)->getMessages());
    }

    /**
     * @param array<\Spryker\Client\QuickOrderExtension\Dependency\Plugin\ProductConcreteExpanderPluginInterface> $productConcreteExpanderPlugins
     */
    protected function createQuickOrderTransferBuilder(array $productConcreteExpanderPlugins): QuickOrderTransferBuilder
    {
        $productConcreteResolverMock = $this->createMock(ProductConcreteResolverInterface::class);
        $productConcreteResolverMock->method('findProductConcreteWithProductAbstractBySku')
            ->willReturnCallback(static function (string $sku): ?ProductConcreteTransfer {
                $productConcreteIds = [static::SKU_FIRST => 1, static::SKU_SECOND => 2];

                if (!isset($productConcreteIds[$sku])) {
                    return null;
                }

                return (new ProductConcreteTransfer())->setSku($sku)->setIdProductConcrete($productConcreteIds[$sku]);
            });
        $quickOrderItemValidatorMock = $this->createMock(QuickOrderItemValidatorInterface::class);
        $quickOrderItemValidatorMock->method('validate')->willReturnArgument(0);

        return new QuickOrderTransferBuilder(
            $productConcreteResolverMock,
            $quickOrderItemValidatorMock,
            new ProductConcreteExpander($productConcreteExpanderPlugins),
        );
    }
}
