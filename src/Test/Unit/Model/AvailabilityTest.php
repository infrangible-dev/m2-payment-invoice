<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\PaymentInvoice\Model\Availability;
use Infrangible\PaymentInvoice\Model\ResourceModel\PaidOrders;
use Infrangible\PaymentInvoice\Model\Settings;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use PHPUnit\Framework\TestCase;

/**
 * Tests who can use the payment method.
 */
class AvailabilityTest extends TestCase
{
    private const ADDRESS = ['lastname' => 'Test', 'street' => "Street 1\nFloor 2", 'city' => 'Berlin'];

    /**
     * Checks that everyone can use it without conditions.
     *
     * @return void
     */
    public function testNoConditions(): void
    {
        $this->assertTrue($this->isAvailable([], 0, false, null, 0, ['city' => 'Hamburg'] + self::ADDRESS));
    }

    /**
     * Checks the customer groups.
     *
     * @return void
     */
    public function testCustomerGroups(): void
    {
        $this->assertTrue($this->isAvailable([2, 3], 0, false, 5, 0, self::ADDRESS));
        $this->assertFalse($this->isAvailable([3], 0, false, 5, 0, self::ADDRESS));
    }

    /**
     * Checks the number of paid orders, which guests never have.
     *
     * @return void
     */
    public function testPaidOrders(): void
    {
        $this->assertTrue($this->isAvailable([], 2, false, 5, 2, self::ADDRESS));
        $this->assertFalse($this->isAvailable([], 2, false, 5, 1, self::ADDRESS));
        $this->assertFalse($this->isAvailable([], 1, false, null, 9, self::ADDRESS));
    }

    /**
     * Checks the addresses, without differences in case and spaces and without a billing address.
     *
     * @return void
     */
    public function testAddresses(): void
    {
        $same = ['lastname' => 'test ', 'street' => 'street 1  floor 2', 'city' => 'BERLIN'];

        $this->assertTrue($this->isAvailable([], 0, true, null, 0, $same));
        $this->assertTrue($this->isAvailable([], 0, true, null, 0, []));
        $this->assertFalse($this->isAvailable([], 0, true, null, 0, ['city' => 'Hamburg'] + self::ADDRESS));
    }

    /**
     * Checks a cart of a customer of the group 2.
     *
     * @param int[] $groupIds
     * @param int $minimum
     * @param bool $isSameAddress
     * @param int|null $customerId
     * @param int $paidOrders
     * @param array<string, string> $billingAddress
     *
     * @return bool
     */
    private function isAvailable(
        array $groupIds,
        int $minimum,
        bool $isSameAddress,
        ?int $customerId,
        int $paidOrders,
        array $billingAddress
    ): bool {
        $settings = $this->createStub(Settings::class);
        $settings->method('getCustomerGroupIds')->willReturn($groupIds);
        $settings->method('getMinimumPaidOrders')->willReturn($minimum);
        $settings->method('isSameAddressRequired')->willReturn($isSameAddress);

        $orders = $this->createStub(PaidOrders::class);
        $orders->method('getCount')->willReturn($paidOrders);

        $customer = $this->createStub(CustomerInterface::class);
        $customer->method('getId')->willReturn($customerId);

        $quote = $this->createStub(Quote::class);
        $quote->method('getStoreId')->willReturn(1);
        $quote->method('getCustomerGroupId')->willReturn(2);
        $quote->method('getCustomer')->willReturn($customer);
        $quote->method('getBillingAddress')->willReturn($this->getAddress($billingAddress));
        $quote->method('getShippingAddress')->willReturn($this->getAddress(self::ADDRESS));

        return (new Availability($settings, $orders, new Variables()))->isAvailable($quote);
    }

    /**
     * Returns an address with the given fields.
     *
     * @param array<string, string> $fields
     *
     * @return Address
     */
    private function getAddress(array $fields): Address
    {
        $address = $this->createStub(Address::class);
        $address->method('getData')->willReturnCallback(static fn (string $field) => $fields[ $field ] ?? null);

        return $address;
    }
}
