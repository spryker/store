<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Zed\Store\Communication\Plugin\Configuration;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ConfigurationScopeTransfer;
use Generated\Shared\Transfer\ConfigurationValueRequestTransfer;
use Spryker\Zed\Store\Communication\Plugin\Configuration\StoreScopeConfigurationValueRequestExpanderPlugin;
use SprykerTest\Zed\Store\StoreCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Store
 * @group Communication
 * @group Plugin
 * @group Configuration
 * @group StoreScopeConfigurationValueRequestExpanderPluginTest
 * Add your own group annotations below this line
 */
class StoreScopeConfigurationValueRequestExpanderPluginTest extends Unit
{
    protected const string STORE_NAME = 'DE';

    /**
     * @uses \Spryker\Shared\Store\StoreConstants::SCOPE_STORE
     */
    protected const string SCOPE_STORE = 'store';

    /**
     * @uses \Spryker\Shared\Configuration\ConfigurationConstants::SCOPE_GLOBAL
     */
    protected const string SCOPE_GLOBAL = 'global';

    protected StoreCommunicationTester $tester;

    public function testGivenACurrentStoreAndARequestWithoutScopesWhenExpandingThenTheStoreScopeIsAdded(): void
    {
        // Arrange
        $this->haveCurrentStore();

        // Act
        $configurationValueRequestTransfer = $this->createPlugin()->expand(new ConfigurationValueRequestTransfer());

        // Assert
        $this->assertCount(1, $configurationValueRequestTransfer->getScopes());
        $this->assertSame(static::SCOPE_STORE, $configurationValueRequestTransfer->getScopes()[0]->getKey());
        $this->assertSame(static::STORE_NAME, $configurationValueRequestTransfer->getScopes()[0]->getIdentifier());
    }

    public function testGivenACurrentStoreAndARequestWithAGlobalScopeWhenExpandingThenTheRequestIsUnchanged(): void
    {
        // Arrange
        $this->haveCurrentStore();
        $configurationValueRequestTransfer = (new ConfigurationValueRequestTransfer())
            ->addScope((new ConfigurationScopeTransfer())->setKey(static::SCOPE_GLOBAL));

        // Act
        $configurationValueRequestTransfer = $this->createPlugin()->expand($configurationValueRequestTransfer);

        // Assert
        $this->assertCount(1, $configurationValueRequestTransfer->getScopes());
        $this->assertSame(static::SCOPE_GLOBAL, $configurationValueRequestTransfer->getScopes()[0]->getKey());
    }

    /**
     * Without a current store, for example in `setup:init-db` with dynamic store mode and no store in the database,
     * reading the current store throws or finds no store at all.
     */
    public function testGivenNoCurrentStoreWhenExpandingThenNoScopeIsAddedAndTheCurrentStoreIsNotRead(): void
    {
        // Arrange
        $this->haveNoCurrentStore();

        // Act
        $configurationValueRequestTransfer = $this->createPlugin()->expand(new ConfigurationValueRequestTransfer());

        // Assert
        $this->assertCount(0, $configurationValueRequestTransfer->getScopes());
    }

    protected function haveCurrentStore(): void
    {
        $this->tester->mockFactoryMethod('getCurrentStoreDefinedFlag', true);
        $this->tester->mockFactoryMethod('getCurrentStore', static::STORE_NAME);
    }

    protected function haveNoCurrentStore(): void
    {
        $this->tester->mockFactoryMethod('getCurrentStoreDefinedFlag', false);
        $this->tester->mockFactoryMethod('getCurrentStore', function (): string {
            $this->fail('The current store must not be read when no current store is defined.');
        });
    }

    protected function createPlugin(): StoreScopeConfigurationValueRequestExpanderPlugin
    {
        $storeScopeConfigurationValueRequestExpanderPlugin = new StoreScopeConfigurationValueRequestExpanderPlugin();
        $storeScopeConfigurationValueRequestExpanderPlugin->setBusinessFactory($this->tester->getFactory());

        return $storeScopeConfigurationValueRequestExpanderPlugin;
    }
}
