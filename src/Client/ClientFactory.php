<?php

namespace Webites\Infakt\Client;

use Psr\Log\LoggerInterface;

class ClientFactory
{
    public static function create(
        string $apiKey,
        ?LoggerInterface $logger = null,
        string $baseUri = 'https://api.sandbox-infakt.pl/v3/',
        array $config = []
    )
    {
        return new InfaktClient(
            apiKey: $apiKey,
            config: $config,
            logger: $logger,
            baseUri: rtrim($baseUri, '/') . '/'
        );

    }
}
