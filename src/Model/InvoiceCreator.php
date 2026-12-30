<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Model;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Invoice as InvoiceHelper;
use Magento\Framework\DB\TransactionFactory;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Sender\InvoiceSender;

/**
 * Creates the invoice of an order.
 */
class InvoiceCreator
{
    /**
     * @param Settings $settings
     * @param InvoiceHelper $invoiceHelper
     * @param TransactionFactory $transactionFactory
     * @param InvoiceSender $invoiceSender
     * @param Variables $variables
     */
    public function __construct(
        protected Settings $settings,
        protected InvoiceHelper $invoiceHelper,
        protected TransactionFactory $transactionFactory,
        protected InvoiceSender $invoiceSender,
        protected Variables $variables
    ) {
    }

    /**
     * Creates and sends the invoice of a new order, if the settings of its store ask for it.
     *
     * The invoice is not captured, so it stays open until the payment is recorded.
     *
     * @param Order $order
     *
     * @return void
     * @throws Exception
     */
    public function create(Order $order): void
    {
        $storeId = $this->variables->intValue($order->getStoreId());

        if ($order->getPayment()?->getMethod() !== Settings::CODE) {
            return;
        }

        if (! $this->settings->isInvoiceCreated($storeId) || ! $order->canInvoice()) {
            return;
        }

        $invoice = $this->invoiceHelper->prepareInvoice($order);

        if ($invoice === null) {
            return;
        }

        $invoice->register();
        $order->setData('is_in_process', true);

        $this->transactionFactory->create()->addObject($invoice)->addObject($order)->save();

        if ($this->settings->isInvoiceSent($storeId)) {
            $this->invoiceSender->send($invoice);
        }
    }
}
