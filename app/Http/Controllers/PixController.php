<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePixRequest;
use App\Models\Transaction;
use App\Services\Gateways\GatewayFactory;
use App\Jobs\SimulateWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception;

class PixController extends Controller {
    public function store(StorePixRequest $request): JsonResponse {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json(['message' => 'User not authenticated'], 401);
            }

            $gatewayService = GatewayFactory::make($user->gateway_provider);

            $payload = [
                'amount' => $request->amount,
                'payer_name' => $user->name,
                'payer_document' => $user->cpf ?? '00000000000',
            ];

            $response = $gatewayService->createPix($payload);

            $transaction = Transaction::create([
                'id' => (string)Str::uuid(),
                'user_id' => $user->id,
                'external_id' => $response['external_id'] ?? null,
                'amount' => $request->amount,
                'type' => 'pix',
                'status' => 'pending',
                'gateway_response' => $response,
            ]);

            SimulateWebhookJob::dispatch($transaction, $user->gateway_provider);

            return response()->json([
                'message' => 'Pix requested successfully',
                'transaction' => $transaction
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error processing payment',
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
