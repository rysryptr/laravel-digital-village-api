<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SocialAssistanceRecipientUpdateRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'social_assistance_id' => 'required|exists:social_assistances,id',
            'head_of_family_id' => 'required|exists:head_of_families,id',
            'amount' => 'required',
            'reason' => 'required|string',
            'bank' => 'required|string|in:bni,bca,bri,mandiri',
            'account_number' => 'required|integer',
            'proof' => 'nullable|image',
            'status' => 'nullable|string|in:pending,approved,rejected'
        ];
    }

    public function attributes()
    {
        return [
            'social_assistance_id' => 'Social Assistance',
            'head_of_family_id' => 'Head Of Family',
            'amount' => 'Amount',
            'reason' => 'Reason',
            'bank' => 'Bank',
            'account_number' => 'Account Number',
            'proof' => 'Proof',
            'status' => 'Status'
        ];
    }
}
