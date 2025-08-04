<?php

namespace Webites\Infakt\Response\Invoice;

class CreatedInvoiceDTO
{
    public string $transactionId;
    public string $description = '';
    public int $processingStatus = 100;
    public string $invoiceId = '';

    public function __construct(
        string $transactionId,
        string $description = '',
        int $processingStatus = 100,
        string $invoiceId = ''
    ) {
        $this->transactionId = $transactionId;
        $this->description = $description;
        $this->processingStatus = $processingStatus;
        $this->invoiceId = $invoiceId;
    }
}
