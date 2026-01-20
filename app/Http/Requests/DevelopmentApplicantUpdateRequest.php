<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DevelopmentApplicantUpdateRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'development_id' => 'required|string|exists:developments,id',
            'user_id' => 'required|string|exists:users,id',
            'status' => 'required|in:pending,approved,rejected'
        ];
    }

    public function attributes()
    {
        return [
            'development_id' => 'Development ID',
            'user_id' => 'User ID',
            'status' => 'Status'
        ];
    }
}
