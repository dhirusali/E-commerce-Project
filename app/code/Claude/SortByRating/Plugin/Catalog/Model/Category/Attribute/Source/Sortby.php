<?php

namespace Claude\SortByRating\Plugin\Catalog\Model\Category\Attribute\Source;

class Sortby
{
    public function afterGetAllOptions(\Magento\Catalog\Model\Category\Attribute\Source\Sortby $subject, $result)
    {
        $result[] = ['label' => __("Rating"), 'value' => "rating"];

        return $result;
    }
}

?>