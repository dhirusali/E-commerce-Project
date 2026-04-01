<?php
namespace Grid\Ethnic\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ){
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * ACL check
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed(
            'Grid_Ethnic::menu'
        );
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Grid_Ethnic::menu');
        $resultPage->getConfig()->getTitle()->prepend(__('📊Vendor Registration Table Grid'));
        return $resultPage;
    }
}


?>