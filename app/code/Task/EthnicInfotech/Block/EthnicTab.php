<?php
namespace Task\EthnicInfotech\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\Config\ScopeConfigInterface;

class EthnicTab extends Template
{
    protected $scopeConfig;

    const XML_PATH_ENABLE_TAB = 'ethnic_section/informations/enable_tab'; // Path to enable setting

    public function __construct(
        ScopeConfigInterface $scopeConfig,
        Template\Context $context,
        array $data = []
    ) {
        $this->scopeConfig = $scopeConfig;
        parent::__construct($context, $data);
    }

    /**
     * Check if the Ethnic Infotech tab should be enabled
     *
     * @return bool
     */
    public function isTabEnabled()
    {
        return (bool) $this->scopeConfig->getValue(
            self::XML_PATH_ENABLE_TAB,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
}
?>