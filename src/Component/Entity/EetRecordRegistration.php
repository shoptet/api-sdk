<?php

namespace Shoptet\Api\Sdk\Php\Component\Entity;

use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeDateTime;

class EetRecordRegistration extends Entity
{
    protected TypeDateTime $receiptedAt;
    protected int $evidenceUnitId;
    protected string $deviceId;

    public function getReceiptedAt(): TypeDateTime
    {
        return $this->receiptedAt;
    }

    public function setReceiptedAt(TypeDateTime $receiptedAt): static
    {
        $this->receiptedAt = $receiptedAt;
        return $this;
    }

    public function getEvidenceUnitId(): int
    {
        return $this->evidenceUnitId;
    }

    public function setEvidenceUnitId(int $evidenceUnitId): static
    {
        $this->evidenceUnitId = $evidenceUnitId;
        return $this;
    }

    public function getDeviceId(): string
    {
        return $this->deviceId;
    }

    public function setDeviceId(string $deviceId): static
    {
        $this->deviceId = $deviceId;
        return $this;
    }
}
