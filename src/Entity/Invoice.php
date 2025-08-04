<?php

namespace Webites\Infakt\Entity;

use Webites\Infakt\DTO\Service\InvoiceService;

class Invoice
{
    public string $currency = 'PLN';

    /*
     * @var string
     * Types: vat, proforma
     */
    public string $kind = 'vat';


    /**
     * @param string $payment_method
     * @var string
     * Types: transfer, cash, card, barter, check, bill_of_sale, delivery, compensation, accredited, paypal, instalment_sale, payu, tpay, przelewy24, dotpay, other
     */
    public string $payment_method = 'cash';

    public ?string $client_id = null;

    public ?string $client_company_name = null;
    public ?string $client_first_name = null;
    public ?string $client_last_name = null;
    public ?string $client_tax_code = null;

    /** @var InvoiceService[]  */
    public array $services = [];

    public ?string $vat_exemption_reason = null;
    public ?string $clean_client_nip = null;
    public ?string $bank_name = null;
    public ?string $bank_account = null;

    public function __construct(
        string $currency = 'PLN',
        string $kind = 'vat',
        string $payment_method = 'cash',
        ?string $client_id = null,
        ?string $client_company_name = null,
        ?string $client_first_name = null,
        ?string $client_last_name = null,
        ?string $client_tax_code = null,

        /** @var $services InvoiceService[] */
        array $services = [],
        ?string $vat_exemption_reason = null,
        ?string $clean_client_nip = null,
        ?string $bank_name = null,
        ?string $bank_account = null
    ) {
        $this->currency = $currency;
        $this->kind = $kind;
        $this->payment_method = $payment_method;
        $this->client_id = $client_id;
        $this->client_company_name = $client_company_name;
        $this->client_first_name = $client_first_name;
        $this->client_last_name = $client_last_name;
        $this->client_tax_code = $client_tax_code;
        $this->services = $services;
        $this->vat_exemption_reason = $vat_exemption_reason;
        $this->clean_client_nip = $clean_client_nip;
        $this->bank_name = $bank_name;
        $this->bank_account = $bank_account;

        if (!$client_id && !$client_company_name && !$client_first_name && !$client_last_name) {
            throw new \InvalidArgumentException('At least one client identifier must be provided.', 400);
        }
    }

    /**
     * @return string
     */
    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * @param string $currency
     */
    public function setCurrency(string $currency): void
    {
        $this->currency = $currency;
    }

    /**
     * @return string
     */
    public function getKind(): string
    {
        return $this->kind;
    }

    /**
     * @param string $kind
     */
    public function setKind(string $kind): void
    {
        $this->kind = $kind;
    }

    /**
     * @return string
     */
    public function getPaymentMethod(): string
    {
        return $this->payment_method;
    }

    /**
     * @param string $payment_method
     */
    public function setPaymentMethod(string $payment_method): void
    {
        $this->payment_method = $payment_method;
    }

    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->client_id;
    }

    /**
     * @param string|null $client_id
     */
    public function setClientId(?string $client_id): void
    {
        $this->client_id = $client_id;
    }

    /**
     * @return string|null
     */
    public function getClientCompanyName(): ?string
    {
        return $this->client_company_name;
    }

    /**
     * @param string|null $client_company_name
     */
    public function setClientCompanyName(?string $client_company_name): void
    {
        $this->client_company_name = $client_company_name;
    }

    /**
     * @return string|null
     */
    public function getClientFirstName(): ?string
    {
        return $this->client_first_name;
    }

    /**
     * @param string|null $client_first_name
     */
    public function setClientFirstName(?string $client_first_name): void
    {
        $this->client_first_name = $client_first_name;
    }

    /**
     * @return string|null
     */
    public function getClientLastName(): ?string
    {
        return $this->client_last_name;
    }

    /**
     * @param string|null $client_last_name
     */
    public function setClientLastName(?string $client_last_name): void
    {
        $this->client_last_name = $client_last_name;
    }

    /**
     * @return string|null
     */
    public function getClientTaxCode(): ?string
    {
        return $this->client_tax_code;
    }

    /**
     * @param string|null $client_tax_code
     */
    public function setClientTaxCode(?string $client_tax_code): void
    {
        $this->client_tax_code = $client_tax_code;
    }

    /**
     * @return array
     */
    public function getServices(): array
    {
        return $this->services;
    }

    /**
     * @param array $services
     */
    public function setServices(array $services): void
    {
        $this->services = $services;
    }

    /**
     * @return string|null
     */
    public function getVatExemptionReason(): ?string
    {
        return $this->vat_exemption_reason;
    }

    /**
     * @param string|null $vat_exemption_reason
     */
    public function setVatExemptionReason(?string $vat_exemption_reason): void
    {
        $this->vat_exemption_reason = $vat_exemption_reason;
    }
}
