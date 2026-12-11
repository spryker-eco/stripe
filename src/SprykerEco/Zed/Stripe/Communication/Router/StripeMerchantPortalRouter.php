<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerEco\Zed\Stripe\Communication\Router;

use SprykerEco\Zed\Stripe\Communication\Controller\DashboardController;
use SprykerEco\Zed\Stripe\Communication\Controller\OnboardingController;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\RouterInterface;

class StripeMerchantPortalRouter implements RouterInterface
{
    public const string ROUTE_PATH_ONBOARDING_INITIALIZE = '/stripe/onboarding/initialize';

    public const string ROUTE_PATH_DASHBOARD = '/stripe/dashboard';

    protected const string ROUTE_NAME_ONBOARDING_INITIALIZE = 'stripe:onboarding:initialize';

    protected const string ROUTE_NAME_DASHBOARD = 'stripe:dashboard';

    protected const string TEMPLATE_ONBOARDING_INITIALIZE = 'Stripe/Onboarding/initialize';

    protected const string TEMPLATE_DASHBOARD = 'Stripe/Dashboard/index';

    protected const string ROUTE_DEFAULT_CONTROLLER = '_controller';

    protected const string ROUTE_DEFAULT_TEMPLATE = '_template';

    protected RequestContext $context;

    public function __construct()
    {
        $this->context = new RequestContext();
    }

    public function setContext(RequestContext $context): void
    {
        $this->context = $context;
    }

    public function getContext(): RequestContext
    {
        return $this->context;
    }

    public function getRouteCollection(): RouteCollection
    {
        $routeCollection = new RouteCollection();
        $routeCollection->add(
            static::ROUTE_NAME_ONBOARDING_INITIALIZE,
            new Route(static::ROUTE_PATH_ONBOARDING_INITIALIZE, [
                static::ROUTE_DEFAULT_CONTROLLER => [OnboardingController::class, 'initializeAction'],
                static::ROUTE_DEFAULT_TEMPLATE => static::TEMPLATE_ONBOARDING_INITIALIZE,
            ]),
        );
        $routeCollection->add(
            static::ROUTE_NAME_DASHBOARD,
            new Route(static::ROUTE_PATH_DASHBOARD, [
                static::ROUTE_DEFAULT_CONTROLLER => [DashboardController::class, 'indexAction'],
                static::ROUTE_DEFAULT_TEMPLATE => static::TEMPLATE_DASHBOARD,
            ]),
        );

        return $routeCollection;
    }

    /**
     * @param array<string, mixed> $parameters
     */
    public function generate(string $name, array $parameters = [], int $referenceType = self::ABSOLUTE_PATH): string
    {
        return (new UrlGenerator($this->getRouteCollection(), $this->context))->generate($name, $parameters, $referenceType);
    }

    /**
     * @return array<string, mixed>
     */
    public function match(string $pathinfo): array
    {
        return (new UrlMatcher($this->getRouteCollection(), $this->context))->match($pathinfo);
    }
}
