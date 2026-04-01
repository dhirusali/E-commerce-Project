<?php

namespace Claude\SortByRating\Plugin\Catalog\Model\Config\Source;

class ListSort
{
    public function afterToOptionArray(\Magento\Catalog\Model\Config\Source\ListSort $subject, $result)
    {
        $result[] = ['label' => __("Rating"), 'value' => "rating"];

        return $result;
    }
}

?>