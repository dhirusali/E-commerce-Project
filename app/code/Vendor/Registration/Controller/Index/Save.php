<?php
namespace Vendor\Registration\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Controller\Result\RedirectFactory;

class Save extends Action
{
    protected $resource;
    protected $redirectFactory;

    public function __construct(
        Context $context,
        ResourceConnection $resource,
        RedirectFactory $redirectFactory
    ) {
        parent::__construct($context);
        $this->resource = $resource;
        $this->redirectFactory = $redirectFactory;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();

        if (!$data) {
            return $this->_redirect('vendorregistration');
        }

        $connection = $this->resource->getConnection();
        $tableName = $connection->getTableName('vendor_registration');

        $connection->insert($tableName, [
            'name'  => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone']
        ]);

        // get last inserted ID
        $lastId = $connection->lastInsertId($tableName);

        // redirect with ID
        return $this->redirectFactory->create()
            ->setPath('vendorregistration/index/listing', ['id' => $lastId]);
    }
}


?>