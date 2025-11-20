<?php

namespace App\Core\Gateways\Contracts;

use App\Core\Gateways\DTOs\WebhookDTO;

interface WebhookParserInterface {
    public function parse(array $payload): WebhookDTO;
}
