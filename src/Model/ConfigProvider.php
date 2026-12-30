<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Model;

use Magento\Checkout\Model\ConfigProviderInterface;

/**
 * Gives the texts of the payment method to the checkout.
 */
class ConfigProvider implements ConfigProviderInterface
{
    /**
     * @param Settings $settings
     * @param PaymentPeriod $paymentPeriod
     */
    public function __construct(protected Settings $settings, protected PaymentPeriod $paymentPeriod)
    {
    }

    /**
     * Returns the payment period and the instructions.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    public function getConfig(): array
    {
        $text = $this->paymentPeriod->getText($this->settings->getPaymentPeriod());

        return [
            'payment' => [
                Settings::CODE => [
                    'paymentPeriod' => $text === null ? '' : __('Payable: %1', $text)->render(),
                    'instructions' => $this->settings->getInstructions()
                ]
            ]
        ];
    }
}
