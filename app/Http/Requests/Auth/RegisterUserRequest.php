<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterUserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $contact = $this->input('contact_email');
        if ($contact === '' || $contact === null) {
            $this->merge(['contact_email' => null]);
        }

        $code = preg_replace('/\D+/', '', (string) $this->input('identification_code', ''));
        $this->merge(['identification_code' => $code !== '' ? $code : $this->input('identification_code')]);
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'legal_name' => ['required', 'string', 'max:255'],
            'identification_code' => ['required', 'string', 'max:32', 'regex:/^[0-9]+$/', Rule::unique('companies', 'identification_code')],
            'brand_name' => ['required', 'string', 'max:255'],
            'legal_address' => ['required', 'string', 'max:512'],
            'contact_person_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^\+?[0-9\s\-().]{9,22}$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)],
            'contact_email' => [
                'nullable',
                'string',
                'lowercase',
                'email',
                'max:255',
                'different:email',
                Rule::unique('users', 'contact_email'),
                Rule::unique('users', 'email'),
            ],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    public function messages(): array
    {
        return [
            'identification_code.unique' => __('hub.register.errors.identification_taken'),
            'email.unique' => __('hub.register.errors.email_taken'),
            'contact_email.unique' => __('hub.register.errors.contact_email_taken'),
            'contact_email.different' => __('hub.register.errors.contact_email_same_as_login'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'legal_name' => __('hub.register.fields.legal_name'),
            'identification_code' => __('hub.register.fields.identification_code'),
            'brand_name' => __('hub.register.fields.brand_name'),
            'legal_address' => __('hub.register.fields.legal_address'),
            'contact_person_name' => __('hub.register.fields.contact_person_name'),
            'phone' => __('hub.register.fields.phone'),
            'email' => __('hub.register.fields.email'),
            'contact_email' => __('hub.register.fields.contact_email'),
            'password' => __('hub.register.fields.password'),
        ];
    }
}
