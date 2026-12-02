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
 * Return from Blokbay: the state is checked and the one-time code exchanged for the keys.
 */
class Finish extends Action implements HttpGetActionInterface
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
        $result = $this->connect->finish(
            (string) $request->getParam('state'),
            (string) $request->getParam('code'),
            (string) $request->getParam('error')
        );
        return $this->resultRedirectFactory->create()->setUrl($this->connect->configUrl($result));
    }
}
