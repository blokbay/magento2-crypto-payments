<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Controller\Adminhtml\Connect;

use Blokbay\Payment\Model\Connect;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;

/**
 * "Connect with Blokbay": sends the admin user to the Blokbay connect page (state and PKCE verifier kept here).
 */
class Start extends Action implements HttpGetActionInterface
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
        return $this->resultRedirectFactory->create()->setUrl($this->connect->start());
    }
}
