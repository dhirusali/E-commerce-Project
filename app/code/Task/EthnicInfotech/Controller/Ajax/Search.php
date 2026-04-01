<?php

namespace Task\EthnicInfotech\Controller\Ajax;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\JsonFactory;
use Grid\Ethnic\Model\ResourceModel\Vendor\CollectionFactory;

class Search extends Action
{
    protected $resultJsonFactory;
    protected $collectionFactory;

    public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        CollectionFactory $collectionFactory
    ) {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $keyword = $this->getRequest()->getParam('keyword');

        $collection = $this->collectionFactory->create();

        if ($keyword) {
            $collection->addFieldToFilter(
                ['name', 'email', 'phone'],
                [
                    ['like' => "%$keyword%"],
                    ['like' => "%$keyword%"],
                    ['like' => "%$keyword%"]
                ]
            );
        }

        $data = [];

        foreach ($collection as $item) {
            $data[] = [
                'id' => $item->getId(),
                'name' => $item->getName(),
                'email' => $item->getEmail(),
                'phone' => $item->getPhone()
            ];
        }

        return $this->resultJsonFactory->create()->setData([
            'success' => true,
            'data' => $data
        ]);
    }
}


?>