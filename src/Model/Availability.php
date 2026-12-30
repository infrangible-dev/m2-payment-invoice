<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Model;

use FeWeDev\Base\Variables;
use Infrangible\PaymentInvoice\Model\ResourceModel\PaidOrders;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;

/**
 * Decides whether the customer of a cart can use the payment method.
 */
class Availability
{
    /** The fields that have to be the same in both addresses. */
    private const ADDRESS_FIELDS = ['company', 'firstname', 'lastname', 'street', 'postcode', 'city', 'country_id'];

    /**
     * @param Settings $settings
     * @param PaidOrders $paidOrders
     * @param Variables $variables
     */
    public function __construct(
        protected Settings $settings,
        protected PaidOrders $paidOrders,
        protected Variables $variables
    ) {
    }

    /**
     * Checks the customer group, the addresses and the paid orders.
     *
     * @param Quote $quote
     *
     * @return bool
     */
    public function isAvailable(Quote $quote): bool
    {
        $storeId = $this->variables->intValue($quote->getStoreId());

        return $this->isGroupAllowed($quote, $storeId) && $this->isAddressAllowed($quote, $storeId) &&
            $this->hasPaidOrders($quote, $storeId);
    }

    /**
     * Checks the customer group. Guests are only allowed if no group is selected.
     *
     * @param Quote $quote
     * @param int $storeId
     *
     * @return bool
     */
    private function isGroupAllowed(Quote $quote, int $storeId): bool
    {
        $groupIds = $this->settings->getCustomerGroupIds($storeId);

        return $groupIds === [] || in_array((int)$quote->getCustomerGroupId(), $groupIds, true);
    }

    /**
     * Checks whether the addresses are the same. Carts without shipping only have a billing address.
     *
     * @param Quote $quote
     * @param int $storeId
     *
     * @return bool
     */
    private function isAddressAllowed(Quote $quote, int $storeId): bool
    {
        if ($quote->isVirtual() || ! $this->settings->isSameAddressRequired($storeId)) {
            return true;
        }

        $billingAddress = $quote->getBillingAddress();

        // the billing address is entered after the list of payment methods is loaded and checked again with the order
        if ($this->getText($billingAddress, 'lastname') === '') {
            return true;
        }

        $shippingAddress = $quote->getShippingAddress();

        foreach (self::ADDRESS_FIELDS as $field) {
            if ($this->getText($billingAddress, $field) !== $this->getText($shippingAddress, $field)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Checks whether the customer paid enough orders.
     *
     * @param Quote $quote
     * @param int $storeId
     *
     * @return bool
     */
    private function hasPaidOrders(Quote $quote, int $storeId): bool
    {
        $minimum = $this->settings->getMinimumPaidOrders($storeId);

        if ($minimum === 0) {
            return true;
        }

        $customer = $quote->getCustomer();

        if (! $customer instanceof CustomerInterface || $customer->getId() === null) {
            return false;
        }

        return $this->paidOrders->getCount($this->variables->intValue($customer->getId())) >= $minimum;
    }

    /**
     * Returns a field of an address without differences in case and spaces.
     *
     * @param Address $address
     * @param string $field
     *
     * @return string
     */
    private function getText(Address $address, string $field): string
    {
        $text = $this->variables->stringValueOrDefault($address->getData($field));

        return mb_strtolower(trim((string)preg_replace('/\s+/u', ' ', $text)));
    }
}
