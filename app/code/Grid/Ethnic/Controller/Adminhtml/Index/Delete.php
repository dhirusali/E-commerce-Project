<?php
namespace Grid\Ethnic\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Grid\Ethnic\Model\GridFactory;

class Delete extends Action
{
    protected $gridFactory;

    public function __construct(
        Action\Context $context,
        GridFactory $gridFactory
    ) {
        parent::__construct($context);
        $this->gridFactory = $gridFactory;
    }

    public function execute()
    {
        $rowId = (int) $this->getRequest()->getParam('entity_id');

        if ($rowId) {
            $model = $this->gridFactory->create()->load($rowId);

            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This record no longer exists.'));
                return $this->_redirect('*/*/index');
            }

            try {
                // Perform deletion
                $model->delete();
                $this->messageManager->addSuccessMessage(__('The record has been deleted.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while deleting the record.'));
            }
        }

        // Redirect back to the grid after delete operation
        return $this->_redirect('*/*/index');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Grid_Ethnic::delete_row');
    }
}


?>