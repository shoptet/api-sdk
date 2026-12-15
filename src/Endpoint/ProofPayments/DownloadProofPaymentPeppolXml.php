<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\ProofPayments;

use Shoptet\Api\Sdk\Php\Endpoint\Get;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/Proof-payments/downloadproofpaymentpeppolxml
 *
 * @method DownloadProofPaymentPeppolXml setBody(null $entity)
 * @method null getBody()
 */
class DownloadProofPaymentPeppolXml extends Get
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
        return '/api/proof-payments/{code}/peppol-xml';
    }
}
