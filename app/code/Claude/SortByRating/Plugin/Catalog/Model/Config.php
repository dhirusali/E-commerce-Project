<?php

namespace Claude\SortByRating\Plugin\Catalog\Model;

class Config
{
    public function afterGetAttributeUsedForSortByArray(\Magento\Catalog\Model\Config $subject, $result)
    {
        $ratingField['rating'] = __("Rating");  
        $result = array_merge($result, $ratingField);

        return $result;
    }
}

?>