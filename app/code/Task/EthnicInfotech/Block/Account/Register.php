<?php

namespace Task\EthnicInfotech\Block\Account;

use Magento\Framework\View\Element\Template;
use Grid\Ethnic\Model\ResourceModel\Vendor\CollectionFactory;

class Register extends Template
{
    protected $collectionFactory;

    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        array $data = []
    ) {
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    public function getVendorCollection()
{
    if (!$this->hasData('vendor_collection')) {

        $collection = $this->collectionFactory->create();

        // Sorting
        $sort = $this->getRequest()->getParam('sort');
        $direction = $this->getRequest()->getParam('direction') ?: 'ASC';

        if ($sort) {
            $collection->setOrder($sort, $direction);
        } else {
            $collection->setOrder('entity_id', 'ASC'); // default sort
        }

        // Pagination
        $page = $this->getRequest()->getParam('p') ?: 1;
        $pageSize = 10;

        $collection->setPageSize($pageSize);
        $collection->setCurPage($page);

        $this->setData('vendor_collection', $collection);
    }

    return $this->getData('vendor_collection');
}


    protected function _prepareLayout()
    {
        parent::_prepareLayout();

        if ($this->getVendorCollection()) {

            $pager = $this->getLayout()->getBlock('vendor.pager');
            if ($pager) {
                $pager->setCollection($this->getVendorCollection());
            }

            $this->getVendorCollection()->load();
        }

        return $this;
    }
}


?>