<?php

namespace Webites\Infakt\Request\Invoice;

class SendInvoiceViaEmailRequest extends \Webites\Infakt\Request\AbstractRequest
{
    protected string $endpoint = 'invoices/{id}/deliver_via_email.json';
    protected const METHOD = 'POST';

    public function __construct(
        protected string $infaktInvoiceId,
        protected string $email,
        protected \Webites\Infakt\Client\InfaktClient $client
    ) {}
    public function prepare()
    {
        $this->endpoint = str_replace(
            '{id}',
            $this->infaktInvoiceId,
            $this->endpoint
        );

        $this->body = ['recipient' => $this->email];
    }
}
