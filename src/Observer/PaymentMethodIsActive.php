<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Observer;

use Infrangible\PaymentInvoice\Model\Availability;
use Infrangible\PaymentInvoice\Model\Settings;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Payment\Model\MethodInterface;
use Magento\Quote\Model\Quote;

/**
 * Hides the payment method from customers who cannot use it.
 */
class PaymentMethodIsActive implements ObserverInterface
{
    /**
     * @param Availability $availability
     */
    public function __construct(protected Availability $availability)
    {
    }

    /**
     * Checks the cart in the checkout, in the admin and in the API.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $method = $observer->getData('method_instance');
        $result = $observer->getData('result');
        $quote = $observer->getData('quote');

        if (! $method instanceof MethodInterface || $method->getCode() !== Settings::CODE) {
            return;
        }

        if (! $result instanceof DataObject || ! $result->getData('is_available') || ! $quote instanceof Quote) {
            return;
        }

        if (! $this->availability->isAvailable($quote)) {
            $result->setData('is_available', false);
        }
    }
}
