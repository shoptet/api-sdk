<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\CreditNotes;

use Shoptet\Api\Sdk\Php\Endpoint\Get;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/Credit-notes/downloadcreditnotepeppolxml
 *
 * @method DownloadCreditNotePeppolXml setBody(null $entity)
 * @method null getBody()
 */
class DownloadCreditNotePeppolXml extends Get
{
    protected array $supportedPathParams = ['code' => true];
    protected array $supportedQueryParams = ['language' => false];

    public function getRequestEntityClass(): null
    {
        return null;
    }

    public function getResponseEntityClass(): null
    {
        return null;
    }

    public function getEndpoint(): string
    {
        return '/api/credit-notes/{code}/peppol-xml';
    }
}
