<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContributionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_id' => 'required|exists:groups,id',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:weekly,social_fund,penalty',
            'notes' => 'nullable|string|max:500',
            'user_id' => 'nullable|exists:users,id',
            'transaction_date' => 'nullable|date',
        ];
    }
}
