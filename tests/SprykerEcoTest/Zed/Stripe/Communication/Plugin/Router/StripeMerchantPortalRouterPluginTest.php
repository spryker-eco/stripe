<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerEcoTest\Zed\Stripe\Communication\Plugin\Router;

use Codeception\Test\Unit;
use SprykerEco\Zed\Stripe\Communication\Controller\DashboardController;
use SprykerEco\Zed\Stripe\Communication\Controller\OnboardingController;
use SprykerEco\Zed\Stripe\Communication\Plugin\Router\StripeMerchantPortalRouterPlugin;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;

/**
 * @group SprykerEcoTest
 * @group Zed
 * @group Stripe
 * @group Communication
 * @group Plugin
 * @group Router
 * @group StripeMerchantPortalRouterPluginTest
 */
class StripeMerchantPortalRouterPluginTest extends Unit
{
    protected const string PATH_ONBOARDING_INITIALIZE = '/stripe/onboarding/initialize';

    protected const string PATH_DASHBOARD = '/stripe/dashboard';

    protected const string PATH_BACK_OFFICE_ONLY = '/stripe/gateway/process-webhook';

    public function testGetRouterMatchesOnboardingInitializePathToItsController(): void
    {
        // Arrange
        $router = (new StripeMerchantPortalRouterPlugin())->getRouter();

        // Act
        $parameters = $router->match(static::PATH_ONBOARDING_INITIALIZE);

        // Assert
        $this->assertSame([OnboardingController::class, 'initializeAction'], $parameters['_controller']);
    }

    public function testGetRouterMatchesDashboardPathToItsController(): void
    {
        // Arrange
        $router = (new StripeMerchantPortalRouterPlugin())->getRouter();

        // Act
        $parameters = $router->match(static::PATH_DASHBOARD);

        // Assert
        $this->assertSame([DashboardController::class, 'indexAction'], $parameters['_controller']);
    }

    public function testGetRouterDoesNotMatchOtherStripePaths(): void
    {
        // Arrange
        $router = (new StripeMerchantPortalRouterPlugin())->getRouter();

        // Assert
        $this->expectException(ResourceNotFoundException::class);

        // Act
        $router->match(static::PATH_BACK_OFFICE_ONLY);
    }
}
