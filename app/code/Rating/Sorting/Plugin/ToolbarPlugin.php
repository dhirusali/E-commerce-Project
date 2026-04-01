<?php

namespace Rating\Sorting\Plugin;

use Magento\Framework\App\ResourceConnection;
use Magento\Store\Model\StoreManagerInterface;

class ToolbarPlugin
{
    protected $resource;
    protected $storeManager;

    public function __construct(
        ResourceConnection $resource,
        StoreManagerInterface $storeManager
    ) {
        $this->resource = $resource;
        $this->storeManager = $storeManager;
    }

    /**
     * Add "Rating" to sort options
     */
    public function afterGetAvailableOrders(
        \Magento\Catalog\Block\Product\ProductList\Toolbar $subject,
        $result
    ) {
        $result['rating'] = __('Rating');
        return $result;
    }

    /**
     * Apply rating sorting
     */
   public function aroundSetCollection(
        \Magento\Catalog\Block\Product\ProductList\Toolbar $subject,
        \Closure $proceed,
        $collection
    ) {
        $currentOrder = $subject->getCurrentOrder();
        
        if ($currentOrder == "rating" ) {
            $dir = $subject->getCurrentDirection();
            $collection->joinField(
                'rating_summary',
                'review/review_aggregate',
                'rating_summary',
                'entity_pk_value=entity_id',
                array(
                    'entity_type' => 1,
                    'store_id' => Mage::app()->getStore()->getId()
                ),
                'left'
            );
        //   echo "<pre>"; print_r($collection->getData()); exit;
            // $collection->setOrder($currentOrder, $dir);
            $collection->getSelect()->order('rating_summary desc');
        }
        return $proceed($collection);
    }
}


?>