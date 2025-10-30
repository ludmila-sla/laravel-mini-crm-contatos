<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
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
        $contactId = $this->route('id');

        return [
            'name' => 'sometimes|required|string',
            'email' => 'sometimes|required|email|unique:contacts,email,' . $contactId,
            'phone' => 'sometimes|required|string',
            'score' => 'integer',
            'processed_at' => 'nullable|date',
        ];
    }
}
