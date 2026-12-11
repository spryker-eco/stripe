<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerEco\Zed\Stripe\Communication\Plugin\Router;

use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\RouterExtension\Dependency\Plugin\RouterPluginInterface;
use Symfony\Component\Routing\RouterInterface;

/**
 * @method \SprykerEco\Zed\Stripe\Communication\StripeCommunicationFactory getFactory()
 * @method \SprykerEco\Zed\Stripe\StripeConfig getConfig()
 * @method \SprykerEco\Zed\Stripe\Business\StripeFacadeInterface getFacade()
 */
class StripeMerchantPortalRouterPlugin extends AbstractPlugin implements RouterPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns a router that matches only the Stripe Merchant Portal routes `/stripe/onboarding/initialize` and `/stripe/dashboard`.
     * - The Merchant Portal router does not load the controllers of this module, so the Merchant Portal router plugins must include this plugin.
     *
     * @api
     */
    public function getRouter(): RouterInterface
    {
        return $this->getFactory()->createStripeMerchantPortalRouter();
    }
}
