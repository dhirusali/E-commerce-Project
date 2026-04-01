<?php
namespace MyCompany\HelloWorld\Plugin;

use Magento\Customer\Model\ResourceModel\Grid\Collection;

class CustomerGridPlugin
{
    public function beforeLoad(Collection $collection)
    {
        if ($collection->isLoaded()) {
            return;
        }

        $connection = $collection->getConnection();

        $attributeId = $connection->fetchOne(
            $connection->select()
                ->from(['ea' => $collection->getTable('eav_attribute')], ['attribute_id'])
                ->where('ea.attribute_code = ?', 'alternate_phone')
                ->where('ea.entity_type_id = ?', 2) // customer_address
        );

        if (!$attributeId) {
            return;
        }

        $collection->getSelect()->joinLeft(
            ['ce' => $collection->getTable('customer_entity')],
            'ce.entity_id = main_table.entity_id',
            ['default_billing']
        );

        $collection->getSelect()->joinLeft(
            ['addr_val' => $collection->getTable('customer_address_entity_varchar')],
            'addr_val.entity_id = ce.default_billing AND addr_val.attribute_id = ' . (int)$attributeId,
            ['alternate_phone' => 'addr_val.value']
        );
    }
}

?>