<?php
/**
 * Copyright (c) Yuriy Boyko <info@yuriy-boyko.com>
 * Licensed under the Open Software License version 3.0
 */
declare(strict_types=1);

namespace MageOS\CustomerCustomAttributesHyvaCheckout\Test\Magento\Plugin;

use Hyva\Checkout\Model\Magewire\Payment\PlaceOrderServiceInterface;
use MageOS\CustomerCustomAttributesHyvaCheckout\Model\Checkout\HyvaCheckoutSections;
use MageOS\CustomerCustomAttributesHyvaCheckout\Plugin\MarkHyvaCheckoutOrder;
use Magento\Quote\Model\Quote;
use PHPUnit\Framework\TestCase;

/**
 * Only an order that Hyvä Checkout's Place Order places counts as an order of the customer attribute sections.
 */
class MarkHyvaCheckoutOrderTest extends TestCase
{
    public function testTheOrderIsMarkedOnlyWhileItIsPlaced(): void
    {
        $sections = new HyvaCheckoutSections();
        $quote = $this->createStub(Quote::class);
        self::assertFalse($sections->hasSections($quote), 'an order placed elsewhere');

        $during = null;
        $id = (new MarkHyvaCheckoutOrder($sections))->aroundPlaceOrder(
            $this->createStub(PlaceOrderServiceInterface::class),
            function (Quote $passed) use ($sections, $quote, &$during): int {
                self::assertSame($quote, $passed);
                $during = $sections->hasSections($passed);
                return 42;
            },
            $quote
        );

        self::assertSame(42, $id);
        self::assertTrue($during);
        self::assertFalse($sections->hasSections($quote), 'the mark is gone afterwards');
    }

    public function testTheMarkIsRemovedWhenTheOrderIsRefused(): void
    {
        $sections = new HyvaCheckoutSections();
        $quote = $this->createStub(Quote::class);
        $declined = static fn (): int => throw new \RuntimeException('declined');
        $message = '';
        try {
            (new MarkHyvaCheckoutOrder($sections))->aroundPlaceOrder(
                $this->createStub(PlaceOrderServiceInterface::class),
                $declined,
                $quote
            );
        } catch (\RuntimeException $e) {
            $message = $e->getMessage();
        }
        self::assertSame('declined', $message, 'the exception reaches the checkout');
        self::assertFalse($sections->hasSections($quote));
    }
}
