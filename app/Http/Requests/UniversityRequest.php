<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UniversityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'viloyat_id' => 'required|integer|exists:viloyats,id',
            'tuman_id' => 'required|integer|exists:tuman,id',
            'name' => 'required|string',
            'address' => 'sometimes|nullable|string',
            'phone_number' => 'sometimes|nullable|string',
        ];
    }
}
