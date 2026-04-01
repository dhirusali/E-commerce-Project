<?php

namespace Vendor\Registration\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\RequestInterface;

class Listing extends Template
{
    protected $resource;
    protected $request;

    public function __construct(
        Template\Context $context,
        ResourceConnection $resource,
        RequestInterface $request,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->resource = $resource;
        $this->request = $request;
    }

    public function getRecord()
    {
        $id = (int)$this->request->getParam('id');

        if (!$id) {
            return [];
        }

        $connection = $this->resource->getConnection();
        $table = $connection->getTableName('vendor_registration');

        $select = $connection->select()
            ->from($table)
            ->where('entity_id = ?', $id);

        return $connection->fetchRow($select);
    }

    public function getBackUrl()
    {
        return $this->getUrl('vendorregistration');
    }
}

?>


