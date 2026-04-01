<?php
namespace Grid\Ethnic\Ui\Component\Listing;

use Magento\Ui\DataProvider\AbstractDataProvider;
use Grid\Ethnic\Model\ResourceModel\Vendor\CollectionFactory;

class DataProvider extends AbstractDataProvider
{
    protected $collection;

    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData()
    {
        return [
            'totalRecords' => $this->collection->getSize(),
            'items' => $this->collection->getData()
        ];
    }
}


?>