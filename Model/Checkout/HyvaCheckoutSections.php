<?php
/**
 * Copyright (c) Yuriy Boyko <info@yuriy-boyko.com>
 * Licensed under the Open Software License version 3.0
 */
declare(strict_types=1);

namespace MageOS\CustomerCustomAttributesHyvaCheckout\Model\Checkout;

use MageOS\CustomerCustomAttributes\Model\Checkout\CheckoutSectionsSourceInterface;
use Magento\Framework\ObjectManager\ResetAfterRequestInterface;
use Magento\Quote\Model\Quote;

/**
 * Tells the main module that an order is being placed by Hyvä Checkout, whose page shows the customer attribute sections. Set only
 * while the checkout's Place Order runs (Plugin\MarkHyvaCheckoutOrder): an order placed elsewhere in the storefront, for example by
 * PayPal Express or on a website with the Luma checkout, does not count.
 */
class HyvaCheckoutSections implements CheckoutSectionsSourceInterface, ResetAfterRequestInterface
{
    /** @var bool */
    private bool $placingOrder = false;

    /**
     * Run a callback that places an order from Hyvä Checkout.
     *
     * @param callable $placeOrder returns the order id
     * @return int
     */
    public function whilePlacingOrder(callable $placeOrder): int
    {
        $this->placingOrder = true;
        try {
            return $placeOrder();
        } finally {
            $this->placingOrder = false;
        }
    }

    /**
     * Whether Hyvä Checkout is placing the order.
     *
     * @param Quote $quote
     * @return bool
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function hasSections(Quote $quote): bool
    {
        return $this->placingOrder;
    }

    /**
     * @inheritDoc
     */
    public function _resetState(): void
    {
        $this->placingOrder = false;
    }
}
