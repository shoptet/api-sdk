<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Orders;

use Shoptet\Api\Sdk\Php\Endpoint\Orders\GetListOfOrdersResponse\GetListOfOrdersResponse;
use Shoptet\Api\Sdk\Php\Endpoint\PageableGet;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/Orders/getlistoforders
 *
 * @method GetListOfOrders setBody(null $entity)
 * @method null getBody()
 */
class GetListOfOrders extends PageableGet
{
    protected array $supportedPathParams = [];

    protected array $supportedQueryParams = [
        'language' => false,
        'page' => false,
        'itemsPerPage' => false,
        'statusId' => false,
        'statusIds' => false,
        'paid' => false,
        'priceFrom' => false,
        'priceTo' => false,
        'shippingGuid' => false,
        'shippingCompanyCode' => false,
        'paymentMethodGuid' => false,
        'salesChannelGuid' => false,
        'creationTimeFrom' => false,
        'creationTimeTo' => false,
        'codeFrom' => false,
        'codeTo' => false,
        'customerGuid' => false,
        'email' => false,
        'phone' => false,
        'productCode' => false,
        'changeTimeFrom' => false,
        'changeTimeTo' => false,
        'sourceId' => false,
        'orderCodes' => false,
        'sort' => false,
    ];

    public function getRequestEntityClass(): null
    {
        return null;
    }

    public function getResponseEntityClass(): string
    {
        return GetListOfOrdersResponse::class;
    }

    public function getEndpoint(): string
    {
        return '/api/orders';
    }
}
