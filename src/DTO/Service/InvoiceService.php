<?php

namespace Webites\Infakt\DTO\Service;

class InvoiceService
{
    public function __construct(
        public string $name,
        public int $unit_net_price,
        public int $tax_symbol = 23,
        string $unit = 'szt',
        string $quantity = '1',
    ) {}
}
