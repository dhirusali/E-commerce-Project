<?php

namespace Copilot\CustomHelper\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    const ADMIN_RESOURCE = 'Copilot_CustomHelper::customhelper';
    protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Copilot_CustomHelper::customhelper');
        $resultPage->getConfig()->getTitle()->prepend(__('Custom Helper'));
        return $resultPage;
    }
}

?>