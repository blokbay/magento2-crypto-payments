/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
define([
    'Magento_Checkout/js/view/payment/default',
    'mage/url',
    'mage/translate'
], function (Component, url, $t) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Blokbay_Payment/payment/blokbay',
            redirectAfterPlaceOrder: false
        },

        /**
         * Text under the method: only the coins the store receives (from the checkout configuration).
         *
         * @return {String}
         */
        getInstructions: function () {
            var conf = window.checkoutConfig.payment.blokbay || {};

            return conf.instructions || $t('Pay in crypto: USDT, USDC, ETH, BTC or SOL, from your wallet or an exchange. You will be redirected to the payment page.');
        },

        /**
         * Sends the customer to the page that creates the Blokbay payment.
         */
        afterPlaceOrder: function () {
            window.location.replace(url.build('blokbay/payment/redirect'));
        }
    });
});
