<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
            'project.name' => 'required|max:255|unique',
            'project.start_date' => 'required|date',
            'project.end_date' => 'required|date',
            'project.priority' => 'required|in:low,medium,high',
            'project.description' => 'nullable|string',
        ];
        
    }
}
