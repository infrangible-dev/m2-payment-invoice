/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'Magento_Checkout/js/view/payment/default'
], function (Component) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Infrangible_PaymentInvoice/payment/invoice'
        },

        /**
         * Returns a text of the payment method.
         *
         * @param {String} name
         * @returns {String}
         */
        getText: function (name) {
            // the template of the checkout writes window.checkoutConfig, and no model of Magento returns the keys of
            // other modules
            // noinspection JSUnresolvedReference
            // eslint-disable-next-line infrangible/known-window-properties -- written by the template of the checkout
            return window.checkoutConfig.payment[this.getCode()][name];
        },

        /**
         * Returns the text of the payment period.
         *
         * @returns {String}
         */
        getPaymentPeriod: function () {
            return this.getText('paymentPeriod');
        },

        /**
         * Returns the instructions.
         *
         * @returns {String}
         */
        getInstructions: function () {
            return this.getText('instructions');
        }
    });
});
