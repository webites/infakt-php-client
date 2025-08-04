<?php

namespace Webites\Infakt\Request\Invoice;

use Webites\Infakt\Client\InfaktClient;
use Webites\Infakt\Entity\Invoice;
use Webites\Infakt\Request\AbstractRequest;
use Webites\Infakt\Response\Invoice\CreatedInvoiceDTO;

class CreateInvoiceRequest extends AbstractRequest
{
    protected string $endpoint = 'async/invoices.json';
    protected const METHOD = 'POST';

    public function __construct(
        protected Invoice $invoice,
        protected InfaktClient $client
    ) {}

    public function prepare()
    {
        $this->body = ['invoice' => $this->invoice];
    }

    public function return( array|\StdClass|null $data): CreatedInvoiceDTO
    {
        if (isset($data->invoice_task_reference_number)) {
            return new CreatedInvoiceDTO(
                $data->invoice_task_reference_number,
                $data->processing_description ?? '',
                $data->processing_code ?? 100
            );
        }

        return new CreatedInvoiceDTO('', '', 100);
    }
}
