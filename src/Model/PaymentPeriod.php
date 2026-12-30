<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentInvoice\Model;

use Magento\Framework\Phrase;

/**
 * The text of the payment period.
 */
class PaymentPeriod
{
    /**
     * Returns the text for a number of days, or null if there is no payment period.
     *
     * @param int $days
     *
     * @return Phrase|null
     */
    public function getText(int $days): ?Phrase
    {
        if ($days < 1) {
            return null;
        }

        return $days === 1 ? __('1 day after the invoice date') : __('%1 days after the invoice date', $days);
    }
}
