<?php

namespace Shoptet\Api\Sdk\Php\Component\Entity\PeppolDocumentStatus;

use Shoptet\Api\Sdk\Php\Component\Entity\EntityCollection;
use Shoptet\Api\Sdk\Php\Component\Entity\PeppolFinding;

/**
 * @extends EntityCollection<PeppolFinding>
 * @property PeppolFinding[] $data
 * @method PeppolFinding[] toArray()
 * @method void set(int $key, PeppolFinding $item)
 * @method null|PeppolFinding get(int $key)
 * @method void add(PeppolFinding $item)
 * @method null|PeppolFinding remove(int $key)
 * @method bool removeItem(PeppolFinding $item, bool $strict = true)
 * @method bool contains(PeppolFinding $item, bool $strict = true)
 * @method null|PeppolFinding offsetGet(int $offset)
 * @method void offsetSet(int $offset, PeppolFinding $value)
 */
class Findings extends EntityCollection
{
    /**
     * @param mixed $data
     * @return class-string<PeppolFinding>
     */
    public function getItemType(mixed $data): string
    {
        return 'Shoptet\Api\Sdk\Php\Component\Entity\PeppolFinding';
    }
}
