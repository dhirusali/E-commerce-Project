<?php
namespace Grid\Ethnic\Model\ResourceModel\Vendor;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Grid\Ethnic\Model\Vendor as Model;
use Grid\Ethnic\Model\ResourceModel\Vendor as ResourceModel;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}


?>