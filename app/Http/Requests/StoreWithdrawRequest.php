<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWithdrawRequest extends FormRequest {
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'amount' => 'required|numeric|min:5.00',
            'bank_code' => 'nullable|string',
            'agency' => 'nullable|string',
            'account_number' => 'nullable|string',
        ];
    }
}
