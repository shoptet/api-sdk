<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\EET\RegisterEetRecordForDocumentResponse\RegisterEetRecordForDocumentResponse;

use Shoptet\Api\Sdk\Php\Component\Entity\Entity;

class Data extends Entity
{
    protected int $recordId;

    public function getRecordId(): int
    {
        return $this->recordId;
    }

    public function setRecordId(int $recordId): static
    {
        $this->recordId = $recordId;
        return $this;
    }
}
