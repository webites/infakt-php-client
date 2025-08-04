<?php

namespace Webites\Infakt\Request;

use GuzzleHttp\Psr7\Request;
use Webites\Infakt\Client\InfaktClient;
use Webites\Infakt\Response\Invoice\CreatedInvoiceDTO;

abstract class AbstractRequest implements RequestInterface
{
    protected string $endpoint = '';
    protected const METHOD = 'GET';
    protected array $body = [];
    protected array $headers = [];
    protected InfaktClient $client;

    abstract public function prepare();

    public function handle()
    {
        $this->prepare();

        if ($this->client->getLogger()) {
            $this->client->getLogger()->info('Sending request', [
                'endpoint' => $this->endpoint,
                'method' => static::METHOD,
                'body' => $this->body,
            ]);
        }

        $request = new Request(
            static::METHOD,
            $this->client->getBaseUri() . $this->endpoint,
            array_merge(
                [
                    'X-inFakt-ApiKey' => $this->client->getApiKey(),
                    'Content-Type' => 'application/json',
                ],
                $this->headers
            ),
            $this->body ? json_encode($this->body) : null
        );
        $response = $this->client->sendAsync($request)->wait();

        return $this->return(json_decode($response->getBody()->getContents()));
    }

    public function return(null|array|\StdClass $data)
    {
        if ($data === null) {
            return '';
        }

        return $data;
    }
}
