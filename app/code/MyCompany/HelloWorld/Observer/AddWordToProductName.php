<?php

namespace MyCompany\HelloWorld\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class AddWordToProductName implements ObserverInterface
{
    public function execute(Observer $observer)
    {
        /** @var \Magento\Catalog\Model\Product $product */
        $product = $observer->getEvent()->getProduct();

        if (!$product || !$product->getId()) {
            return;
        }

        $staticWord = 'Ethnic';

        $name = $product->getName();

        // Avoid adding the word multiple times
        if (strpos($name, $staticWord) !== 0) {
            $product->setName($staticWord . ' ' . $name);
        }
    }
}


?>