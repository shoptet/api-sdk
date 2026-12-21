<?php

namespace Shoptet\Api\Sdk\Php\Endpoint\Delivery\CreateShipmentRequest\CreateShipmentRequest;

use Shoptet\Api\Sdk\Php\Component\Entity\Entity;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeCurrencyCode;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeGuid;
use Shoptet\Api\Sdk\Php\Endpoint\Delivery\CreateShipmentRequest\CreateShipmentRequest\Data2\Packages;
use Shoptet\Api\Sdk\Php\Endpoint\Delivery\CreateShipmentRequest\CreateShipmentRequest\Data2\Recipient;

class Data2 extends Entity
{
    protected TypeGuid $shippingMethodGuid;
    protected string $referenceId;
    protected ?string $paymentReference;
    protected ?string $language;
    protected ?string $note;
    protected Recipient $recipient;
    protected ?string $pickupPointCode;
    protected ?TypeCurrencyCode $currencyCode;
    protected ?string $cod;
    protected ?string $value;
    protected ?int $addressId;
    protected ?int $bankAccountId;
    protected Packages $packages;

    public function getShippingMethodGuid(): TypeGuid
    {
        return $this->shippingMethodGuid;
    }

    public function setShippingMethodGuid(TypeGuid $shippingMethodGuid): static
    {
        $this->shippingMethodGuid = $shippingMethodGuid;
        return $this;
    }

    public function getReferenceId(): string
    {
        return $this->referenceId;
    }

    public function setReferenceId(string $referenceId): static
    {
        $this->referenceId = $referenceId;
        return $this;
    }

    public function getPaymentReference(): ?string
    {
        return $this->paymentReference;
    }

    public function setPaymentReference(?string $paymentReference): static
    {
        $this->paymentReference = $paymentReference;
        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): static
    {
        $this->language = $language;
        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): static
    {
        $this->note = $note;
        return $this;
    }

    public function getRecipient(): Recipient
    {
        return $this->recipient;
    }

    public function setRecipient(Recipient $recipient): static
    {
        $this->recipient = $recipient;
        return $this;
    }

    public function getPickupPointCode(): ?string
    {
        return $this->pickupPointCode;
    }

    public function setPickupPointCode(?string $pickupPointCode): static
    {
        $this->pickupPointCode = $pickupPointCode;
        return $this;
    }

    public function getCurrencyCode(): ?TypeCurrencyCode
    {
        return $this->currencyCode;
    }

    public function setCurrencyCode(?TypeCurrencyCode $currencyCode): static
    {
        $this->currencyCode = $currencyCode;
        return $this;
    }

    public function getCod(): ?string
    {
        return $this->cod;
    }

    public function setCod(?string $cod): static
    {
        $this->cod = $cod;
        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function getAddressId(): ?int
    {
        return $this->addressId;
    }

    public function setAddressId(?int $addressId): static
    {
        $this->addressId = $addressId;
        return $this;
    }

    public function getBankAccountId(): ?int
    {
        return $this->bankAccountId;
    }

    public function setBankAccountId(?int $bankAccountId): static
    {
        $this->bankAccountId = $bankAccountId;
        return $this;
    }

    public function getPackages(): Packages
    {
        return $this->packages;
    }

    public function setPackages(Packages $packages): static
    {
        $this->packages = $packages;
        return $this;
    }
}
