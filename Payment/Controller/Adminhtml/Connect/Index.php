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
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\View\Element\Text;
use Magento\Framework\View\Result\PageFactory;

/**
 * Page "Connect with Blokbay" with the wallet-only form (outside the configuration form, which cannot contain another form).
 */
class Index extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Magento_Config::config';

    /** @var Connect */
    private $connect;
    /** @var PageFactory */
    private $pages;
    /** @var FormKey */
    private $formKey;

    /**
     * @param Context $context
     * @param Connect $connect
     * @param PageFactory $pages
     * @param FormKey $formKey
     */
    public function __construct(Context $context, Connect $connect, PageFactory $pages, FormKey $formKey)
    {
        parent::__construct($context);
        $this->connect = $connect;
        $this->pages = $pages;
        $this->formKey = $formKey;
    }

    /**
     * @inheritdoc
     */
    public function execute()
    {
        $page = $this->pages->create();
        $page->getConfig()->getTitle()->prepend($this->connect->core()->t('Connect with Blokbay'));
        $result = (string) $this->getRequest()->getParam('blokbay_connect');
        $html = $this->connect->html(true, $result, (string) $this->formKey->getFormKey());
        $block = $page->getLayout()->createBlock(Text::class, 'blokbay.connect');
        $block->setText($html . '<p><a href="' . $this->escapeUrl($this->connect->configUrl()) . '">'
            . $this->connect->core()->t('Advanced settings: API keys (for developers)') . '</a></p>');
        $page->getLayout()->setChild('content', 'blokbay.connect', 'blokbay.connect');
        return $page;
    }

    /**
     * @param string $url
     * @return string
     */
    private function escapeUrl(string $url): string
    {
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    }
}
