<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignIssueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'assigned_admin_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'admin'),
            ],
        ];
    }
}
