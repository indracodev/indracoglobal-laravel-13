<?php

namespace App\Http\Requests\Public;

use App\Support\ContactCaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'company_fax_hp' => ['nullable', 'string', 'max:0'],
            'captcha_answer' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('company_fax_hp')) {
                    $validator->errors()->add('captcha_answer', __('ui.validation.captcha_invalid'));

                    return;
                }

                $submitted = $this->input('captcha_answer');

                if (! ContactCaptcha::isSatisfied($this, is_string($submitted) ? $submitted : null)) {
                    $validator->errors()->add('captcha_answer', __('ui.validation.captcha_invalid'));
                }
            },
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
            'company_fax_hp.max' => __('ui.validation.captcha_invalid'),
        ];
    }
}
