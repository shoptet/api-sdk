<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Peppol\GetListOfPeppolDocumentsResponse\GetListOfPeppolDocumentsResponse\Data\Documents;

use Shoptet\Api\Sdk\Php\Component\Entity\Entity;
use Shoptet\Api\Sdk\Php\Component\Entity\PeppolDocumentStatus;

class Item extends Entity
{
    protected string $documentType;
    protected string $code;
    protected ?string $orderCode;
    protected PeppolDocumentStatus $peppol;

    public function getDocumentType(): string
    {
        return $this->documentType;
    }

    public function setDocumentType(string $documentType): static
    {
        $this->documentType = $documentType;
        return $this;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;
        return $this;
    }

    public function getOrderCode(): ?string
    {
        return $this->orderCode;
    }

    public function setOrderCode(?string $orderCode): static
    {
        $this->orderCode = $orderCode;
        return $this;
    }

    public function getPeppol(): PeppolDocumentStatus
    {
        return $this->peppol;
    }

    public function setPeppol(PeppolDocumentStatus $peppol): static
    {
        $this->peppol = $peppol;
        return $this;
    }
}
