<?php
namespace Cust\CustomApi\Model;

use Cust\CustomApi\Api\TestInterface;
use Magento\Framework\App\ResourceConnection;
use Grid\Ethnic\Model\VendorFactory;


class Test implements TestInterface
{

    protected $resource;
    var $gridFactory;

    public function __construct(ResourceConnection $resource, VendorFactory $gridFactory)
    {
        $this->resource = $resource;
        $this->gridFactory = $gridFactory;
    }

    public function getMessage()
    {

        $vendorModel = $this->gridFactory->create();
        $collection = $vendorModel->getCollection();

        $data = [];
        foreach ($collection as $item) {
            $data[] = $item->getData();
        }

        return $data;
    }

    public function saveVendor($data)
    {
        //echo "<pre>"; print_r ($data); die;
        try{
            $vendor = $this->gridFactory->create();
            $vendor->setData($data);
            $vendor->save();

            return [
                'success' => true,
                'message' => 'Data Inserted Successfully',
                'id'      => $vendor->getId()
            ];
        }  catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}


?>