<?php
/**
 * Copyright Blokbay. Licensed under the MIT License, see LICENSE.txt.
 */
declare(strict_types=1);

namespace Blokbay\Payment\Model\Config;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Corner of the optional chat button.
 */
class ChatPosition implements OptionSourceInterface
{
    /**
     * @inheritdoc
     */
    public function toOptionArray()
    {
        return [
            ['value' => 'right', 'label' => __('Bottom right corner')],
            ['value' => 'left', 'label' => __('Bottom left corner')],
        ];
    }
}
