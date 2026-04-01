<?php

namespace Copilot\CustomHelper\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Copilot\CustomHelper\Helper\Data;

class Index extends Template
{
    protected $helper;

    public function __construct(
        Template\Context $context,
        Data $helper,
        array $data = []
    ) {
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    public function getMessage()
    {
        return $this->helper->getCustomMessage();
    }
}

?>