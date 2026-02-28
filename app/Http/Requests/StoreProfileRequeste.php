<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileRequeste extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id'=>'required|integer|exists:users,id',
            'phone_number'=>'required|string',
            'bio'=>'nullable|between:10,500',
            'address'=>'nullable|string|between:10,255',
            'date_of_birth'=>'nullable|date'
        ];
    }
}
