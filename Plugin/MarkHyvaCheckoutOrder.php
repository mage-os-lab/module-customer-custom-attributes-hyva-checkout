<?php
/**
 * Copyright (c) Yuriy Boyko <info@yuriy-boyko.com>
 * Licensed under the Open Software License version 3.0
 */
declare(strict_types=1);

namespace MageOS\CustomerCustomAttributesHyvaCheckout\Plugin;

use Hyva\Checkout\Model\Magewire\Payment\PlaceOrderServiceInterface;
use MageOS\CustomerCustomAttributesHyvaCheckout\Model\Checkout\HyvaCheckoutSections;
use Magento\Quote\Model\Quote;

/**
 * Marks the orders that Hyvä Checkout places. The plugin is on the interface, so it covers the place order service of every payment
 * method.
 */
class MarkHyvaCheckoutOrder
{
    /**
     * MarkHyvaCheckoutOrder constructor.
     *
     * @param HyvaCheckoutSections $sections
     */
    public function __construct(
        private readonly HyvaCheckoutSections $sections
    ) {
    }

    /**
     * Mark the order while it is placed, also when placing it fails.
     *
     * @param PlaceOrderServiceInterface $subject
     * @param callable $proceed
     * @param Quote $quote
     * @return int
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function aroundPlaceOrder(PlaceOrderServiceInterface $subject, callable $proceed, Quote $quote): int
    {
        return $this->sections->whilePlacingOrder(static fn (): int => (int) $proceed($quote));
    }
}
