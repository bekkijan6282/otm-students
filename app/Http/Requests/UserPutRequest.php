<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserPutRequest extends FormRequest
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
            'full_name' => 'required|string',
            'email' => 'sometimes|email|string',
            'username' => 'required|string',
            'password' => 'sometimes|string',
            'viloyat_id' => 'sometimes|nullable|integer|exists:viloyats,id',
            'tuman_id' => 'sometimes|nullable|integer|exists:tuman,id',
            'maxalla_id' => 'sometimes|nullable|integer|exists:maxallas,id',
            'sector' => 'sometimes|nullable|string',
            'university_id' => 'sometimes|nullable|integer|exists:universities,id',
            'phone_number' => 'sometimes|string',
            'passport_pin' => 'sometimes|string',
            'passport_serial' => 'sometimes|string',
            'role_id' => 'required|array',
            'dean_office_id' => 'sometimes|integer|nullable|exists:deanoffices,id',
            'university_faculty_id' => 'sometimes|integer|nullable|exists:university_faculties,id',
        ];
    }
}
