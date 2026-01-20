<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventParticipantUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'event_id' => 'required|string|exists:events,id',
            'head_of_family_id' => 'required|string|exists:head_of_families,id',
            'quantity' => 'required|integer',
            'total_price' => 'required',
            'payment_status' => 'required|string'
        ];
    }

    public function attributes()
    {
        return [
            'event_id' => 'Event ID',
            'head_of_family_id' => 'Head Of Family ID',
            'quantity' => 'Quantity',
            'total_price' => 'Total Price',
            'payment_status' => 'Payment Status'
        ];
    }
}
