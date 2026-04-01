<?php

namespace Grid\Ethnic\Api\Data;

interface GridInterface
{
    const ENTITY_ID = 'entity_id';
    const NAME      = 'name';
    const EMAIL     = 'email';
    const PHONE     = 'phone';

    public function getEntityId();
    public function setEntityId($entityId);

    public function getName();
    public function setName($name);

    public function getEmail();
    public function setEmail($email);

    public function getPhone();
    public function setPhone($phone);
}


?>