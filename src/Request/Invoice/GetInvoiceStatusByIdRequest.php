<?php

namespace Webites\Infakt\Request\Invoice;

use Webites\Infakt\Request\AbstractRequest;
use Webites\Infakt\Response\Invoice\CreatedInvoiceDTO;

class GetInvoiceStatusByIdRequest extends AbstractRequest
{
    protected string $endpoint = 'async/invoices/status/{id}.json';
    protected const METHOD = 'GET';

    public function __construct(
        protected string $invoiceId,
        protected \Webites\Infakt\Client\InfaktClient $client
    ) {}

    public function prepare()
    {
        $this->endpoint = str_replace(
            '{id}',
            $this->invoiceId,
            $this->endpoint
        );
    }

    public function return( array|\StdClass|null $data): CreatedInvoiceDTO
    {
        if (isset($data->invoice_task_reference_number)) {
            return new CreatedInvoiceDTO(
                $data->invoice_task_reference_number,
                $data->processing_description ?? '',
                $data->processing_code ?? 100,
                $data->invoice_uuid ?? ''
            );
        }

        return new CreatedInvoiceDTO('', '', 100);
    }
}
