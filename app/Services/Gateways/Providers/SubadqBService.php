<?php

namespace App\Services\Gateways\Providers;

use App\Services\Gateways\Contracts\GatewayStrategy;
use Illuminate\Support\Facades\Http;
use Exception;

class SubadqBService implements GatewayStrategy
{
    protected string $baseUrl = 'https://ef8513c8-fd99-4081-8963-573cd135e133.mock.pstmn.io';

    public function createPix(array $data): array
    {
        $responseData = [
            'id' => 'tx_mock_B_' . uniqid('', true),
            'qrcode_data' => 'pix_code_simulated_B',
            'status' => 'PENDING',
        ];

        return [
            'external_id' => $responseData['id'],
            'status' => 'pending',
            'qr_code' => $responseData['qrcode_data'],
            'raw_response' => $responseData
        ];
    }

    public function requestWithdraw(array $data): array
    {
        $responseData = [
            'id' => 'wd_mock_B_' . uniqid('', true),
            'status' => 'PENDING',
        ];

        return [
            'external_id' => $responseData['id'],
            'status' => 'pending',
            'raw_response' => $responseData
        ];
    }
}
