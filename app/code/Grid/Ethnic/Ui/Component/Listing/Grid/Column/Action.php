<?php
// namespace Grid\Ethnic\Ui\Component\Listing\Grid\Column;

// use Magento\Ui\Component\Listing\Columns\Column;
// use Magento\Framework\UrlInterface;

// class Action extends Column
// {
//     const ROW_EDIT_URL = 'vendor_registration/index/addrow';

//     protected $urlBuilder;

//     public function __construct(
//         UrlInterface $urlBuilder,
//         \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
//         \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
//         array $components = [],
//         array $data = []
//     ) {
//         $this->urlBuilder = $urlBuilder;
//         parent::__construct($context, $uiComponentFactory, $components, $data);
//     }

//     public function prepareDataSource(array $dataSource)
//     {
//         if (isset($dataSource['data']['items'])) {
//             foreach ($dataSource['data']['items'] as &$item) {
//                 if (isset($item['entity_id'])) {
//                     $item[$this->getData('name')]['edit'] = [
//                         'href' => $this->urlBuilder->getUrl(
//                             self::ROW_EDIT_URL,
//                             ['entity_id' => $item['entity_id']]
//                         ),
//                         'label' => __('Edit'),
//                         'hidden' => false
//                     ];
//                 }
//             }
//         }
//         return $dataSource;
//     }
// }




namespace Grid\Ethnic\Ui\Component\Listing\Grid\Column;

use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Framework\UrlInterface;

class Action extends Column
{
    const ROW_EDIT_URL = 'vendor_registration/index/addrow';
    const ROW_DELETE_URL = 'vendor_registration/index/delete'; // Add this line for the delete URL

    protected $urlBuilder;

    public function __construct(
        UrlInterface $urlBuilder,
        \Magento\Framework\View\Element\UiComponent\ContextInterface $context,
        \Magento\Framework\View\Element\UiComponentFactory $uiComponentFactory,
        array $components = [],
        array $data = []
    ) {
        $this->urlBuilder = $urlBuilder;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['entity_id'])) {
                    // Add Edit Action
                    $item[$this->getData('name')]['edit'] = [
                        'href' => $this->urlBuilder->getUrl(
                            self::ROW_EDIT_URL,
                            ['entity_id' => $item['entity_id']]
                        ),
                        'label' => __('Edit'),
                        'hidden' => false
                    ];

                    // Add Delete Action
                    $item[$this->getData('name')]['delete'] = [
                        'href' => $this->urlBuilder->getUrl(
                            self::ROW_DELETE_URL,
                            ['entity_id' => $item['entity_id']]
                        ),
                        'label' => __('Delete'),
                        'confirm' => [
                            'title' => __('Are you sure?'),
                            'message' => __('Are you sure you want to delete this record?')
                        ],
                        'hidden' => false
                    ];
                }
            }
        }
        return $dataSource;
    }
}



?>