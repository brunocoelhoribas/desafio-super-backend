<?php

namespace App\Http\Controllers;

use App\Core\Gateways\WebhookParserFactory;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller {
    public function handle(Request $request, string $provider): JsonResponse {
        try {
            Log::info("Webhook received from {$provider}", $request->all());

            $parser = WebhookParserFactory::make($provider);
            $dto = $parser->parse($request->all());

            $transaction = Transaction::where('external_id', $dto->externalId)->first();

            if (!$transaction) {
                Log::warning("Transaction not found for ID: $dto->externalId");
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            $transaction->update([
                'status' => $dto->status,
                'payload' => array_merge($transaction->payload ?? [], ['webhook' => $request->all()])
            ]);

            return response()->json(['message' => 'Webhook processed successfully']);

        } catch (\Exception $e) {
            Log::error("Error processing webhook {$provider}: " . $e->getMessage());
            return response()->json(['message' => 'Error processing webhook'], 500);
        }
    }
}
