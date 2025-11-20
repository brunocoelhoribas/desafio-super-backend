<?php

namespace App\Core\Gateways\DTOs;

readonly class WebhookDTO {
    public function __construct(
        public string $externalId,
        public string $status
    ) {
    }
}
