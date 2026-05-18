<?php

namespace App\Http\Requests;

use App\Enums\IssuePriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'system_name' => ['required', 'string', 'max:150'],
            'user_role' => ['nullable', 'string', 'max:100'],
            'category_id' => ['required', 'exists:issue_categories,id'],
            'priority' => ['required', Rule::enum(IssuePriority::class)],
            'affected_module' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10'],
            'expected_result' => ['nullable', 'string'],
            'actual_result' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,pdf'],
        ];
    }
}
