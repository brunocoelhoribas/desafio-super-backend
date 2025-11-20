<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWithdrawRequest;
use App\Models\Transaction;
use App\Services\Gateways\GatewayFactory;
use App\Jobs\SimulateWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;

class WithdrawController extends Controller {
    public function store(StoreWithdrawRequest $request): JsonResponse {
        try {
            $user = Auth::user();

            $gatewayService = GatewayFactory::make($user->gateway_provider);

            $payload = [
                'amount' => $request->amount,
                'bank_code' => $request->bank_code ?? '260',
                'agency' => $request->agency ?? '0001',
                'account_number' => $request->account_number ?? '123456-7',
            ];

            $response = $gatewayService->requestWithdraw($payload);

            $transaction = Transaction::create([
                'id' => (string)Str::uuid(),
                'user_id' => $user->id,
                'external_id' => $response['external_id'] ?? null,
                'amount' => $request->amount,
                'type' => 'withdraw',
                'status' => 'pending',
                'gateway_response' => $response,
            ]);

            SimulateWebhookJob::dispatch($transaction, $user->gateway_provider);

            return response()->json([
                'message' => 'Withdraw requested successfully',
                'transaction' => $transaction
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error processing withdraw',
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
