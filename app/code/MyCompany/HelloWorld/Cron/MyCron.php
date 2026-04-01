<?php


namespace MyCompany\HelloWorld\Cron;

use Magento\Framework\App\ResourceConnection;
use Grid\Ethnic\Model\VendorFactory;

class MyCron
{

    protected $resource;
    var $gridFactory;

    public function __construct(ResourceConnection $resource, VendorFactory $gridFactory)
    {
        $this->resource = $resource;
        $this->gridFactory = $gridFactory;
        
    }

    public function execute()
    {
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/mycron.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);

        $logger->info('Cron Started');

        try{
            $data = [
                'name' => 'Hosein',
                'email' => 'hosein123@gmail.com',
                'phone' => '9787125641'
            ];
            $rowData = $this->gridFactory->create();
            $rowData->setData($data);
            $rowData->save();

            $logger->info('Data inserted successfully: ' . json_encode($data));
        } 
        catch (\Exception $e) {
            $logger->err('Error inserting data: ' . $e->getMessage());
        }

        $logger->info('Cron finished');
    }       
}


?>