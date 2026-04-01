<?php

namespace Custom\Command\Console;

use Magento\Framework\Console\Cli;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\App\ResourceConnection;
use Grid\Ethnic\Model\VendorFactory;

class CustomCommand extends Command
{

     protected $resource;
     var $gridFactory;

    public function __construct(ResourceConnection $resource, VendorFactory $gridFactory)
    {
        $this->resource = $resource;
        $this->gridFactory = $gridFactory;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('ethnic:infotech:run')
             ->setDescription('Insert Static Data into Vendor_Registration Table');
        parent::configure();
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {

         $data = [
                'name' => 'Gyle',
                'email' => 'gyle123@gmail.com',
                'phone' => '9585145652'
            ];
        
            $rowData = $this->gridFactory->create();
            $rowData->setData($data);
            $rowData->save();


         try {
            $output->writeln('<info>Vendor Data inserted successfully!</info>');
        } catch (\Exception $e) {
            $output->writeln('<error>'.$e->getMessage().'</error>');
            return Cli::RETURN_FAILURE;
        }
        return Cli::RETURN_SUCCESS;
    }
} 


?>


 
