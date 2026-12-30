<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Block;

use FeWeDev\Base\Variables;
use Infrangible\PaymentInvoice\Model\PaymentPeriod;
use Infrangible\PaymentInvoice\Model\Settings;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Element\Template\Context;

/**
 * Shows the payment period and the instructions in the order, in emails and in PDF documents.
 */
class Info extends \Magento\Payment\Block\Info
{
    /**
     * @param Context $context
     * @param PaymentPeriod $paymentPeriod
     * @param Variables $variables
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected PaymentPeriod $paymentPeriod,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Adds the values that were stored with the order.
     *
     * @param DataObject|array|null $transport
     * @phpstan-param DataObject|array<string, mixed>|null $transport
     *
     * @return DataObject
     * @throws LocalizedException
     */
    protected function _prepareSpecificInformation($transport = null): DataObject
    {
        $information = parent::_prepareSpecificInformation($transport);

        $payment = $this->getInfo();
        $text = $this->paymentPeriod->getText(
            (int)$this->variables->stringValueOrDefault($payment->getAdditionalInformation(Settings::PAYMENT_PERIOD))
        );
        $instructions = trim(
            $this->variables->stringValueOrDefault($payment->getAdditionalInformation(Settings::INSTRUCTIONS))
        );

        if ($text !== null) {
            $information->setData(__('Payable')->render(), $text->render());
        }

        if ($instructions !== '') {
            $information->setData(__('Instructions')->render(), preg_split('/\R/', $instructions));
        }

        return $information;
    }
}
