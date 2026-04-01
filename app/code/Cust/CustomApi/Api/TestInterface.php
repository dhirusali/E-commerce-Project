<?php
namespace Cust\CustomApi\Api;

interface TestInterface
{
    /**
     * Get test message
     *
     * @return string
     */
    public function getMessage();

    /**
     * Save vendor data
     *
     * @param mixed $data
     * @return array
     */
    public function saveVendor($data);
}


?>