<?php
namespace Task\EthnicInfotech\Controller\Account;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Grid\Ethnic\Model\VendorFactory;

class Save extends Action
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
        $data = $this->getRequest()->getPostValue();

        try {
            $vendorId = $data['vendor_id'] ?? null;

            if ($vendorId) {
                $vendor = $this->vendorFactory->create()->load($vendorId);
            } else {
                $vendor = $this->vendorFactory->create();
            }

            $vendor->setName($data['name']);
            $vendor->setEmail($data['email']);
            $vendor->setPhone($data['phone']);
            $vendor->save();

            return $result->setData([
                'success' => true
            ]);

        } catch (\Exception $e) {
            return $result->setData([
                'success' => true,
                'message' => $e->getMessage()
            ]);
        }
    }
}


?>