<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\DiscountCoupons\UpdateDiscountCouponsTemplateProductsResponse\UpdateDiscountCouponsTemplateProductsResponse\Data\Products;

use Shoptet\Api\Sdk\Php\Component\Entity\Entity;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeProductGuid;

class Item extends Entity
{
    protected TypeProductGuid $guid;
    protected string $name;

    public function getGuid(): TypeProductGuid
    {
        return $this->guid;
    }

    public function setGuid(TypeProductGuid $guid): static
    {
        $this->guid = $guid;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }
}
