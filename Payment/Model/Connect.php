<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Model;

use Magento\Backend\Model\Auth\Session as AuthSession;
use Magento\Backend\Model\UrlInterface as BackendUrl;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ReinitableConfigInterface;
use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\FlagManager;
use Magento\Framework\HTTP\Client\CurlFactory;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * One-click connection to Blokbay for the admin: "Connect with Blokbay", wallet-only start and status panel.
 *
 * Talks to Blokbay through ConnectCore (copy of plugins/php-shared). State of the request, connected account, last signed
 * event, coins and server switch are kept with FlagManager (no configuration cache to clean); the keys go to the payment
 * configuration (secret values encrypted, like the Encrypted backend model does).
 */
class Connect
{
    public const PLATFORM = 'magento2';

    /** @var Api */
    private $api;
    /** @var FlagManager */
    private $flags;
    /** @var WriterInterface */
    private $writer;
    /** @var EncryptorInterface */
    private $encryptor;
    /** @var TypeListInterface */
    private $cacheTypes;
    /** @var ReinitableConfigInterface */
    private $config;
    /** @var CurlFactory */
    private $curlFactory;
    /** @var ResolverInterface */
    private $locale;
    /** @var StoreManagerInterface */
    private $stores;
    /** @var BackendUrl */
    private $url;
    /** @var AuthSession */
    private $auth;

    /**
     * @param Api $api
     * @param FlagManager $flags
     * @param WriterInterface $writer
     * @param EncryptorInterface $encryptor
     * @param TypeListInterface $cacheTypes
     * @param ReinitableConfigInterface $config
     * @param CurlFactory $curlFactory
     * @param ResolverInterface $locale
     * @param StoreManagerInterface $stores
     * @param BackendUrl $url
     * @param AuthSession $auth
     */
    public function __construct(
        Api $api,
        FlagManager $flags,
        WriterInterface $writer,
        EncryptorInterface $encryptor,
        TypeListInterface $cacheTypes,
        ReinitableConfigInterface $config,
        CurlFactory $curlFactory,
        ResolverInterface $locale,
        StoreManagerInterface $stores,
        BackendUrl $url,
        AuthSession $auth
    ) {
        $this->api = $api;
        $this->flags = $flags;
        $this->writer = $writer;
        $this->encryptor = $encryptor;
        $this->cacheTypes = $cacheTypes;
        $this->config = $config;
        $this->curlFactory = $curlFactory;
        $this->locale = $locale;
        $this->stores = $stores;
        $this->url = $url;
        $this->auth = $auth;
    }

    /**
     * Helper in the language of the admin user, with the HTTP client of Magento.
     *
     * @return ConnectCore
     */
    public function core(): ConnectCore
    {
        $factory = $this->curlFactory;
        $transport = static function ($method, $url, array $headers, $body) use ($factory) {
            $curl = $factory->create();
            $curl->setTimeout(20);
            foreach ($headers as $name => $value) {
                $curl->addHeader($name, $value);
            }
            try {
                if ($method === 'POST') {
                    $curl->post($url, (string) $body);
                } else {
                    $curl->get($url);
                }
            } catch (\Exception $e) {
                return ['code' => 0, 'body' => ''];
            }
            return ['code' => (int) $curl->getStatus(), 'body' => (string) $curl->getBody()];
        };
        return new ConnectCore($this->api->conf('base_url'), (string) $this->locale->getLocale(), $transport);
    }

    /**
     * Frontend address of the default store, without the final slash.
     *
     * @return string
     */
    public function siteUrl(): string
    {
        $store = $this->stores->getDefaultStoreView();
        return rtrim($store instanceof \Magento\Store\Model\Store ? (string) $store->getBaseUrl() : '', '/');
    }

    /**
     * Webhook address of the module.
     *
     * @return string
     */
    public function webhookUrl(): string
    {
        return $this->siteUrl() . '/blokbay/webhook/index';
    }

    /**
     * Host (and port) of the store, to compare with the webhook of the account.
     *
     * @return string
     */
    public function siteHost(): string
    {
        $url = $this->siteUrl();
        $port = (int) parse_url($url, PHP_URL_PORT);
        return (string) parse_url($url, PHP_URL_HOST) . ($port ? ':' . $port : '');
    }

    /**
     * Admin address of an action of the connection.
     *
     * @param string $action start, finish, express or index
     * @param array $params
     * @return string
     */
    public function adminUrl(string $action, array $params = []): string
    {
        return $this->url->getUrl('blokbay/connect/' . $action, $params);
    }

    /**
     * Configuration page of the payment methods (with the result of an action).
     *
     * @param string $result
     * @return string
     */
    public function configUrl(string $result = ''): string
    {
        $params = ['section' => 'payment'];
        if ($result !== '') {
            $params['blokbay_connect'] = $result;
        }
        return $this->url->getUrl('adminhtml/system_config/edit', $params);
    }

    /**
     * Starts flow A: state and verifier saved for this admin user; returns the Blokbay connect address.
     *
     * @return string
     */
    public function start(): string
    {
        $core = $this->core();
        $state = ConnectCore::newState();
        $this->flags->saveFlag($this->stateFlag(), $state);
        return $core->connectUrl([
            'site' => $this->siteUrl(),
            'return' => $this->adminUrl('finish'),
            'webhook' => $this->webhookUrl(),
            'platform' => self::PLATFORM,
            'state' => $state['state'],
            'verifier' => $state['verifier'],
        ]);
    }

    /**
     * Return of flow A. Result code: connected, state, cancelled or failed.
     *
     * @param string $state
     * @param string $code
     * @param string $error
     * @return string
     */
    public function finish(string $state, string $code, string $error): string
    {
        $saved = $this->flags->getFlagData($this->stateFlag());
        $this->flags->deleteFlag($this->stateFlag());
        $check = ConnectCore::checkReturn(is_array($saved) ? $saved : null, $state, $code, $error);
        if ($check !== 'ok') {
            return $check;
        }
        $res = $this->core()->token($code, (string) $saved['verifier']);
        if (empty($res['secret_key'])) {
            return 'failed';
        }
        $this->saveKeys($res, 'connect');
        return 'connected';
    }

    /**
     * Flow B. Result code: activated or an error code of ConnectCore::express().
     *
     * @param string $email
     * @param string $wallet
     * @return string
     */
    public function express(string $email, string $wallet): string
    {
        $res = $this->core()->express([
            'site' => $this->siteUrl(),
            'email' => $email,
            'wallet' => $wallet,
            'platform' => self::PLATFORM,
            'webhook' => $this->webhookUrl(),
        ]);
        if (empty($res['secret_key'])) {
            return isset($res['error']) ? (string) $res['error'] : 'failed';
        }
        $this->saveKeys($res, 'express');
        return 'activated';
    }

    /**
     * Remembers that a signed event arrived (called by the webhook controller).
     *
     * @return void
     */
    public function webhookSeen(): void
    {
        $this->flags->saveFlag('blokbay_connect_webhook_seen', time());
    }

    /**
     * Coins the account can receive (saved by the status panel).
     *
     * @return array
     */
    public function coins(): array
    {
        $coins = $this->flags->getFlagData('blokbay_connect_coins');
        return is_array($coins) ? $coins : [];
    }

    /**
     * Status panel and "Connect with Blokbay" box.
     *
     * @param bool $withExpress Wallet-only form inside the box (false inside the configuration form: link to its own page).
     * @param string $result Result code to show.
     * @param string $formKey Form key of the admin session (wallet-only form).
     * @return string
     */
    public function html(bool $withExpress, string $result, string $formKey = ''): string
    {
        $core = $this->core();
        $status = $this->serverStatus($core);
        $sk = $this->api->secret('secret_key');
        $start = $this->adminUrl('start');
        $html = '';
        if ($sk !== '') {
            $acc = $core->account($sk);
            if (isset($acc['_code']) && (int) $acc['_code'] === 200) {
                $this->flags->saveFlag('blokbay_connect_coins', ConnectCore::coins($acc));
            }
            $again = !empty($status['connect']) ? $start : $core->base() . '/dashboard/gateway#keys';
            $html .= $core->statusPanel($acc, (int) $this->flags->getFlagData('blokbay_connect_webhook_seen'), $this->siteHost(), $again);
        }
        $info = $this->flags->getFlagData('blokbay_connect_connected');
        $email = is_array($info) && !empty($info['email']) ? (string) $info['email'] : '';
        $user = $this->auth->getUser();
        $boxStatus = $status;
        if (!$withExpress) {
            $boxStatus['express'] = false;
        }
        $html .= $core->box($sk !== '', $email, $boxStatus, $start, [
            'action' => $this->adminUrl('express'),
            'fields' => '<input type="hidden" name="form_key" value="' . ConnectCore::e($formKey) . '">',
            'email' => $user ? (string) $user->getEmail() : '',
        ], preg_match('/^[a-z_]{1,20}$/', $result) ? $result : '');
        if (!$withExpress && $sk === '' && !empty($status['connect']) && !empty($status['express'])) {
            $html .= '<p id="blokbay-express-link"><a href="' . ConnectCore::e($this->adminUrl('index')) . '">'
                . ConnectCore::e($core->t('Or start with just a wallet')) . '</a></p>';
        }
        return $html;
    }

    /**
     * Server switch, kept 6 hours when on and 15 minutes when off or unreachable.
     *
     * @param ConnectCore $core
     * @return array
     */
    private function serverStatus(ConnectCore $core): array
    {
        $cached = $this->flags->getFlagData('blokbay_connect_status');
        if (is_array($cached) && isset($cached['base'], $cached['t']) && $cached['base'] === $core->base()
            && (int) $cached['t'] > time() - (!empty($cached['connect']) ? 21600 : 900)) {
            return $cached;
        }
        $status = $core->status() + ['base' => $core->base(), 't' => time()];
        $this->flags->saveFlag('blokbay_connect_status', $status);
        return $status;
    }

    /**
     * Saves the keys at default scope, enables the method and refreshes the configuration.
     *
     * @param array $keys
     * @param string $via
     * @return void
     */
    private function saveKeys(array $keys, string $via): void
    {
        $this->writer->save('payment/blokbay/secret_key', $this->encryptor->encrypt($keys['secret_key']));
        $this->writer->save('payment/blokbay/webhook_secret', $this->encryptor->encrypt($keys['webhook_secret']));
        $this->writer->save('payment/blokbay/public_key', $keys['public_key']);
        $this->writer->save('payment/blokbay/active', '1');
        $this->flags->saveFlag('blokbay_connect_connected', ['email' => $keys['email'], 'via' => $via, 'time' => time()]);
        $this->flags->deleteFlag('blokbay_connect_webhook_seen');
        $this->cacheTypes->cleanType('config');
        $this->config->reinit();
    }

    /**
     * Flag of the pending request of the current admin user.
     *
     * @return string
     */
    private function stateFlag(): string
    {
        $user = $this->auth->getUser();
        return 'blokbay_connect_state_' . ($user ? (int) $user->getId() : 0);
    }
}
