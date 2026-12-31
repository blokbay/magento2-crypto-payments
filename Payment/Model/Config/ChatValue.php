<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Model\Config;

use Blokbay\Payment\Model\ChatCore;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;

/**
 * Nickname and text of the optional chat button. A wrong nickname is refused with its reason and the previous one stays;
 * the other settings on the page are saved.
 */
class ChatValue extends Value
{
    /** @var ResolverInterface */
    private $locale;
    /** @var ManagerInterface */
    private $messages;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param ScopeConfigInterface $config
     * @param TypeListInterface $cacheTypeList
     * @param ResolverInterface $locale
     * @param ManagerInterface $messages
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        ResolverInterface $locale,
        ManagerInterface $messages,
        ?AbstractResource $resource = null,
        ?AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        $this->locale = $locale;
        $this->messages = $messages;
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * @inheritdoc
     */
    public function beforeSave()
    {
        $key = (string) $this->getData('field') === 'chat_nickname' ? 'nickname' : 'label';
        $core = new ChatCore((string) $this->locale->getLocale());
        list($options, $error) = $core->accept([$key => (string) $this->getValue()], [$key => (string) $this->getOldValue()]);
        if ($error !== '') {
            $this->messages->addErrorMessage($error);
        }
        $this->setValue($options[$key]);
        return parent::beforeSave();
    }
}
