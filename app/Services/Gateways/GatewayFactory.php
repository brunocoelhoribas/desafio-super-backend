<?php

namespace App\Services\Gateways;

use App\Services\Gateways\Contracts\GatewayStrategy;
use App\Services\Gateways\Providers\SubadqAService;
use App\Services\Gateways\Providers\SubadqBService;
use Exception;

class GatewayFactory {
    public static function make(string $provider): GatewayStrategy {
        return match ($provider) {
            'subadqa' => app(SubadqAService::class),
            'subadqb' => app(SubadqBService::class),
            default => throw new Exception("Payment provider [$provider] not supported."),
        };
    }
}
