<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
            'region_id' => 'required|integer|exists:viloyats,id',
            'district_id' => 'required|integer|exists:tuman,id',
            'maxalla_id' => 'required|integer|exists:maxallas,id',
            'university_id' => 'required|integer|exists:universities,id',
            'phone_number' => 'sometimes|nullable|string',
            'edu_type' => 'sometimes|nullable|string',
            'speciality' => 'sometimes|nullable|string',
            'pinfl' => 'required|string',
            'passport_serial' => 'required|string',
            'f_name' => 'sometimes|nullable|string',
            'l_name' => 'sometimes|nullable|string',
            'm_name' => 'sometimes|nullable|string',
            'degree_name' => 'sometimes|nullable|string',
            'edu_form_name' => 'sometimes|nullable|string',
            'diploma_given_date' => 'sometimes|nullable|string',
            'birthday' => 'sometimes|nullable|string',
            'gender' => 'sometimes|nullable|string',
            'hudud' => 'sometimes|nullable|string',
            'tuman' => 'sometimes|nullable|string',
            'otm_nomi' => 'sometimes|nullable|string',
            'otm_hududi' => 'sometimes|nullable|string',
            'is_other_otm' => 'sometimes|nullable|string',
            'company_stir' => 'sometimes|nullable|string',
            'company_name' => 'sometimes|nullable|string',
            'rank' => 'sometimes|nullable|string',
            'is_self_employed' => 'sometimes|nullable|boolean',
            'is_entrepreneur' => 'sometimes|nullable|boolean',
            'is_employer' => 'sometimes|nullable|boolean',
            'self_employed_data' => 'sometimes|nullable',
            'employed_data' => 'sometimes|nullable',
            'entrepreneur_data' => 'sometimes|nullable',
        ];
    }
}
