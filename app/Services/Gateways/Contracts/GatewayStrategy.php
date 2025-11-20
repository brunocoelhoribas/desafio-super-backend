<?php

namespace App\Services\Gateways\Contracts;

interface GatewayStrategy {
    public function createPix(array $data): array;
    public function requestWithdraw(array $data): array;
}
