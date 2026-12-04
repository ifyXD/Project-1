<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'department_code' => ['required', 'string', 'max:30', 'unique:department'],
            'department_name' => ['required', 'string', 'max:150'],
            'department_type' => ['required', 'in:College,Department,Office'],
            'code' => ['required', 'string', 'max:30', 'unique:department'],
            'parent_id' => ['nullable', 'exists:department,id'],
            'department_head' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'department_code.required' => 'Department code is required.',
            'department_code.unique' => 'This department code already exists.',
            'department_name.required' => 'Department name is required.',
            'department_type.required' => 'Please select a department type.',
            'code.required' => 'Code is required.',
            'code.unique' => 'This code already exists.',
            'email.email' => 'Please provide a valid email address.',
        ];
    }
}
