<?php

namespace Custom\Command\Console;

use Magento\Framework\Console\Cli;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Grid\Ethnic\Model\VendorFactory;

class PassByArgument extends Command
{
    protected $gridFactory;

    public function __construct(
        VendorFactory $gridFactory
    ) {
        $this->gridFactory = $gridFactory;
        parent::__construct();
    }

    protected function configure()
    {
        $this->setName('ethnic:infotech:run')
             ->setDescription('Insert vendor data into vendor_registration table')
             ->addArgument('name', InputArgument::REQUIRED, 'Vendor Name')
             ->addArgument('email', InputArgument::REQUIRED, 'Vendor Email')
             ->addArgument('phone', InputArgument::REQUIRED, 'Vendor Phone');

        parent::configure();
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        try {
            $name  = $input->getArgument('name');
            $email = $input->getArgument('email');
            $phone = $input->getArgument('phone');

            $data = [
                'name'  => $name,
                'email' => $email,
                'phone' => $phone
            ];

            $vendor = $this->gridFactory->create();
            $vendor->setData($data);
            $vendor->save();

            $output->writeln('<info>Vendor data inserted successfully!</info>');
            return Cli::RETURN_SUCCESS;

        } catch (\Exception $e) {
            $output->writeln('<error>'.$e->getMessage().'</error>');
            return Cli::RETURN_FAILURE;
        }
    }
}


?>