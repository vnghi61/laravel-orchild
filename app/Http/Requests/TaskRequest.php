<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
            'task.name' => 'required|max:255',
            'task.start_date' => 'required|date',
            'task.end_date' => 'required|date',
            'task.priority' => 'required|in:low,medium,high',
            'task.description' => 'nullable|string',
            'task.project_id' => 'required|exists:projects,id',
            'task.assigned_to' => 'required|exists:users,id',
        ];
        
    }
}
