<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Suppliers;

use Shoptet\Api\Sdk\Php\Endpoint\Patch;
use Shoptet\Api\Sdk\Php\Endpoint\Suppliers\UpdateSupplierRequest\UpdateSupplierRequest;
use Shoptet\Api\Sdk\Php\Endpoint\Suppliers\UpdateSupplierResponse\UpdateSupplierResponse;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/Suppliers/updatesupplier
 *
 * @method UpdateSupplier setBody(null|array<string, mixed>|UpdateSupplierRequest $entity)
 * @method null|UpdateSupplierRequest getBody()
 */
class UpdateSupplier extends Patch
{
    protected array $supportedPathParams = ['guid' => true];
    protected array $supportedQueryParams = ['language' => false];

    public function getRequestEntityClass(): string
    {
        return UpdateSupplierRequest::class;
    }

    public function getResponseEntityClass(): string
    {
        return UpdateSupplierResponse::class;
    }

    public function getEndpoint(): string
    {
        return '/api/suppliers/{guid}';
    }
}
