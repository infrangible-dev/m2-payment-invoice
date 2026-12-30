<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;

/**
 * The settings of the payment method.
 */
class Settings
{
    /** The code of the payment method. */
    public const CODE = 'infrangible_invoice';

    /** The key of the payment period in the additional information of a payment. */
    public const PAYMENT_PERIOD = 'payment_period';

    /** The key of the instructions in the additional information of a payment. */
    public const INSTRUCTIONS = 'instructions';

    private const CONFIG_PATH = 'payment/' . self::CODE . '/';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     */
    public function __construct(protected Stores $storeHelper, protected Variables $variables)
    {
    }

    /**
     * Returns the days in which an invoice has to be paid, or 0 if no payment period is shown.
     *
     * @param int|null $storeId
     *
     * @return int
     */
    public function getPaymentPeriod(?int $storeId = null): int
    {
        return $this->getNumber('payment_period', $storeId);
    }

    /**
     * Returns the instructions for the customer.
     *
     * @param int|null $storeId
     *
     * @return string
     */
    public function getInstructions(?int $storeId = null): string
    {
        return $this->getValue('instructions', $storeId);
    }

    /**
     * Returns the IDs of the customer groups that can use the payment method, or no IDs if everyone can use it.
     *
     * @param int|null $storeId
     *
     * @return int[]
     */
    public function getCustomerGroupIds(?int $storeId = null): array
    {
        $groupIds = [];

        foreach (explode(',', $this->getValue('customer_groups', $storeId)) as $groupId) {
            if (is_numeric($groupId)) {
                $groupIds[] = (int)$groupId;
            }
        }

        return $groupIds;
    }

    /**
     * Returns how many paid orders a customer needs.
     *
     * @param int|null $storeId
     *
     * @return int
     */
    public function getMinimumPaidOrders(?int $storeId = null): int
    {
        return $this->getNumber('min_paid_orders', $storeId);
    }

    /**
     * Tells whether the billing and the shipping address have to be the same.
     *
     * @param int|null $storeId
     *
     * @return bool
     */
    public function isSameAddressRequired(?int $storeId = null): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'same_address', false, $storeId);
    }

    /**
     * Tells whether the invoice is created with the order.
     *
     * @param int|null $storeId
     *
     * @return bool
     */
    public function isInvoiceCreated(?int $storeId = null): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'create_invoice', false, $storeId);
    }

    /**
     * Tells whether the created invoice is sent to the customer.
     *
     * @param int|null $storeId
     *
     * @return bool
     */
    public function isInvoiceSent(?int $storeId = null): bool
    {
        return $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'send_invoice', false, $storeId);
    }

    /**
     * Returns a setting as whole number that is not negative.
     *
     * @param string $field
     * @param int|null $storeId
     *
     * @return int
     */
    private function getNumber(string $field, ?int $storeId): int
    {
        return max(0, (int)$this->getValue($field, $storeId));
    }

    /**
     * Returns a setting as text.
     *
     * @param string $field
     * @param int|null $storeId
     *
     * @return string
     */
    private function getValue(string $field, ?int $storeId): string
    {
        return trim(
            $this->variables->stringValueOrDefault(
                $this->storeHelper->getStoreConfig(self::CONFIG_PATH . $field, '', false, $storeId)
            )
        );
    }
}
