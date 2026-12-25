<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class RegisterRequest extends FormRequest
{
    public function validationData(): array
    {
        $data = $this->getInputSource()->all();

        if (is_string($data['email'] ?? null)) {
            $data['email'] = Str::lower($data['email']);
        }

        if (is_string($data['phone'] ?? null)) {
            $data['phone'] = str_replace([' ', '-', '(', ')', '.'], '', $data['phone']);
        }

        return $data;
    }

    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:255', 'not_regex:/\x00/'],
            'email' => ['bail', 'required', 'string', 'email:strict', 'not_regex:/\x00/'],
            'phone' => ['bail', 'required', 'string', 'regex:/\A\+?[0-9]{9,15}\z/'],
            'password' => ['bail', 'required', 'string', 'min:8', 'regex:/\A[^\x00]{1,72}\z/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'The phone number must contain 9 to 15 digits and may start with a +.',
            'password.regex' => 'The password must be at most 72 bytes and must not contain null bytes.',
        ];
    }
}
