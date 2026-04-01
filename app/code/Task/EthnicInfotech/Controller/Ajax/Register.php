<?php
namespace Task\EthnicInfotech\Controller\Ajax;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Grid\Ethnic\Model\VendorFactory;

class Register extends Action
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

    // Insert or Update the Vendor
    public function execute()
    {
        $vendorId = $this->getRequest()->getParam('vendor_id');
        $response = ['success' => false, 'message' => 'Data not saved'];

        try {
            $vendor = $this->vendorFactory->create();

            // If vendor_id exists, load the vendor to update
            if ($vendorId) {
                $vendor->load($vendorId);  // Load the existing vendor for update
            }

            // Set data for vendor
            $vendor->setName($this->getRequest()->getParam('name'));
            $vendor->setEmail($this->getRequest()->getParam('email'));
            $vendor->setPhone($this->getRequest()->getParam('phone'));
            $vendor->save();

            // Return success response with vendor data
            $response = [
                'success' => true,
                'message' => 'Vendor saved successfully!',
                'data' => [
                    'id' => $vendor->getId(),
                    'name' => $vendor->getName(),
                    'email' => $vendor->getEmail(),
                    'phone' => $vendor->getPhone(),
                ]
            ];
        } catch (\Exception $e) {
            $response['message'] = $e->getMessage();
        }

        return $this->resultJsonFactory->create()->setData($response);
    }
}


?>