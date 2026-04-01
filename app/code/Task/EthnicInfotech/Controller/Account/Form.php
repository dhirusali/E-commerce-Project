<?php
namespace Task\EthnicInfotech\Controller\Account;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use Grid\Ethnic\Model\VendorFactory;

class Form extends Action
{
    protected $resultPageFactory;
    protected $vendorFactory;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        VendorFactory $vendorFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->vendorFactory = $vendorFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');

        $resultPage = $this->resultPageFactory->create();

        if ($id) {
            $vendor = $this->vendorFactory->create()->load($id);

            if ($vendor->getId()) {
                $resultPage->getLayout()
                    ->getBlock('vendor.form')
                    ->setVendorData($vendor->getData());
            }
        }

        return $resultPage;
    }
}

?>