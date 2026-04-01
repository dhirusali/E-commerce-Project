<?php
namespace Grid\Ethnic\Model;

use Magento\Framework\Model\AbstractModel;

class Vendor extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Grid\Ethnic\Model\ResourceModel\Vendor::class);
    }
}


?>