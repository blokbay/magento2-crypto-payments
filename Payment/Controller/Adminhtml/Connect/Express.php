<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Controller\Adminhtml\Connect;

use Blokbay\Payment\Model\Connect;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;

/**
 * Wallet-only start: a new Blokbay account for the email and the wallet (form key checked by the admin area).
 */
class Express extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'Magento_Config::config';

    /** @var Connect */
    private $connect;

    /**
     * @param Context $context
     * @param Connect $connect
     */
    public function __construct(Context $context, Connect $connect)
    {
        parent::__construct($context);
        $this->connect = $connect;
    }

    /**
     * @inheritdoc
     */
    public function execute()
    {
        $request = $this->getRequest();
        $result = $this->connect->express((string) $request->getParam('blokbay_email'), (string) $request->getParam('blokbay_wallet'));
        if ($result === 'activated') {
            return $this->resultRedirectFactory->create()->setUrl($this->connect->configUrl($result));
        }
        return $this->resultRedirectFactory->create()->setUrl($this->connect->adminUrl('index', ['blokbay_connect' => $result]));
    }
}
