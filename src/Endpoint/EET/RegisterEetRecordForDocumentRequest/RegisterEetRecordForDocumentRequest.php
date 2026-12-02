<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\EET\RegisterEetRecordForDocumentRequest;

use Shoptet\Api\Sdk\Php\Component\Entity\EetRecordRegistration;
use Shoptet\Api\Sdk\Php\Component\Entity\Entity;

class RegisterEetRecordForDocumentRequest extends Entity
{
    protected EetRecordRegistration $data;

    public function getData(): EetRecordRegistration
    {
        return $this->data;
    }

    public function setData(EetRecordRegistration $data): static
    {
        $this->data = $data;
        return $this;
    }
}
