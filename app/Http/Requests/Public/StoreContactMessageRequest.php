<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'string', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('ui.validation.name_required'),
            'email.required' => __('ui.validation.email_required'),
            'email.email' => __('ui.validation.email_invalid'),
            'title.required' => __('ui.validation.title_required'),
            'message.required' => __('ui.validation.message_required'),
        ];
    }
}
