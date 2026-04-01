<?php

namespace Claude\SortByRating\Plugin\Catalog\Block\Product\ProductList;

class Toolbar
{
    public function aroundSetCollection(
        \Magento\Catalog\Block\Product\ProductList\Toolbar $subject,
        \Closure $proceed,
        $collection
    ) {
        $currentOrder = $subject->getCurrentOrder();
        if ($currentOrder == "rating" ) {
            $dir = $subject->getCurrentDirection();
            $collection->getSelect()->joinLeft(
                ['review_entity_summary'],
                'e.entity_id = review_entity_summary.entity_pk_value AND review_entity_summary.store_id = "' . $collection->getStoreId() . '"',
                [
                    'rating_summary',
                    'rating' => 'review_entity_summary.rating_summary'
                ]
            );
            $collection->setOrder($currentOrder, $dir);
        }

        return $proceed($collection);
    }
}

?>