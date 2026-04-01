<?php
namespace MyCompany\HelloWorld\Setup\Patch\Data;

use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Eav\Model\Entity\Attribute\SetFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddAlternatePhone implements DataPatchInterface
{
    private $moduleDataSetup;
    private $customerSetupFactory;
    private $attributeSetFactory;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CustomerSetupFactory $customerSetupFactory,
        SetFactory $attributeSetFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->customerSetupFactory = $customerSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
    }

    public function apply()
    {
        $this->moduleDataSetup->startSetup();

        $customerSetup = $this->customerSetupFactory->create([
            'setup' => $this->moduleDataSetup
        ]);

        $entityTypeId = $customerSetup->getEntityTypeId('customer_address');
        $attributeSetId = $customerSetup->getDefaultAttributeSetId($entityTypeId);
        $attributeGroupId = $customerSetup->getDefaultAttributeGroupId($entityTypeId, $attributeSetId);

        $customerSetup->addAttribute('customer_address', 'alternate_phone', [
            'type' => 'varchar',
            'label' => 'Alternate Phone',
            'input' => 'text',
            'required' => false,
            'visible' => true,
            'user_defined' => true,
            'system' => false,
            'position' => 50
        ]);

        $attribute = $customerSetup->getEavConfig()
            ->getAttribute('customer_address', 'alternate_phone');

        $attribute->addData([
            'attribute_set_id' => $attributeSetId,
            'attribute_group_id' => $attributeGroupId,
            'used_in_forms' => [
                'customer_address_edit',
                'customer_register_address',
                'adminhtml_customer_address'
            ]
        ]);

        $attribute->save();

        $this->moduleDataSetup->endSetup();
    }

    public static function getDependencies() { return []; }
    public function getAliases() { return []; }
}


?>