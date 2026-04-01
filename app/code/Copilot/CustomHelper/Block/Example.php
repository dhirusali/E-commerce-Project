<?php

namespace Copilot\CustomHelper\Block;

use Magento\Framework\View\Element\Template;
use Copilot\CustomHelper\Helper\Data as CustomHelper;

class Example extends Template
{
    protected $helper;

    public function __construct(
        Template\Context $context,
        CustomHelper $helper,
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