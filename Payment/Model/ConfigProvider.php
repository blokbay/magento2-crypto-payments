<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Framework\FlagManager;
use Magento\Framework\UrlInterface;

/**
 * Checkout configuration of the payment method.
 */
class ConfigProvider implements ConfigProviderInterface
{
    /**
     * @var UrlInterface
     */
    private $url;

    /**
     * @var FlagManager
     */
    private $flags;

    /**
     * @param UrlInterface $url
     * @param FlagManager $flags
     */
    public function __construct(UrlInterface $url, FlagManager $flags)
    {
        $this->url = $url;
        $this->flags = $flags;
    }

    /**
     * @inheritdoc
     */
    public function getConfig()
    {
        $coins = $this->flags->getFlagData('blokbay_connect_coins');
        $text = (string) __('Pay in crypto: USDT, USDC, ETH, BTC or SOL, from your wallet or an exchange. You will be redirected to the payment page.');
        return ['payment' => ['blokbay' => [
            'redirectUrl' => $this->url->getUrl('blokbay/payment/redirect'),
            // Only the coins the Blokbay account can receive (saved by the status panel of the admin).
            'instructions' => ConnectCore::onlyMyCoins($text, is_array($coins) ? $coins : []),
        ]]];
    }
}
