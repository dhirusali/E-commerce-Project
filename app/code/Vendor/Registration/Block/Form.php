<?php
namespace Vendor\Registration\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Form extends Template
{
    
    protected $_isScopePrivate = true;

    const XML_PATH_ENABLE = 'custom_section/general/enable';    

    protected $scopeConfig;

    public function __construct(
        Template\Context $context,
        ScopeConfigInterface $scopeConfig,
        array $data = []
    ) {
        $this->scopeConfig = $scopeConfig;
        parent::__construct($context, $data);
    }

    /**
     * Get form action URL
     */
    public function getFormAction()
    {
        return $this->getUrl('vendorregistration/index/save');
    }

    /**
     * Check admin enable/disable config
     */
    public function isEnabled()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ENABLE,
            ScopeInterface::SCOPE_STORE
        );
    }
}


?>



    

