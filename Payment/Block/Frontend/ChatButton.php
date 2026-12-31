<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Block\Frontend;

use Blokbay\Payment\Model\Chat;
use Blokbay\Payment\Model\ChatCore;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;
use Magento\Framework\View\Helper\SecureHtmlRenderer;

/**
 * Optional chat button at the end of the page: a plain link, never on the cart and checkout pages nor on the pages of Blokbay modules.
 */
class ChatButton extends AbstractBlock
{
    /** @var Chat */
    private $chat;
    /** @var SecureHtmlRenderer */
    private $renderer;

    /**
     * @param Context $context
     * @param Chat $chat
     * @param SecureHtmlRenderer $renderer
     * @param array $data
     */
    public function __construct(Context $context, Chat $chat, SecureHtmlRenderer $renderer, array $data = [])
    {
        parent::__construct($context, $data);
        $this->chat = $chat;
        $this->renderer = $renderer;
    }

    /**
     * @inheritdoc
     */
    protected function _toHtml()
    {
        if (preg_match('/checkout|cart|multishipping|express|blokbay/i', (string) $this->getRequest()->getFullActionName())) {
            return '';
        }
        $html = $this->chat->core()->floating($this->chat->options());
        // The style goes through the renderer of Magento, which follows the content security policy of the store.
        return $html === '' ? '' : str_replace(
            '<style>' . ChatCore::css() . '</style>',
            (string) $this->renderer->renderTag('style', [], ChatCore::css(), false),
            $html
        );
    }
}
