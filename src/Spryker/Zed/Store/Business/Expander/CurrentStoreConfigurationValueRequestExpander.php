<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\Store\Business\Expander;

use Generated\Shared\Transfer\ConfigurationScopeTransfer;
use Generated\Shared\Transfer\ConfigurationValueRequestTransfer;
use Spryker\Shared\Store\StoreConstants;

class CurrentStoreConfigurationValueRequestExpander implements CurrentStoreConfigurationValueRequestExpanderInterface
{
    public function __construct(protected ?string $currentStoreName)
    {
    }

    public function expand(ConfigurationValueRequestTransfer $configurationValueRequestTransfer): ConfigurationValueRequestTransfer
    {
        if ($this->currentStoreName === null || $configurationValueRequestTransfer->getScopes()->count() > 0) {
            return $configurationValueRequestTransfer;
        }

        return $configurationValueRequestTransfer->addScope(
            (new ConfigurationScopeTransfer())
                ->setKey(StoreConstants::SCOPE_STORE)
                ->setIdentifier($this->currentStoreName),
        );
    }
}
