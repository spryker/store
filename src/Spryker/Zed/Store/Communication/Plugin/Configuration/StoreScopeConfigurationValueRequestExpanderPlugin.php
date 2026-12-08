<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\Store\Communication\Plugin\Configuration;

use Generated\Shared\Transfer\ConfigurationValueRequestTransfer;
use Spryker\Zed\ConfigurationExtension\Dependency\Plugin\ConfigurationValueRequestExpanderPluginInterface;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;

/**
 * @method \Spryker\Zed\Store\Business\StoreBusinessFactory getBusinessFactory()
 * @method \Spryker\Zed\Store\Business\StoreFacadeInterface getFacade()
 * @method \Spryker\Zed\Store\StoreConfig getConfig()
 */
class StoreScopeConfigurationValueRequestExpanderPlugin extends AbstractPlugin implements ConfigurationValueRequestExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     * - Adds the current store as the `store` scope when the request has no scope and a current store is defined.
     * - With dynamic store mode, a current store is defined only for Backend Gateway calls and for Back Office requests with `_store`.
     * - Leaves a request with any scope unchanged, so a caller can ask for the global value with an explicit `global` scope.
     *
     * @api
     */
    public function expand(ConfigurationValueRequestTransfer $configurationValueRequestTransfer): ConfigurationValueRequestTransfer
    {
        return $this->getBusinessFactory()
            ->createCurrentStoreConfigurationValueRequestExpander()
            ->expand($configurationValueRequestTransfer);
    }
}
