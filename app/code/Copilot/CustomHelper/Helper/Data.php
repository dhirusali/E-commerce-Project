<?php

namespace Copilot\CustomHelper\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    const XML_PATH_ENABLE = 'customhelper/general/enable';

    /**
     * Check if module is enabled (optional if using admin config)
     */
    public function isEnabled()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ENABLE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Example custom function
     */
    public function getCustomMessage()
    {
        return "Hello from Custom Helper!";
    }
}

?>