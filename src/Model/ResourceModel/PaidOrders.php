<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Model\ResourceModel;

use FeWeDev\Base\Variables;
use Magento\Framework\App\ResourceConnection;
use Magento\Sales\Model\Order;

/**
 * Counts the paid orders of a customer.
 */
class PaidOrders
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param Variables $variables
     */
    public function __construct(protected ResourceConnection $resourceConnection, protected Variables $variables)
    {
    }

    /**
     * Returns the number of orders that are paid completely and were not canceled or refunded.
     *
     * @param int $customerId
     *
     * @return int
     */
    public function getCount(int $customerId): int
    {
        $connection = $this->resourceConnection->getConnection('sales');

        $select = $connection->select();
        $select->from($this->resourceConnection->getTableName('sales_order', 'sales'), ['COUNT(*)']);
        $select->where('customer_id = ?', $customerId);
        $select->where('grand_total > 0');
        $select->where('total_paid >= grand_total - 0.005');
        $select->where('state NOT IN (?)', [Order::STATE_CANCELED, Order::STATE_CLOSED]);

        return $this->variables->intValue($connection->fetchOne($select));
    }
}
