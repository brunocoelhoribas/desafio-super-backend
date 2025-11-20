<?php

namespace App\Jobs;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Random\RandomException;

class SimulateWebhookJob implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Transaction $transaction,
        protected string      $provider
    ) {
    }

    public function handle(): void {
        sleep(2);

        $payload = $this->getPayload();
        $url = url("/api/webhooks/$this->provider");

        try {
            Http::post($url, $payload);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * @throws RandomException
     */
    private function getPayload(): array {
        $isWithdraw = $this->transaction->type === 'withdraw';

        if ($this->provider === 'subadqb') {
            if ($isWithdraw) {
                return [
                    "type" => "withdraw.status_update",
                    "data" => [
                        "id" => $this->transaction->external_id,
                        "status" => "DONE",
                        "amount" => $this->transaction->amount,
                        "bank_account" => [
                            "bank" => "Nubank",
                            "agency" => "0001",
                            "account" => "1234567-8"
                        ],
                        "processed_at" => now()->toIso8601String()
                    ],
                    "signature" => "simulated_wd_signature"
                ];
            }

            return [
                "type" => "pix.status_update",
                "data" => [
                    "id" => $this->transaction->external_id,
                    "status" => "PAID",
                    "value" => $this->transaction->amount,
                    "payer" => [
                        "name" => "Simulated User",
                        "document" => "00000000000"
                    ],
                    "confirmed_at" => now()->toIso8601String()
                ],
                "signature" => "simulated_signature_hash"
            ];
        }

        if ($isWithdraw) {
            return [
                "event" => "withdraw_completed",
                "withdraw_id" => "WD_MOCK_" . random_int(1000, 9999),
                "transaction_id" => $this->transaction->external_id,
                "status" => "SUCCESS",
                "amount" => $this->transaction->amount,
                "requested_at" => $this->transaction->created_at->toIso8601String(),
                "completed_at" => now()->toIso8601String(),
                "metadata" => [
                    "source" => "SubadqA",
                    "destination_bank" => "Itaú"
                ]
            ];
        }

        return [
            "event" => "pix_payment_confirmed",
            "transaction_id" => $this->transaction->external_id,
            "pix_id" => "PIX_SIMULADO_" . random_int(1000, 9999),
            "status" => "CONFIRMED",
            "amount" => $this->transaction->amount,
            "payer_name" => "Simulated User",
            "payer_cpf" => "00000000000",
            "payment_date" => now()->toIso8601String(),
            "metadata" => [
                "source" => "SubadqA",
                "environment" => "sandbox"
            ]
        ];
    }
}
