<?php

namespace Shoptet\Api\Sdk\Php\Component\ValueObject;

use Shoptet\Api\Sdk\Php\Exception\InvalidArgumentException;

readonly class TypeProductGuid implements ValueObjectInterface
{
    public function __construct(
        public string $typeProductGuid,
    ) {
        if (!preg_match('/^([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}|[0-9a-f]{32})$/', $this->typeProductGuid)) {
            throw new InvalidArgumentException(sprintf('Invalid %s "%s".', 'typeProductGuid', $this->typeProductGuid));
        }
    }

    public function equals(self $typeProductGuid): bool
    {
        return $typeProductGuid->typeProductGuid === $this->typeProductGuid;
    }

    public function __toString(): string
    {
        return (string) $this->typeProductGuid;
    }

    public function jsonSerialize(): string
    {
        return $this->__toString();
    }
}
