<?php

namespace Claude\SortByRating\Model\Adapter\BatchDataMapper;

use Magento\AdvancedSearch\Model\Adapter\DataMapper\AdditionalFieldsProviderInterface;
use Magento\Framework\App\ResourceConnection;

class RatingProvider implements AdditionalFieldsProviderInterface
{
    private $resourceConnection;

    public function __construct(ResourceConnection $resourceConnection)
    {
        $this->resourceConnection = $resourceConnection;
    }

    public function getFields(array $productIds, $storeId)
    {
        $ratings = $this->getRatings($productIds, (int) $storeId);

        $fields = [];

        foreach ($productIds as $productId) {
            $productRating = $ratings[$productId] ?? 0;
            $fields[$productId] = ["rating" => $productRating];
        }

        return $fields;
    }

    private function getRatings($productIds, $storeId)
    {
        $connection = $this->resourceConnection->getConnection();
        $select = $connection
            ->select()
            ->from(
                ['main_table' => $connection->getTableName('review_entity_summary')],
                ['entity_pk_value', 'rating_summary']
            )
            ->where('main_table.store_id = ?', $storeId)
            ->order('entity_pk_value');

         if ($productIds) {
             $select->where('main_table.entity_pk_value IN(?)', $productIds);
         }

         return $connection->fetchPairs($select) ?: [];
    }
}

?>