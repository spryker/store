<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\Store\Business\Expander;

use Generated\Shared\Transfer\ConfigurationValueRequestTransfer;

interface CurrentStoreConfigurationValueRequestExpanderInterface
{
    public function expand(ConfigurationValueRequestTransfer $configurationValueRequestTransfer): ConfigurationValueRequestTransfer;
}
