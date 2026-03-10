<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_id' => 'required|exists:applications,id',
            'salary_offered' => 'required|numeric|min:0',
            'start_date' => 'required|date|after:today',
            'expiry_date' => 'required|date|after:start_date',
            'terms' => 'nullable|string',
        ];
    }
}
