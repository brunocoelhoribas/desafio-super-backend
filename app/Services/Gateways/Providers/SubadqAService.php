<?php

namespace App\Services\Gateways\Providers;

use App\Services\Gateways\Contracts\GatewayStrategy;
use Illuminate\Support\Facades\Http;
use Exception;

class SubadqAService implements GatewayStrategy {
    protected string $baseUrl = 'https://0acdeaee-1729-4d55-80eb-d54a125e5e18.mock.pstmn.io';

    public function createPix(array $data): array {
        $responseData = [
            'transaction_id' => 'tx_mock_A_' . uniqid('', true),
            'qr_code' => '00020126580014BR.GOV.BCB.PIX0136a629532e-7693-4846-b061-95766',
            'status' => 'PENDING',
            'message' => 'Local Mock (External API limit reached)'
        ];

        return [
            'external_id' => $responseData['transaction_id'],
            'status' => 'pending',
            'qr_code' => $responseData['qr_code'],
            'raw_response' => $responseData
        ];
    }

    public function requestWithdraw(array $data): array {
        $responseData = [
            'withdraw_id' => 'wd_mock_A_' . uniqid('', true),
            'status' => 'PENDING',
            'message' => 'Local Mock (External API limit reached)'
        ];

        return [
            'external_id' => $responseData['withdraw_id'],
            'status' => 'pending',
            'raw_response' => $responseData
        ];
    }
}
