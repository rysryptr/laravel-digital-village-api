<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DevelopmentUpdateRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'thumbnail' => 'nullable|image|mimes:png,jpg',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'person_in_charge' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'amount' => 'required',
            'status' => 'required|in:ongoing,completed'
        ];
    }

    public function attributes()
    {
        return [
            'thumbnail' => 'Thumbnail',
            'name' => 'Name',
            'description' => 'Description',
            'person_in_charge' => 'Person in Charge',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'amount' => 'Amount',
            'status' => 'Status'
        ];
    }
}
