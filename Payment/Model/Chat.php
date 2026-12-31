<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Settings of the optional chat button (Blokbay Chat), off by default. They have their own path, apart from the payment method.
 */
class Chat
{
    private const PATH = 'blokbay_chat/button/';

    /** @var ScopeConfigInterface */
    private $config;
    /** @var ResolverInterface */
    private $locale;

    /**
     * @param ScopeConfigInterface $config
     * @param ResolverInterface $locale
     */
    public function __construct(ScopeConfigInterface $config, ResolverInterface $locale)
    {
        $this->config = $config;
        $this->locale = $locale;
    }

    /**
     * Texts and rules of the button in the language of the page.
     *
     * @return ChatCore
     */
    public function core(): ChatCore
    {
        return new ChatCore((string) $this->locale->getLocale());
    }

    /**
     * Saved settings for a scope, the current store by default.
     *
     * @param string $scope
     * @param string|null $code
     * @return array
     */
    public function options(string $scope = ScopeInterface::SCOPE_STORE, ?string $code = null): array
    {
        $out = [];
        foreach (array_keys(ChatCore::defaults()) as $key) {
            $out[$key] = $this->config->getValue(self::PATH . $key, $scope, $code);
        }
        return ChatCore::options($out);
    }
}
