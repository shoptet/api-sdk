<?php

namespace Shoptet\Api\Sdk\Php\Component\Entity;

use Shoptet\Api\Sdk\Php\Component\Entity\PeppolDocumentStatus\Findings;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeDateNullable;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeDateTime;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeDateTimeNullable;

class PeppolDocumentStatus extends Entity
{
    protected string $state;
    protected ?string $senderEndpointId;
    protected ?string $receiverEndpointId;
    protected ?string $providerDocumentId;
    protected ?string $messageId;
    protected int $attempts;
    protected TypeDateTimeNullable $sentAt;
    protected TypeDateTimeNullable $deliveredAt;
    protected TypeDateTime $stateChangedAt;
    protected TypeDateNullable $fixBy;
    protected Findings $findings;

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): static
    {
        $this->state = $state;
        return $this;
    }

    public function getSenderEndpointId(): ?string
    {
        return $this->senderEndpointId;
    }

    public function setSenderEndpointId(?string $senderEndpointId): static
    {
        $this->senderEndpointId = $senderEndpointId;
        return $this;
    }

    public function getReceiverEndpointId(): ?string
    {
        return $this->receiverEndpointId;
    }

    public function setReceiverEndpointId(?string $receiverEndpointId): static
    {
        $this->receiverEndpointId = $receiverEndpointId;
        return $this;
    }

    public function getProviderDocumentId(): ?string
    {
        return $this->providerDocumentId;
    }

    public function setProviderDocumentId(?string $providerDocumentId): static
    {
        $this->providerDocumentId = $providerDocumentId;
        return $this;
    }

    public function getMessageId(): ?string
    {
        return $this->messageId;
    }

    public function setMessageId(?string $messageId): static
    {
        $this->messageId = $messageId;
        return $this;
    }

    public function getAttempts(): int
    {
        return $this->attempts;
    }

    public function setAttempts(int $attempts): static
    {
        $this->attempts = $attempts;
        return $this;
    }

    public function getSentAt(): TypeDateTimeNullable
    {
        return $this->sentAt;
    }

    public function setSentAt(TypeDateTimeNullable $sentAt): static
    {
        $this->sentAt = $sentAt;
        return $this;
    }

    public function getDeliveredAt(): TypeDateTimeNullable
    {
        return $this->deliveredAt;
    }

    public function setDeliveredAt(TypeDateTimeNullable $deliveredAt): static
    {
        $this->deliveredAt = $deliveredAt;
        return $this;
    }

    public function getStateChangedAt(): TypeDateTime
    {
        return $this->stateChangedAt;
    }

    public function setStateChangedAt(TypeDateTime $stateChangedAt): static
    {
        $this->stateChangedAt = $stateChangedAt;
        return $this;
    }

    public function getFixBy(): TypeDateNullable
    {
        return $this->fixBy;
    }

    public function setFixBy(TypeDateNullable $fixBy): static
    {
        $this->fixBy = $fixBy;
        return $this;
    }

    public function getFindings(): Findings
    {
        return $this->findings;
    }

    public function setFindings(Findings $findings): static
    {
        $this->findings = $findings;
        return $this;
    }
}
