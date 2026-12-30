<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Observer;

use Infrangible\PaymentInvoice\Model\InvoiceCreator;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Creates the invoice after the order was placed.
 */
class OrderPlaced implements ObserverInterface
{
    /**
     * @param InvoiceCreator $invoiceCreator
     * @param LoggerInterface $logger
     */
    public function __construct(protected InvoiceCreator $invoiceCreator, protected LoggerInterface $logger)
    {
    }

    /**
     * Handles one order, or the orders of a checkout with several addresses.
     *
     * An error is only logged, because the order was already placed. The invoice can be created in the admin then.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $orders = $observer->getData('orders');

        foreach (is_array($orders) ? $orders : [$observer->getData('order')] as $order) {
            if (! $order instanceof Order) {
                continue;
            }

            try {
                $this->invoiceCreator->create($order);
            } catch (Throwable $exception) {
                $this->logger->critical($exception);
            }
        }
    }
}
