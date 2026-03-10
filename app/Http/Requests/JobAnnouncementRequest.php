<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_requirement_id' => 'required|exists:job_requirements,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:today',
        ];
    }
}
