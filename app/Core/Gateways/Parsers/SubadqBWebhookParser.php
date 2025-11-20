<?php

namespace App\Core\Gateways\Parsers;

use App\Core\Gateways\Contracts\WebhookParserInterface;
use App\Core\Gateways\DTOs\WebhookDTO;

class SubadqBWebhookParser implements WebhookParserInterface {
    public function parse(array $payload): WebhookDTO {
        $data = $payload['data'] ?? [];

        $statusMap = [
            'PAID' => 'paid',
            'DONE' => 'paid',
            'FAILED' => 'failed',
            'CANCELED' => 'canceled',
        ];

        return new WebhookDTO(
            externalId: $data['id'] ?? '',
            status: $statusMap[$data['status'] ?? ''] ?? 'pending'
        );
    }
}
