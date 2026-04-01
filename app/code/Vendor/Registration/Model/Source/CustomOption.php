<?php
namespace Vendor\Registration\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;

class CustomOption implements OptionSourceInterface
{
    /**
     * @return array
     */
    public function toOptionArray()
    {
        // Define the options for the dropdown
        return [
            ['value' => '--Select Fruit--', 'label' => __('--Select Fruit--')],
            ['value' => 'Apple', 'label' => __('Apple')],
            ['value' => 'Banana', 'label' => __('Banana')],
            ['value' => 'Orange', 'label' => __('Orange')]
        ];
    }
}       

?>