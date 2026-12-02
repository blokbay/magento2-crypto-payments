# Magento 2 / Adobe Commerce Crypto Payment Gateway: Bitcoin, USDT, USDC, ETH (Blokbay)

> **Decentralized crypto payment gateway** by [Blokbay](https://blokbay.com/crypto-payment-gateway): non-custodial, each payment is settled on the blockchain and goes straight to your own wallet, never to a Blokbay wallet. The 1% fee is withheld in the same transaction.

Accept crypto payments in Magento 2 / Adobe Commerce: Bitcoin (BTC), Tether (USDT), USD Coin (USDC) and Ether (ETH) on Ethereum, BNB Smart Chain (BSC), Polygon, Base and Arbitrum. Non-custodial: every payment goes straight to your own wallet. 1% per payment, no monthly fee. Download the latest release: [Releases](../../releases/latest).

Non-custodial crypto payment module for Magento 2 / Adobe Commerce: USDT, USDC, ETH, BTC and SOL straight to your wallet, paid from a wallet or an exchange.

- Accept USDT and USDC on Ethereum, BNB Chain, Arbitrum, Polygon and Solana, USDC on Base, ETH on Ethereum, Base and Arbitrum, Bitcoin and SOL.
- Non-custodial: the payment goes from the shopper's wallet straight to your own wallet through a public smart contract. Blokbay never holds your funds, so nothing can be frozen.
- 1% per payment, withheld automatically on-chain. No monthly fee.
- Instant start, no paperwork.

## Install
Download the ready zip from https://blokbay.com/downloads/blokbay-magento2.zip or build from this repository, then follow the steps on https://blokbay.com/crypto-payment-gateway.

## Documentation
API and webhooks: https://blokbay.com/docs/api

## Supported networks
Payments settle on chain through the verified LuxSplit gateway contract `0xd4b637cC81D5B5115Cd0204A9ba6B60474F05e31` (same address on every network, source verified on Sourcify):

| Network | Chain ID | Assets |
|---|---|---|
| BNB Smart Chain (BSC, BNB Chain) | 56 | USDC, USDT |
| Ethereum | 1 | ETH, USDC, USDT |
| Polygon | 137 | USDC, USDT |
| Base | 8453 | USDC |
| Arbitrum | 42161 | USDC, USDT |
| Bitcoin | – | BTC (orders from 100 USD) |

On BNB Smart Chain the buyer pays with USDC or USDT (BEP-20) and the funds reach the merchant's wallet in the same transaction.
Verified source (Sourcify, chain 56): https://repo.sourcify.dev/56/0xd4b637cC81D5B5115Cd0204A9ba6B60474F05e31
The network list is also in [`networks.json`](networks.json).

## License
MIT
