<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\EET;

use Shoptet\Api\Sdk\Php\Endpoint\EET\RegisterEetRecordForDocumentRequest\RegisterEetRecordForDocumentRequest;
use Shoptet\Api\Sdk\Php\Endpoint\EET\RegisterEetRecordForDocumentResponse\RegisterEetRecordForDocumentResponse;
use Shoptet\Api\Sdk\Php\Endpoint\Post;

/**
 * @see https://api.docs.shoptet.com/shoptet-api/openapi/EET/registereetrecordfordocument
 *
 * @method RegisterEetRecordForDocument setBody(null|array<string, mixed>|RegisterEetRecordForDocumentRequest $entity)
 * @method null|RegisterEetRecordForDocumentRequest getBody()
 */
class RegisterEetRecordForDocument extends Post
{
    protected array $supportedPathParams = ['documentType' => true, 'code' => true];
    protected array $supportedQueryParams = ['language' => false];

    public function getRequestEntityClass(): string
    {
        return RegisterEetRecordForDocumentRequest::class;
    }

    public function getResponseEntityClass(): string
    {
        return RegisterEetRecordForDocumentResponse::class;
    }

    public function getEndpoint(): string
    {
        return '/api/eet/records/{documentType}/{code}';
    }
}
