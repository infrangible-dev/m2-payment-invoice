# Infrangible Pay on Invoice

Payment method for customers who pay after they received the invoice, for example business customers. The shop decides
who can use it, and invoices stay open until the payment is recorded.

## Who can use it

All conditions are optional and have to apply together:

- **Customer groups:** only customers of the selected groups. Guests are excluded then.
- **Paid orders:** customers need a number of completely paid orders, so that new customers have to pay in advance.
- **Addresses:** the billing and the shipping address have to be the same, which prevents a common kind of fraud.
- **Countries and order total,** like with the payment methods of Magento.

The conditions also apply to orders in the admin and to the API. Further conditions are possible with
[Payment Rules](https://www.infrangible.dev/modules/payment-rules).

## Payment period and instructions

The payment period, for example 14 days after the invoice date, and the instructions, for example the bank details, are
shown in the checkout, in the order, in emails and on PDF documents. They are stored with the order, so later changes of
the settings only affect new orders.

## Invoices

The invoice can be created and sent automatically with the order. It has the status "Pending" until the payment is
recorded: open the invoice in the admin and click "Record Payment". Until then the order has an open amount.

This is the button "Capture" of Magento. In some versions, this button and "Cancel" lead to the error 404
([Magento pull request 39297](https://github.com/magento/magento2/pull/39297)), which the module fixes for its invoices.

If the invoice is created with the order, the order gets the status "Processing". Otherwise it keeps the status of the
settings until the invoice is created in the admin. Choose "Not Capture" there, or the invoice is paid at once.

With [Payment Reminders](https://www.infrangible.dev/modules/order-payment-reminder), customers with an open amount are
reminded by mail.

The module does not check the credit rating of customers and does not insure the payments.

## Configuration

Stores > Configuration > Sales > Payment Methods > Pay on Invoice. The payment method is disabled by default.

| Setting                                | Description                                                      |
|----------------------------------------|------------------------------------------------------------------|
| Enabled                                | Offers the payment method                                        |
| Title                                  | Name in the checkout, per store view                             |
| Instructions                           | Text for the customer, per store view                            |
| Payment Period (Days)                  | Days after the invoice date, by default 14; 0 shows none         |
| Customer Groups                        | Groups that can use it; without a selection everyone             |
| Required Paid Orders                   | Completely paid orders that a customer needs                     |
| Same Billing and Shipping Address Only | Hides it if the addresses are different                          |
| Countries, order total                 | Limits like with the payment methods of Magento                  |
| New Order Status                       | Status of orders without an invoice                              |
| Create Invoice with the Order          | Creates an open invoice                                          |
| Send Invoice by Email                  | Sends the created invoice, if invoice emails are enabled         |

## Hyvä

Works in shops with a Hyvä theme that use the checkout of Magento, which Hyvä provides as
[Luma checkout](https://github.com/hyva-themes/magento2-luma-checkout). Hyvä Checkout is not supported.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer
- A theme based on Luma, or a Hyvä theme with the checkout of Magento

## Installation

```bash
composer require infrangible/m2-payment-invoice
bin/magento module:enable Infrangible_PaymentInvoice
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Pay on Invoice is licensed under the MIT License - see the LICENSE file for details.
