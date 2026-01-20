<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventUpdateRequest extends FormRequest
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
            'price' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'is_active' => 'boolean'
        ];
    }

    public function attributes()
    {
        return [
            'thumbnail' => 'Thumbnail',
            'name' => 'Name',
            'description' => 'Description',
            'price' => 'Price',
            'date' => 'Date',
            'time' => 'Time',
            'is_active' => 'Status'
        ];
    }
}
