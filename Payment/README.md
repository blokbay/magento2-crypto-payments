# Blokbay Crypto Payments for Magento 2 (2.4.6 to 2.4.9)

Accept USDT, USDC, ETH, BTC and SOL. Funds go from the buyer straight to your wallet; Blokbay withholds 1% of each payment, no monthly fee.

Coins and networks on the Blokbay payment page: USDT and USDC on Ethereum, BNB Smart Chain, Arbitrum, Polygon and Solana; USDC on Base; ETH on Ethereum, Base and Arbitrum; SOL on Solana; Bitcoin from the equivalent of 100 USD. The customer pays from a connected wallet, or by address and QR code from any wallet or exchange, and can change coin and network before paying.
Package `blokbay/module-payment`, module `Blokbay_Payment`, license MIT (see LICENSE.txt).

## Install
Composer: `composer require blokbay/module-payment`, or copy this folder to `app/code/Blokbay/Payment`. Then:

    bin/magento module:enable Blokbay_Payment
    bin/magento setup:upgrade
    bin/magento setup:di:compile
    bin/magento cache:flush

## Configure
Stores > Configuration > Sales > Payment Methods > **Crypto (Blokbay)** > **Connect with Blokbay**: sign in to Blokbay, confirm your wallet and come back; keys, webhook and method are set up for you (or start with just a wallet address and an email). Done. To set the keys by hand instead:

1. Blokbay dashboard > **Payments on your site**: create the **secret key** (shown once), copy the **public key** and the **webhook signing secret**.
2. Stores > Configuration > Sales > Payment Methods > **Crypto (Blokbay)**: enable, paste the values (stored encrypted), save.
3. In Blokbay set the webhook URL `https://your-store/blokbay/webhook/index` and press **Send a test event** (answer `pong`).
4. Try a small real order. Order currency: USD, EUR, GBP, CHF, JPY, CAD, AUD, SGD, HKD or AED; the customer pays in crypto at the current exchange rate. For other currencies the method is hidden and the admin shows a notice.

## How it works
The order is placed as *Pending payment*; the customer is redirected (`blokbay/payment/redirect`) to the Blokbay payment page and returns to the success page. The signed webhook `payment.paid` (HMAC SHA-256, constant time, 5 minute tolerance, public key, payment id and amount checked) creates an offline invoice and moves the order to *Processing*; `payment.expired` cancels a pending order. If the webhook is late, the success page asks the API.

## Optional chat button (since 1.4.0)
Off by default. In Stores > Configuration > Sales > Payment Methods > **Crypto (Blokbay)**, group **Blokbay Chat**, write your @nickname and turn the button on: your store shows a plain link that opens an end-to-end encrypted chat with you on [Blokbay Chat](https://chat.blokbay.com/). You and your customers sign in with a crypto wallet such as MetaMask: no password, no email, no phone number. No script and no request from your site; never on the cart and checkout pages.

## Changelog
- 1.4.0: optional chat button (Blokbay Chat), off by default. Payments are unchanged.
- 1.3.0: "Connect with Blokbay" in one click (sign in, confirm the wallet, keys and webhook set up for you, method enabled), wallet-only start with an email, status panel (keys, wallet, payment notifications, last payment), only the coins the account can receive at checkout, help for who has no wallet. Saved keys keep working.
- 1.2.0: updated texts (USDT, USDC, ETH, BTC and SOL; payment from a wallet or an exchange). No change to how the module works.
- 1.1.0: store currencies USD, EUR, GBP, CHF, JPY, CAD, AUD, SGD, HKD and AED.
