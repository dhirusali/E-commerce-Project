<?php
namespace MyCompany\HelloWorld\Setup\Patch\Data;

use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;

class Custom implements DataPatchInterface
{
    private $eavSetupFactory;

    public function __construct(
        EavSetupFactory $eavSetupFactory
    ) {
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function apply()
    {
        $eavSetup = $this->eavSetupFactory->create();

        $eavSetup->addAttribute(
            Product::ENTITY,
            'custom_color_attribute',
            [
                'type'                    => 'int',
                'label'                   => 'Color',
                'input'                   => 'select',
                'frontend_input'          => 'select',
                'source'                  => \Magento\Eav\Model\Entity\Attribute\Source\Table::class,
                'required'                => false,
                'sort_order'              => 100,
                'global'                  => ScopedAttributeInterface::SCOPE_STORE,
                'visible'                 => true,
                'user_defined'            => true,
                'searchable'              => true,
                'filterable'              => false,
                'comparable'              => false,
                'visible_on_front'        => false,
                'used_in_product_listing' => true,
                'unique'                  => false,
                'apply_to'                => '',
                'option'  => [
                'values' => ['Red', 'Blue', 'Green']
             ],
                'swatch_input_type' => 'visual'
            ]
        );
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}


?>