<?php
namespace Grid\Ethnic\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Vendor extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('vendor_registration', 'entity_id'); 
    }
}


?>