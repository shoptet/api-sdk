<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\DiscountCoupons\UpdateDiscountCouponsTemplateProductsRequest\UpdateDiscountCouponsTemplateProductsRequest\Data;

use Shoptet\Api\Sdk\Php\Component\Entity\EntityCollection;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeProductGuid;

/**
 * @extends EntityCollection<TypeProductGuid>
 * @property TypeProductGuid[] $data
 * @method TypeProductGuid[] toArray()
 * @method void set(int $key, TypeProductGuid $item)
 * @method null|TypeProductGuid get(int $key)
 * @method void add(TypeProductGuid $item)
 * @method null|TypeProductGuid remove(int $key)
 * @method bool removeItem(TypeProductGuid $item, bool $strict = true)
 * @method bool contains(TypeProductGuid $item, bool $strict = true)
 * @method null|TypeProductGuid offsetGet(int $offset)
 * @method void offsetSet(int $offset, TypeProductGuid $value)
 */
class ProductGuids extends EntityCollection
{
    /**
     * @param mixed $data
     * @return class-string<TypeProductGuid>
     */
    public function getItemType(mixed $data): string
    {
        return 'Shoptet\Api\Sdk\Php\Component\ValueObject\TypeProductGuid';
    }
}
