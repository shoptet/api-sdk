<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Peppol;

use Shoptet\Api\Sdk\Php\Endpoint\PageableGet;
use Shoptet\Api\Sdk\Php\Endpoint\Peppol\GetListOfPeppolDocumentsResponse\GetListOfPeppolDocumentsResponse;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/Peppol/getlistofpeppoldocuments
 *
 * @method GetListOfPeppolDocuments setBody(null $entity)
 * @method null getBody()
 */
class GetListOfPeppolDocuments extends PageableGet
{
    protected array $supportedPathParams = [];

    protected array $supportedQueryParams = [
        'language' => false,
        'page' => false,
        'itemsPerPage' => false,
        'changedFrom' => false,
        'changedTo' => false,
        'states' => false,
        'documentType' => false,
        'code' => false,
    ];

    public function getRequestEntityClass(): null
    {
        return null;
    }

    public function getResponseEntityClass(): string
    {
        return GetListOfPeppolDocumentsResponse::class;
    }

    public function getEndpoint(): string
    {
        return '/api/peppol/documents';
    }
}
