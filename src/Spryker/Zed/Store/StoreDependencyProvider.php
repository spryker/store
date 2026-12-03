<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Store;

use Spryker\Shared\Kernel\Store;
use Spryker\Shared\Store\Dependency\Adapter\StoreToKernelStoreAdapter;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use Spryker\Zed\Store\Business\Model\Exception\CurrentStoreNotAvailableException;

/**
 * @method \Spryker\Zed\Store\StoreConfig getConfig()
 */
class StoreDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @deprecated Will be removed after dynamic multi-store is always enabled.
     *
     * @var string
     */
    public const STORE = 'STORE';

    /**
     * @var string
     */
    public const DYNAMIC_STORE_MODE = 'DYNAMIC_STORE_MODE';

    /**
     * @var string
     */
    public const STORE_CURRENT = 'STORE_CURRENT';

    /**
     * @var string
     */
    public const PLUGINS_STORE_PRE_CREATE_VALIDATION = 'PLUGINS_STORE_PRE_CREATE_VALIDATION';

    /**
     * @var string
     */
    public const PLUGINS_STORE_PRE_UPDATE_VALIDATION = 'PLUGINS_STORE_PRE_UPDATE_VALIDATION';

    /**
     * @var string
     */
    public const PLUGINS_STORE_POST_CREATE = 'PLUGINS_STORE_POST_CREATE';

    /**
     * @var string
     */
    public const PLUGINS_STORE_POST_UPDATE = 'PLUGINS_STORE_POST_UPDATE';

    /**
     * @var string
     */
    public const PLUGINS_STORE_COLLECTION_EXPANDER = 'PLUGINS_STORE_COLLECTION_EXPANDER';

    /**
     * @var string
     */
    public const SERVICE_STORE = 'store';

    /**
     * @var string
     */
    public const CURRENT_STORE_PROVIDED_FLAG = 'CURRENT_STORE_PROVIDED_FLAG';

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    public function provideBusinessLayerDependencies(Container $container)
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addStore($container);
        $container = $this->addCurrentStore($container);
        $container = $this->addDynamicStoreMode($container);
        $container = $this->addStoreCollectionExpanderPlugins($container);
        $container = $this->addStorePreCreatePlugins($container);
        $container = $this->addStorePreUpdatePlugins($container);
        $container = $this->addStorePostCreatePlugins($container);
        $container = $this->addStorePostUpdatePlugins($container);
        $container = $this->addCurrentStoreProvidedFlag($container);

        return $container;
    }

    public function providePersistenceLayerDependencies(Container $container): Container
    {
        $container = $this->addStore($container);
        $container = $this->addCurrentStore($container);

        return $container;
    }

    /**
     * @deprecated Will be removed after dynamic multi-store is always enabled.
     *
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addStore(Container $container)
    {
        $container->set(static::STORE, function (Container $container) {
            return new StoreToKernelStoreAdapter(Store::getInstance());
        });

        return $container;
    }

    protected function addCurrentStore(Container $container): Container
    {
        $container->set(static::STORE_CURRENT, function (Container $container) {
            if (Store::isDynamicStoreMode()) {
                return $this->getCurrentStoreFromApplicationService($container);
            }

            return $this->getStoreName();
        });

        return $container;
    }

    protected function getCurrentStoreFromApplicationService(Container $container): string
    {
        if (!$container->hasApplicationService(static::SERVICE_STORE)) {
            throw new CurrentStoreNotAvailableException(
                'No store is available in the current request context. With dynamic multi-store mode enabled, ' .
                'the current store is not a global concept in the Back Office: it is only resolved for Backend ' .
                'Gateway calls, or for Back Office UI requests that carry an explicit "_store" query parameter ' .
                '(see BackofficeStoreApplicationPlugin / StoreBackendGatewayApplicationPlugin). This request has ' .
                'neither, so there genuinely is no current store to return here. If this call site does not require ' .
                'a specific store, use StoreFacade::getCurrentStore(true) to fall back to the first available store instead.',
            );
        }

        return $container->getApplicationService(static::SERVICE_STORE);
    }

    protected function addDynamicStoreMode(Container $container): Container
    {
        $container->set(static::DYNAMIC_STORE_MODE, function () {
            return $this->isDynamicStoreModeEnabled();
        });

        return $container;
    }

    protected function addCurrentStoreProvidedFlag(Container $container): Container
    {
        $container->set(static::CURRENT_STORE_PROVIDED_FLAG, function (Container $container) {
            return !$this->isDynamicStoreModeEnabled() || $container->hasApplicationService(static::SERVICE_STORE);
        });

        return $container;
    }

    protected function addStorePreCreatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_STORE_PRE_CREATE_VALIDATION, function () {
            return $this->getStorePreCreateValidationPlugins();
        });

        return $container;
    }

    protected function addStorePreUpdatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_STORE_PRE_UPDATE_VALIDATION, function () {
            return $this->getStorePreUpdateValidationPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\StoreExtension\Dependency\Plugin\StorePreCreateValidationPluginInterface>
     */
    protected function getStorePreCreateValidationPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\StoreExtension\Dependency\Plugin\StorePreUpdateValidationPluginInterface>
     */
    protected function getStorePreUpdateValidationPlugins(): array
    {
        return [];
    }

    protected function addStorePostCreatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_STORE_POST_CREATE, function () {
            return $this->getStorePostCreatePlugins();
        });

        return $container;
    }

    protected function addStorePostUpdatePlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_STORE_POST_UPDATE, function () {
            return $this->getStorePostUpdatePlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\StoreExtension\Dependency\Plugin\StorePostCreatePluginInterface>
     */
    protected function getStorePostCreatePlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\StoreExtension\Dependency\Plugin\StorePostUpdatePluginInterface>
     */
    protected function getStorePostUpdatePlugins(): array
    {
        return [];
    }

    /**
     * @deprecated Will be removed after dynamic multi-store is always enabled.
     *
     * @return string
     */
    protected function getStoreName(): string
    {
        return Store::getInstance()->getStoreName();
    }

    protected function addStoreCollectionExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_STORE_COLLECTION_EXPANDER, function () {
            return $this->getStoreCollectionExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\StoreExtension\Dependency\Plugin\StoreCollectionExpanderPluginInterface>
     */
    protected function getStoreCollectionExpanderPlugins(): array
    {
        return [];
    }

    /**
     * @deprecated Will be removed after dynamic multi-store is always enabled.
     *
     * @return bool
     */
    protected function isDynamicStoreModeEnabled(): bool
    {
        return Store::isDynamicStoreMode();
    }
}
