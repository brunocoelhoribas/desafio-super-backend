<?php

namespace App\Core\Gateways\Parsers;

use App\Core\Gateways\Contracts\WebhookParserInterface;
use App\Core\Gateways\DTOs\WebhookDTO;

class SubadqAWebhookParser implements WebhookParserInterface {

    public function parse(array $payload): WebhookDTO {
        $statusMap = [
            'CONFIRMED' => 'paid',
            'PAID' => 'paid',
            'FAILED' => 'failed',
            'CANCELED' => 'canceled',
        ];

        return new WebhookDTO(
            externalId: $payload['transaction_id'],
            status: $statusMap[$payload['status']] ?? 'pending'
        );
    }
}
