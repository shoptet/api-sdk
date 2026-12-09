<?php

namespace Shoptet\Api\Sdk\Php\Component\Entity;

use Shoptet\Api\Sdk\Php\Component\Entity\Invoice\Items;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeConstSymbolNullable;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeDateNullable;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeDateTimeNullable;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeSpecSymbolNullable;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeVarSymbol;
use Shoptet\Api\Sdk\Php\Component\ValueObject\TypeWeightUnlimited;

class Invoice extends Entity
{
    protected string $code;
    protected bool $isValid;
    protected ProformaInvoiceCodes $proformaInvoiceCodes;
    protected ?string $orderCode;
    protected ?string $internalOrderNumber;
    protected TypeDateTimeNullable $creationTime;
    protected TypeDateTimeNullable $changeTime;
    protected TypeDateNullable $dueDate;
    protected TypeDateNullable $taxDate;
    protected TypeVarSymbol $varSymbol;
    protected TypeConstSymbolNullable $constSymbol;
    protected TypeSpecSymbolNullable $specSymbol;
    protected TypeWeightUnlimited $weight;
    protected TypeWeightUnlimited $completePackageWeight;
    protected ?BillingMethod $billingMethod;
    protected BillingAddressWithPeppolId $billingAddress;
    protected ?Address $deliveryAddress;
    protected bool $addressesEqual;
    protected Price $price;
    protected DocumentCustomer $customer;
    protected Eshop $eshop;
    protected Items $items;
    protected ?string $documentRemark;
    protected bool $vatPayer;
    protected ?string $vatMode;
    protected ProofPaymentsForInvoice $proofPayments;
    protected ?bool $paid;
    protected ?PeppolDocumentStatus $peppol;

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;
        return $this;
    }

    public function isIsValid(): bool
    {
        return $this->isValid;
    }

    public function setIsValid(bool $isValid): static
    {
        $this->isValid = $isValid;
        return $this;
    }

    public function getProformaInvoiceCodes(): ProformaInvoiceCodes
    {
        return $this->proformaInvoiceCodes;
    }

    public function setProformaInvoiceCodes(ProformaInvoiceCodes $proformaInvoiceCodes): static
    {
        $this->proformaInvoiceCodes = $proformaInvoiceCodes;
        return $this;
    }

    public function getOrderCode(): ?string
    {
        return $this->orderCode;
    }

    public function setOrderCode(?string $orderCode): static
    {
        $this->orderCode = $orderCode;
        return $this;
    }

    public function getInternalOrderNumber(): ?string
    {
        return $this->internalOrderNumber;
    }

    public function setInternalOrderNumber(?string $internalOrderNumber): static
    {
        $this->internalOrderNumber = $internalOrderNumber;
        return $this;
    }

    public function getCreationTime(): TypeDateTimeNullable
    {
        return $this->creationTime;
    }

    public function setCreationTime(TypeDateTimeNullable $creationTime): static
    {
        $this->creationTime = $creationTime;
        return $this;
    }

    public function getChangeTime(): TypeDateTimeNullable
    {
        return $this->changeTime;
    }

    public function setChangeTime(TypeDateTimeNullable $changeTime): static
    {
        $this->changeTime = $changeTime;
        return $this;
    }

    public function getDueDate(): TypeDateNullable
    {
        return $this->dueDate;
    }

    public function setDueDate(TypeDateNullable $dueDate): static
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    public function getTaxDate(): TypeDateNullable
    {
        return $this->taxDate;
    }

    public function setTaxDate(TypeDateNullable $taxDate): static
    {
        $this->taxDate = $taxDate;
        return $this;
    }

    public function getVarSymbol(): TypeVarSymbol
    {
        return $this->varSymbol;
    }

    public function setVarSymbol(TypeVarSymbol $varSymbol): static
    {
        $this->varSymbol = $varSymbol;
        return $this;
    }

    public function getConstSymbol(): TypeConstSymbolNullable
    {
        return $this->constSymbol;
    }

    public function setConstSymbol(TypeConstSymbolNullable $constSymbol): static
    {
        $this->constSymbol = $constSymbol;
        return $this;
    }

    public function getSpecSymbol(): TypeSpecSymbolNullable
    {
        return $this->specSymbol;
    }

    public function setSpecSymbol(TypeSpecSymbolNullable $specSymbol): static
    {
        $this->specSymbol = $specSymbol;
        return $this;
    }

    public function getWeight(): TypeWeightUnlimited
    {
        return $this->weight;
    }

    public function setWeight(TypeWeightUnlimited $weight): static
    {
        $this->weight = $weight;
        return $this;
    }

    public function getCompletePackageWeight(): TypeWeightUnlimited
    {
        return $this->completePackageWeight;
    }

    public function setCompletePackageWeight(TypeWeightUnlimited $completePackageWeight): static
    {
        $this->completePackageWeight = $completePackageWeight;
        return $this;
    }

    public function getBillingMethod(): ?BillingMethod
    {
        return $this->billingMethod;
    }

    public function setBillingMethod(?BillingMethod $billingMethod): static
    {
        $this->billingMethod = $billingMethod;
        return $this;
    }

    public function getBillingAddress(): BillingAddressWithPeppolId
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(BillingAddressWithPeppolId $billingAddress): static
    {
        $this->billingAddress = $billingAddress;
        return $this;
    }

    public function getDeliveryAddress(): ?Address
    {
        return $this->deliveryAddress;
    }

    public function setDeliveryAddress(?Address $deliveryAddress): static
    {
        $this->deliveryAddress = $deliveryAddress;
        return $this;
    }

    public function isAddressesEqual(): bool
    {
        return $this->addressesEqual;
    }

    public function setAddressesEqual(bool $addressesEqual): static
    {
        $this->addressesEqual = $addressesEqual;
        return $this;
    }

    public function getPrice(): Price
    {
        return $this->price;
    }

    public function setPrice(Price $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function getCustomer(): DocumentCustomer
    {
        return $this->customer;
    }

    public function setCustomer(DocumentCustomer $customer): static
    {
        $this->customer = $customer;
        return $this;
    }

    public function getEshop(): Eshop
    {
        return $this->eshop;
    }

    public function setEshop(Eshop $eshop): static
    {
        $this->eshop = $eshop;
        return $this;
    }

    public function getItems(): Items
    {
        return $this->items;
    }

    public function setItems(Items $items): static
    {
        $this->items = $items;
        return $this;
    }

    public function getDocumentRemark(): ?string
    {
        return $this->documentRemark;
    }

    public function setDocumentRemark(?string $documentRemark): static
    {
        $this->documentRemark = $documentRemark;
        return $this;
    }

    public function isVatPayer(): bool
    {
        return $this->vatPayer;
    }

    public function setVatPayer(bool $vatPayer): static
    {
        $this->vatPayer = $vatPayer;
        return $this;
    }

    public function getVatMode(): ?string
    {
        return $this->vatMode;
    }

    public function setVatMode(?string $vatMode): static
    {
        $this->vatMode = $vatMode;
        return $this;
    }

    public function getProofPayments(): ProofPaymentsForInvoice
    {
        return $this->proofPayments;
    }

    public function setProofPayments(ProofPaymentsForInvoice $proofPayments): static
    {
        $this->proofPayments = $proofPayments;
        return $this;
    }

    public function getPaid(): ?bool
    {
        return $this->paid;
    }

    public function setPaid(?bool $paid): static
    {
        $this->paid = $paid;
        return $this;
    }

    public function getPeppol(): ?PeppolDocumentStatus
    {
        return $this->peppol;
    }

    public function setPeppol(?PeppolDocumentStatus $peppol): static
    {
        $this->peppol = $peppol;
        return $this;
    }
}
