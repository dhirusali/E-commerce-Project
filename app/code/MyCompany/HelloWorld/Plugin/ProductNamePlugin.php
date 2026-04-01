<?php
namespace MyCompany\HelloWorld\Plugin;

use Magento\Catalog\Model\Product;

class ProductNamePlugin
{
    const PREFIX = 'Infotech ';

    /**
     * Before save plugin
     */
    public function beforeSave(Product $subject)
    {
        $name = $subject->getName();

        // Avoid duplicate prefix
        if ($name && strpos($name, self::PREFIX) !== 0) {
            $subject->setName(self::PREFIX . $name);
        }
    }
}
