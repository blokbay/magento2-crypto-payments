<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Block\Adminhtml\System\Config;

use Blokbay\Payment\Model\Connect;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

/**
 * Status panel and "Connect with Blokbay" box at the top of the Blokbay group of the payment configuration.
 */
class ConnectField extends Field
{
    /** @var Connect */
    private $connect;

    /**
     * @param Context $context
     * @param Connect $connect
     * @param array $data
     */
    public function __construct(Context $context, Connect $connect, array $data = [])
    {
        parent::__construct($context, $data);
        $this->connect = $connect;
    }

    /**
     * @inheritdoc
     */
    public function render(AbstractElement $element)
    {
        $result = (string) $this->getRequest()->getParam('blokbay_connect');
        list($title, $note) = $this->connect->core()->advanced();
        return '<tr id="row_payment_blokbay_connect"><td colspan="4">' . $this->connect->html(false, $result)
            . '<h4 id="blokbay-advanced">' . $this->escapeHtml($title) . '</h4><p>' . $this->escapeHtml($note) . '</p></td></tr>';
    }
}
