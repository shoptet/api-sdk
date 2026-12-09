<?php

namespace Shoptet\Api\Sdk\Php\Component\Entity;

class PeppolFinding extends Entity
{
    protected string $rule;
    protected string $field;
    protected string $message;
    protected bool $isBlocking;

    public function getRule(): string
    {
        return $this->rule;
    }

    public function setRule(string $rule): static
    {
        $this->rule = $rule;
        return $this;
    }

    public function getField(): string
    {
        return $this->field;
    }

    public function setField(string $field): static
    {
        $this->field = $field;
        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;
        return $this;
    }

    public function isIsBlocking(): bool
    {
        return $this->isBlocking;
    }

    public function setIsBlocking(bool $isBlocking): static
    {
        $this->isBlocking = $isBlocking;
        return $this;
    }
}
