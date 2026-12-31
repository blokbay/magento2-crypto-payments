<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Block\Adminhtml\System\Config;

use Blokbay\Payment\Model\Chat;
use Magento\Backend\Block\Template\Context;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Store\Model\ScopeInterface;

/**
 * Explanations at the top and at the end of the "Blokbay Chat" group. Showing them sends no request to any other server.
 */
class ChatField extends Field
{
    /** @var Chat */
    private $chat;

    /**
     * @param Context $context
     * @param Chat $chat
     * @param array $data
     */
    public function __construct(Context $context, Chat $chat, array $data = [])
    {
        parent::__construct($context, $data);
        $this->chat = $chat;
    }

    /**
     * @inheritdoc
     */
    public function render(AbstractElement $element)
    {
        $website = (string) $this->getRequest()->getParam('website');
        $options = $website !== ''
            ? $this->chat->options(ScopeInterface::SCOPE_WEBSITE, $website)
            : $this->chat->options(ScopeConfigInterface::SCOPE_TYPE_DEFAULT);
        $core = $this->chat->core();
        $top = substr((string) $element->getHtmlId(), -5) === 'intro';
        $note = $core->linkNote($options);
        $html = $top ? $core->intro($options) : ($note === '' ? '' : '<p>' . $note . '</p>') . $core->outro($options);
        return '<tr id="row_' . $this->escapeHtmlAttr($element->getHtmlId()) . '"><td colspan="4">' . $html . '</td></tr>';
    }
}
