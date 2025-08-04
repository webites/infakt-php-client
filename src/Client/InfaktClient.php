<?php

namespace Webites\Infakt\Client;

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

class InfaktClient extends \GuzzleHttp\Client
{
    private LoggerInterface $logger;
    private string $apiKey;

    protected $baseUri = 'https://api.sandbox-infakt.pl/v3/';

    public function __construct(
        string $apiKey,
        array $config = [],
        ?LoggerInterface $logger = null,
        string $baseUri = 'https://api.sandbox-infakt.pl/v3/'
    ) {
        $this->apiKey = $apiKey;
        $this->logger = $logger ?? new NullLogger();
        $this->baseUri = rtrim($baseUri, '/') . '/';

        $config['base_uri'] = $this->baseUri;
        $config['headers'] = [
            'X-inFakt-ApiKey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ];

        parent::__construct($config);
    }

    public function getLogger() : LoggerInterface
    {
        return $this->logger;
    }
    public function getApiKey() : string
    {
        return $this->apiKey;
    }

    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    public function setApiKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
    }

    public function getBaseUri(): string
    {
        return $this->baseUri;
    }
}
