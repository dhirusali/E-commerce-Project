<?php
namespace Custom\Command\Console\CustomCommand;

/**
 * Interceptor class for @see \Custom\Command\Console\CustomCommand
 */
class Interceptor extends \Custom\Command\Console\CustomCommand implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Framework\App\ResourceConnection $resource, \Grid\Ethnic\Model\VendorFactory $gridFactory)
    {
        $this->___init();
        parent::__construct($resource, $gridFactory);
    }

    /**
     * {@inheritdoc}
     */
    public function run(\Symfony\Component\Console\Input\InputInterface $input, \Symfony\Component\Console\Output\OutputInterface $output): int
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'run');
        return $pluginInfo ? $this->___callPlugins('run', func_get_args(), $pluginInfo) : parent::run($input, $output);
    }
}
