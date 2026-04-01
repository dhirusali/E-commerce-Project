<?php
namespace Task\EthnicInfotech\Controller\Ajax;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Grid\Ethnic\Model\VendorFactory;

class Edit extends Action
{
    protected $resultJsonFactory;
    protected $vendorFactory;

    public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        VendorFactory $vendorFactory
    ) {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->vendorFactory = $vendorFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $result = $this->resultJsonFactory->create();
        $vendorId = $this->getRequest()->getParam('vendor_id');

        if ($vendorId) {
            // Load the vendor data by ID
            $vendor = $this->vendorFactory->create()->load($vendorId);
            if ($vendor->getId()) {
                return $result->setData([
                    'success' => true,
                    'data' => $vendor->getData()  // Return vendor data
                ]);
            }
        }

        return $result->setData([
            'success' => false,
            'message' => 'Vendor not found'
        ]);
    }
}

?>