<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Peppol\GetListOfPeppolDocumentsResponse\GetListOfPeppolDocumentsResponse;

use Shoptet\Api\Sdk\Php\Component\Entity\Entity;
use Shoptet\Api\Sdk\Php\Component\Entity\Paginator;
use Shoptet\Api\Sdk\Php\Endpoint\Peppol\GetListOfPeppolDocumentsResponse\GetListOfPeppolDocumentsResponse\Data\Documents;

class Data extends Entity
{
    protected Documents $documents;
    protected Paginator $paginator;

    public function getDocuments(): Documents
    {
        return $this->documents;
    }

    public function setDocuments(Documents $documents): static
    {
        $this->documents = $documents;
        return $this;
    }

    public function getPaginator(): Paginator
    {
        return $this->paginator;
    }

    public function setPaginator(Paginator $paginator): static
    {
        $this->paginator = $paginator;
        return $this;
    }
}
