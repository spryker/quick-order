<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\QuickOrder;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\QuickOrder\Builder\QuickOrderTransferBuilder;
use Spryker\Client\QuickOrder\Builder\QuickOrderTransferBuilderInterface;
use Spryker\Client\QuickOrder\Dependency\Client\QuickOrderToLocaleClientInterface;
use Spryker\Client\QuickOrder\Dependency\Client\QuickOrderToProductStorageClientInterface;
use Spryker\Client\QuickOrder\Expander\ProductConcreteExpander;
use Spryker\Client\QuickOrder\Expander\ProductConcreteExpanderInterface;
use Spryker\Client\QuickOrder\Product\ProductConcreteResolver;
use Spryker\Client\QuickOrder\Product\ProductConcreteResolverInterface;
use Spryker\Client\QuickOrder\Validator\QuickOrderItemValidator;
use Spryker\Client\QuickOrder\Validator\QuickOrderItemValidatorInterface;

class QuickOrderFactory extends AbstractFactory
{
    public function createProductConcreteExpander(): ProductConcreteExpanderInterface
    {
        return new ProductConcreteExpander($this->getProductConcreteExpanderPlugins());
    }

    public function createProductConcreteResolver(): ProductConcreteResolverInterface
    {
        return new ProductConcreteResolver(
            $this->getProductStorageClient(),
            $this->getLocaleClient(),
        );
    }

    public function createQuickOrderItemValidator(): QuickOrderItemValidatorInterface
    {
        return new QuickOrderItemValidator(
            $this->getQuickOrderValidationPlugins(),
        );
    }

    public function createQuickOrderTransferBuilder(): QuickOrderTransferBuilderInterface
    {
        return new QuickOrderTransferBuilder(
            $this->createProductConcreteResolver(),
            $this->createQuickOrderItemValidator(),
            $this->createProductConcreteExpander(),
        );
    }

    /**
     * @return array<\Spryker\Client\QuickOrderExtension\Dependency\Plugin\ProductConcreteExpanderPluginInterface>
     */
    public function getProductConcreteExpanderPlugins(): array
    {
        return $this->getProvidedDependency(QuickOrderDependencyProvider::PLUGINS_PRODUCT_CONCRETE_EXPANDER);
    }

    /**
     * @return array<\Spryker\Client\QuickOrderExtension\Dependency\Plugin\ItemValidatorPluginInterface>
     */
    public function getQuickOrderValidationPlugins(): array
    {
        return $this->getProvidedDependency(QuickOrderDependencyProvider::PLUGINS_QUICK_ORDER_BUILD_ITEM_VALIDATOR);
    }

    public function getProductStorageClient(): QuickOrderToProductStorageClientInterface
    {
        return $this->getProvidedDependency(QuickOrderDependencyProvider::CLIENT_PRODUCT_STORAGE);
    }

    public function getLocaleClient(): QuickOrderToLocaleClientInterface
    {
        return $this->getProvidedDependency(QuickOrderDependencyProvider::CLIENT_LOCALE);
    }
}
