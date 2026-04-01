<?php

namespace Task\EthnicInfotech\Controller\Ajax;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Grid\Ethnic\Model\VendorFactory;

class Bulkdelete extends Action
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
    $vendorIds = $this->getRequest()->getParam('vendor_ids');
    $singleId  = $this->getRequest()->getParam('vendor_id');

    try {

        if ($vendorIds && is_array($vendorIds)) {

            foreach ($vendorIds as $id) {

                $vendor = $this->vendorFactory->create()->load($id);

                if ($vendor->getId()) {
                    $vendor->delete();
                }
            }

        } elseif ($singleId) {

            $vendor = $this->vendorFactory->create()->load($singleId);

            if ($vendor->getId()) {
                $vendor->delete();
            }

        } else {
            throw new \Exception("No ID received");
        }

        return $this->resultJsonFactory->create()->setData([
            'success' => true,
            'message' => 'Record(s) deleted successfully'
        ]);

    } catch (\Exception $e) {

        return $this->resultJsonFactory->create()->setData([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

}


?>