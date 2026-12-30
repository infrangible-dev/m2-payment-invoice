<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Plugin\Sales\Block\Adminhtml\Order\Invoice;

use Infrangible\PaymentInvoice\Model\Settings;
use Magento\Framework\Escaper;

/**
 * Makes the buttons of open invoices work.
 *
 * Magento opens the pages behind the buttons "Capture" and "Cancel" with a link, but only accepts forms there, which
 * leads to the error 404: https://github.com/magento/magento2/pull/39297
 */
class View
{
    /**
     * @param Escaper $escaper
     */
    public function __construct(protected Escaper $escaper)
    {
    }

    /**
     * Changes the buttons before they are added to the page.
     *
     * @param \Magento\Sales\Block\Adminhtml\Order\Invoice\View $subject
     *
     * @return void
     */
    public function beforeSetLayout(\Magento\Sales\Block\Adminhtml\Order\Invoice\View $subject): void
    {
        if ($subject->getInvoice()->getOrder()->getPayment()?->getMethod() !== Settings::CODE) {
            return;
        }

        $subject->updateButton('capture', 'label', __('Record Payment')->render());
        $subject->updateButton(
            'capture',
            'onclick',
            $this->getScript(__('Did you receive the payment of this invoice?')->render(), $subject->getCaptureUrl())
        );
        $subject->updateButton(
            'cancel',
            'onclick',
            $this->getScript(__('Do you want to cancel this invoice?')->render(), $subject->getCancelUrl())
        );
    }

    /**
     * Returns the script that asks and then sends a form with the form key.
     *
     * @param string $question
     * @param string $url
     *
     * @return string
     */
    private function getScript(string $question, string $url): string
    {
        return sprintf(
            "deleteConfirm('%s', '%s', {data: {}})",
            $this->escaper->escapeJs($question),
            $this->escaper->escapeJs($url)
        );
    }
}
