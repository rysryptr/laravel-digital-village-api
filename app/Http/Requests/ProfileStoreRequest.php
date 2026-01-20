<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileStoreRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'thumbnail' => 'required|image|mimes:png,jpg|max:2048',
            'name' => 'required|string|max:255',
            'about' => 'required|string',
            'headman' => 'required|string',
            'people' => 'required|integer',
            'agricultural_area' => 'required',
            'total_area' => 'required',
            'images' => 'nullable|array',
            'images.*' => 'required|image|mimes:png,jpg|max:2048'
        ];
    }

    public function attributes()
    {
        return[
            'thumbnail' => 'Thumbnail',
            'name' => 'Name',
            'about' => 'About',
            'headman' => 'Headman',
            'people' => 'People',
            'agricultural_area' => 'Agricultural Area',
            'total_area' => 'Total Area',
            'images' => 'Images'
        ];
    }
}
