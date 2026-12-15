<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Suppliers;

use Shoptet\Api\Sdk\Php\Endpoint\Delete;
use Shoptet\Api\Sdk\Php\Endpoint\Suppliers\DeleteSupplierResponse\DeleteSupplierResponse;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/Suppliers/deletesupplier
 *
 * @method DeleteSupplier setBody(null $entity)
 * @method null getBody()
 */
class DeleteSupplier extends Delete
{
    protected array $supportedPathParams = ['guid' => true];
    protected array $supportedQueryParams = ['language' => false, 'force' => false];

    public function getRequestEntityClass(): null
    {
        return null;
    }

    public function getResponseEntityClass(): string
    {
        return DeleteSupplierResponse::class;
    }

    public function getEndpoint(): string
    {
        return '/api/suppliers/{guid}';
    }
}
