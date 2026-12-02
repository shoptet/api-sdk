<?php

namespace Shoptet\Api\Sdk\Php\Component\Entity;

use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeGuidNullable;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypePriceRatio;

class CustomerCreate extends Entity
{
    protected ?string $remark;
    protected ?TypePriceRatio $priceRatio;
    protected ?string $birthDate;
    protected ?bool $disabledOrders;
    protected ?string $customerGroupCode;
    protected ?int $pricelistId;
    protected ?TypeGuidNullable $salesChannelGuid;
    protected ?BillingAddressCustomer $billingAddress;
    protected CustomerAccount $account;

    public function getRemark(): ?string
    {
        return $this->remark;
    }

    public function setRemark(?string $remark): static
    {
        $this->remark = $remark;
        return $this;
    }

    public function getPriceRatio(): ?TypePriceRatio
    {
        return $this->priceRatio;
    }

    public function setPriceRatio(?TypePriceRatio $priceRatio): static
    {
        $this->priceRatio = $priceRatio;
        return $this;
    }

    public function getBirthDate(): ?string
    {
        return $this->birthDate;
    }

    public function setBirthDate(?string $birthDate): static
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getDisabledOrders(): ?bool
    {
        return $this->disabledOrders;
    }

    public function setDisabledOrders(?bool $disabledOrders): static
    {
        $this->disabledOrders = $disabledOrders;
        return $this;
    }

    public function getCustomerGroupCode(): ?string
    {
        return $this->customerGroupCode;
    }

    public function setCustomerGroupCode(?string $customerGroupCode): static
    {
        $this->customerGroupCode = $customerGroupCode;
        return $this;
    }

    public function getPricelistId(): ?int
    {
        return $this->pricelistId;
    }

    public function setPricelistId(?int $pricelistId): static
    {
        $this->pricelistId = $pricelistId;
        return $this;
    }

    public function getSalesChannelGuid(): ?TypeGuidNullable
    {
        return $this->salesChannelGuid;
    }

    public function setSalesChannelGuid(?TypeGuidNullable $salesChannelGuid): static
    {
        $this->salesChannelGuid = $salesChannelGuid;
        return $this;
    }

    public function getBillingAddress(): ?BillingAddressCustomer
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(?BillingAddressCustomer $billingAddress): static
    {
        $this->billingAddress = $billingAddress;
        return $this;
    }

    public function getAccount(): CustomerAccount
    {
        return $this->account;
    }

    public function setAccount(CustomerAccount $account): static
    {
        $this->account = $account;
        return $this;
    }
}
