<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Observer;

use FeWeDev\Base\Variables;
use Infrangible\PaymentInvoice\Model\Settings;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Model\Order\Payment;

/**
 * Stores the payment period and the instructions in the order, so that later changes do not affect it.
 */
class PaymentPlace implements ObserverInterface
{
    /**
     * @param Settings $settings
     * @param Variables $variables
     */
    public function __construct(protected Settings $settings, protected Variables $variables)
    {
    }

    /**
     * Stores the settings of the store of the order.
     *
     * @param Observer $observer
     *
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer): void
    {
        $payment = $observer->getData('payment');

        if (! $payment instanceof Payment || $payment->getMethod() !== Settings::CODE) {
            return;
        }

        $storeId = $this->variables->intValue($payment->getOrder()->getStoreId());

        $payment->setAdditionalInformation(
            Settings::PAYMENT_PERIOD,
            $this->settings->getPaymentPeriod($storeId)
        );
        $payment->setAdditionalInformation(Settings::INSTRUCTIONS, $this->settings->getInstructions($storeId));
    }
}
